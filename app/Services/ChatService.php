<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\ChatRoomMember;
use App\Models\Jabatan;
use App\Models\Kanwil;
use App\Models\Kppn;
use App\Models\User;
use Illuminate\Support\Collection;

class ChatService
{
    // ── Level hierarki efektif user ──────────────────────────────────
    // Kanwil: 1=Ka.Kanwil, 2=Ka.Bag/Bid, 3=Ka.Subbag/Seksi, 4=Pelaksana/Jafung
    // KPPN:   1=Ka.KPPN,   2=Ka.Subbag/Seksi,                3=Pelaksana/Jafung
    public function effectiveLevel(User $user): int
    {
        if ($user->tipe === 'sekretaris') return $user->jabatan?->level ?? 4;
        if (! $user->jabatan) return 4;

        $jab = $user->jabatan;
        if ($jab->kategori === 'fungsional') {
            if ($user->unit_id) {
                $unitLevel = $user->unit?->level;
                // Unit tepat satu level di atas jabatan → setara Pelaksana (jabatan.level)
                // Unit dua atau lebih level di atas → setara Ka.Subbag/Seksi (jabatan.level - 1)
                return ($unitLevel !== null && $unitLevel >= $jab->level - 1)
                    ? $jab->level
                    : max(1, $jab->level - 1);
            }
            // Tanpa unit_id → setara Ka.Subbag/Seksi
            return max(1, $jab->level - 1);
        }
        return $jab->level;
    }

    // ── Jabatan "anchor" posisi hierarki user ─────────────────────────
    // Pelaksana/Jafung dengan unit_id → Ka.Subbag/Seksi induknya
    // Jafung tanpa unit_id → cek jabatan_tambahan; null jika belum ada induk
    // Lainnya → jabatan_id langsung
    public function positionJabatan(User $user): ?Jabatan
    {
        if ($user->tipe === 'sekretaris') return null;
        if ($user->unit_id) return $user->unit;

        if ($user->jabatan?->kategori === 'fungsional') {
            // Coba ambil induk dari jabatan_tambahan (eager-loaded jika tersedia)
            $induk = $user->relationLoaded('jabatanTambahan')
                ? $user->jabatanTambahan->first()
                : $user->jabatanTambahan()->with('jabatan')->first();
            return $induk?->jabatan ?? null;
        }

        return $user->jabatan;
    }

    // ── Resolusi lingkup Kanwil DJPb seorang user ────────────────────
    // Kanwil user → kanwil_id langsung
    // KPPN user   → kanwil_id via kppn.kanwil_id
    private function kanwilScope(User $user): ?int
    {
        return $user->kanwil_id ?? $user->kppn?->kanwil_id;
    }

    // ── Apakah $from bisa chat dengan $to? ───────────────────────────
    // Aturan: lingkup Kanwil DJPb yang sama → bisa chat (semua jabatan/level)
    //         beda Kanwil DJPb → tidak bisa chat
    public function canChatWith(User $from, User $to): bool
    {
        if ($from->id === $to->id) return false;

        $kanwilFrom = $this->kanwilScope($from);
        $kanwilTo   = $this->kanwilScope($to);

        if (! $kanwilFrom || ! $kanwilTo) return false;

        return $kanwilFrom === $kanwilTo;
    }

    // ── Ambil semua user yang bisa dihubungi $user ───────────────────
    public function getReachableUsers(User $user): Collection
    {
        return User::where('status', 'active')
            ->where('id', '!=', $user->id)
            ->with(['jabatan', 'unit', 'kppn', 'kanwil'])
            ->get()
            ->filter(fn ($u) => $this->canChatWith($user, $u))
            ->values();
    }

    // ── Cari atau buat private room antara dua user ──────────────────
    public function findOrCreatePrivateRoom(User $a, User $b): ChatRoom
    {
        $room = ChatRoom::findPrivate($a->id, $b->id);
        if ($room) return $room;

        $room = ChatRoom::create(['type' => 'private']);
        ChatRoomMember::insert([
            ['room_id' => $room->id, 'user_id' => $a->id, 'created_at' => now(), 'updated_at' => now()],
            ['room_id' => $room->id, 'user_id' => $b->id, 'created_at' => now(), 'updated_at' => now()],
        ]);
        return $room;
    }

    // ── Setup grup otomatis untuk satu user ──────────────────────────
    public function setupGroupsForUser(User $user): void
    {
        if ($user->tipe === 'sekretaris') return;

        $level  = $this->effectiveLevel($user);
        $posJab = $this->positionJabatan($user);

        if ($user->kanwil_id) {
            // ── User Kanwil DJPb ──────────────────────────────────────
            if ($level >= 3) {
                // Ka.Subbag/Seksi (lv3) + Pelaksana/Jafung (lv4)
                if ($posJab) {
                    $this->addToGroupRoom($user, $posJab);           // Grup Seksi
                    if ($posJab->parent_id) {
                        $this->addToGroupRoom($user, $posJab->parent); // Grup Bidang
                    }
                }
            } elseif ($level === 2) {
                // Ka.Bag/Bid: Grup Bidang + Grup Pimpinan
                if ($posJab) $this->addToGroupRoom($user, $posJab);
                $this->addToLeadershipGroup($user);
            } elseif ($level === 1) {
                // Ka.Kanwil: Grup Pimpinan saja
                $this->addToLeadershipGroup($user);
            }
        } elseif ($user->kppn_id) {
            // ── User KPPN ─────────────────────────────────────────────
            // Semua staf KPPN masuk Grup KPPN (grup seluruh staf)
            $this->addToKppnGroup($user);

            if ($level >= 2 && $level <= 3) {
                // Ka.Subbag/Seksi KPPN (lv2) dan Pelaksana/Jafung KPPN (lv3)
                if ($posJab) {
                    $this->addToGroupRoom($user, $posJab); // Grup Seksi/Subbag
                }
            } elseif ($level === 1) {
                // Ka.KPPN: juga masuk Grup Pimpinan DJPb
                $this->addToLeadershipGroup($user);
            }
        }
    }

    private function addToGroupRoom(User $user, Jabatan $jabatan): void
    {
        $room = ChatRoom::firstOrCreate(
            ['type' => 'group', 'jabatan_id' => $jabatan->id, 'kanwil_id' => null, 'kppn_id' => null],
            ['nama' => 'Grup ' . ($jabatan->unit_nama ?? $jabatan->singkatan ?? $jabatan->nama)]
        );

        ChatRoomMember::firstOrCreate(
            ['room_id' => $room->id, 'user_id' => $user->id]
        );
    }

    private function addToKppnGroup(User $user): void
    {
        $kppnId = $user->kppn_id;
        if (! $kppnId) return;

        $kppn = Kppn::find($kppnId);
        if (! $kppn) return;

        $room = ChatRoom::firstOrCreate(
            ['type' => 'group', 'jabatan_id' => null, 'kanwil_id' => null, 'kppn_id' => $kppnId],
            ['nama' => 'Grup ' . $kppn->nama]
        );

        ChatRoomMember::firstOrCreate(
            ['room_id' => $room->id, 'user_id' => $user->id]
        );
    }

    private function addToLeadershipGroup(User $user): void
    {
        $kanwilId = $user->kanwil_id ?? $user->kppn?->kanwil_id;
        if (! $kanwilId) return;

        $kanwil = Kanwil::find($kanwilId);
        if (! $kanwil) return;

        $room = ChatRoom::firstOrCreate(
            ['type' => 'group', 'jabatan_id' => null, 'kanwil_id' => $kanwilId, 'kppn_id' => null],
            ['nama' => 'Grup Pimpinan DJPb ' . $kanwil->provinsi]
        );

        ChatRoomMember::firstOrCreate(
            ['room_id' => $room->id, 'user_id' => $user->id]
        );
    }

    // ── Ambil semua room user (private + group) dengan unread count ──
    public function getRoomsForUser(User $user): Collection
    {
        $memberRoomIds = ChatRoomMember::where('user_id', $user->id)->pluck('room_id');

        return ChatRoom::whereIn('id', $memberRoomIds)
            ->with([
                'members.user.jabatan',
                'messages' => fn ($q) => $q->reorder()->latest()->limit(1),
            ])
            ->get()
            ->map(function (ChatRoom $room) use ($user) {
                $room->unread     = ChatMessage::unreadInRoom($room->id, $user->id);
                $room->lastMsg    = $room->messages->first();
                $room->otherUser  = $room->type === 'private'
                    ? $room->members->firstWhere('user_id', '!=', $user->id)?->user
                    : null;
                return $room;
            })
            // Sembunyikan private room yang belum ada pesannya dari daftar
            ->filter(fn ($r) => $r->type !== 'private' || $r->lastMsg !== null)
            ->sortByDesc(fn ($r) => $r->lastMsg?->created_at ?? $r->created_at)
            ->values();
    }
}
