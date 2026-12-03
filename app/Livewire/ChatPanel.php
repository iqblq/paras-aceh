<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Models\ChatRoomMember;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatPanel extends Component
{
    public bool   $showPanel    = false;
    public string $view         = 'rooms'; // rooms | chat | new_chat | buat_grup | kelola_grup
    public ?int   $roomId       = null;
    public string $messageInput = '';
    public string $searchKontak = '';
    public int    $loadedCount  = 30;
    public bool   $showMembers  = false;

    // Edit & hapus pesan
    public ?int   $editId      = null;
    public string $editContent = '';
    public bool   $confirmHapusSemua = false;

    // Buat grup manual
    public string $namaGrup       = '';
    public array  $pilihanAnggota = [];

    // Kelola grup
    public string $viewGrup        = 'anggota'; // anggota | tambah
    public string $searchTambah    = '';
    public bool   $confirmHapusGrup = false;

    // ── Navigasi ─────────────────────────────────────────────────────
    public function openRoom(int $id): void
    {
        $member = ChatRoomMember::where('room_id', $id)->where('user_id', Auth::id())->first();
        if (! $member) return;

        $this->roomId            = $id;
        $this->view              = 'chat';
        $this->loadedCount       = 30;
        $this->showMembers       = false;
        $this->editId            = null;
        $this->confirmHapusSemua = false;

        $member->update(['last_read_at' => now()]);
    }

    public function backToRooms(): void
    {
        $this->view              = 'rooms';
        $this->roomId            = null;
        $this->searchKontak      = '';
        $this->showMembers       = false;
        $this->editId            = null;
        $this->confirmHapusSemua = false;
        $this->pilihanAnggota    = [];
        $this->namaGrup          = '';
    }

    public function backToChat(): void
    {
        $this->view             = 'chat';
        $this->viewGrup         = 'anggota';
        $this->searchTambah     = '';
        $this->showMembers      = false;
        $this->confirmHapusGrup = false;
    }

    public function bukaNewChat(): void
    {
        $this->view         = 'new_chat';
        $this->searchKontak = '';
    }

    public function tutup(): void
    {
        $this->showPanel         = false;
        $this->view              = 'rooms';
        $this->roomId            = null;
        $this->searchKontak      = '';
        $this->editId            = null;
        $this->confirmHapusSemua = false;
        $this->pilihanAnggota    = [];
        $this->namaGrup          = '';
    }

    // ── Kirim Pesan ──────────────────────────────────────────────────
    public function sendMessage(): void
    {
        if (! $this->roomId || trim($this->messageInput) === '') return;

        $member = ChatRoomMember::where('room_id', $this->roomId)->where('user_id', Auth::id())->first();
        if (! $member) return;

        ChatMessage::create([
            'room_id' => $this->roomId,
            'user_id' => Auth::id(),
            'isi'     => trim($this->messageInput),
        ]);

        ChatRoom::where('id', $this->roomId)->touch();
        $member->update(['last_read_at' => now()]);

        $this->messageInput = '';
        $this->loadedCount  = 30;
        $this->dispatch('chat-scrolled');
    }

    // ── Edit Pesan ───────────────────────────────────────────────────
    public function bukaEdit(int $id): void
    {
        $msg = $this->getMsgMilik($id);
        if (! $msg) return;
        $this->editId      = $id;
        $this->editContent = $msg->isi;
    }

    public function batalEdit(): void
    {
        $this->editId      = null;
        $this->editContent = '';
    }

    public function simpanEdit(): void
    {
        $this->validate(
            ['editContent' => 'required|string|min:1|max:2000'],
            ['editContent.required' => 'Pesan tidak boleh kosong.']
        );

        $msg = $this->getMsgMilik($this->editId);
        if (! $msg) return;

        $msg->update(['isi' => trim($this->editContent), 'diedit_at' => now()]);
        $this->editId      = null;
        $this->editContent = '';
    }

    // ── Hapus Pesan ──────────────────────────────────────────────────
    public function hapusPesan(int $id): void
    {
        $msg = $this->getMsgMilik($id);
        if ($msg) {
            // Hapus pin jika pesan ini yang disematkan
            ChatRoom::where('id', $this->roomId)->where('pinned_message_id', $id)
                ->update(['pinned_message_id' => null]);
            $msg->delete();
        }
    }

    public function hapusSemuaChat(): void
    {
        $room = ChatRoom::where('id', $this->roomId)
            ->where('type', 'private')
            ->whereHas('members', fn ($q) => $q->where('user_id', Auth::id()))
            ->first();

        if ($room) {
            ChatMessage::where('room_id', $room->id)->delete();
            $room->update(['pinned_message_id' => null]);
            ChatRoomMember::where('room_id', $room->id)->update(['last_read_at' => now()]);
        }

        $this->confirmHapusSemua = false;
        $this->backToRooms();
    }

    // ── Pin Pesan ─────────────────────────────────────────────────────
    public function pinMessage(int $id): void
    {
        $member = ChatRoomMember::where('room_id', $this->roomId)
            ->where('user_id', Auth::id())->exists();
        if (! $member) return;

        ChatRoom::where('id', $this->roomId)->update(['pinned_message_id' => $id]);
    }

    public function unpinMessage(): void
    {
        $member = ChatRoomMember::where('room_id', $this->roomId)
            ->where('user_id', Auth::id())->exists();
        if (! $member) return;

        ChatRoom::where('id', $this->roomId)->update(['pinned_message_id' => null]);
    }

    // ── Hapus Grup Manual ─────────────────────────────────────────────
    public function hapusGrup(): void
    {
        if (! $this->isAdminRoom()) return;

        $room = ChatRoom::where('id', $this->roomId)
            ->where('dibuat_manual', true)
            ->first();

        if ($room) {
            $room->update(['pinned_message_id' => null]);
            ChatMessage::where('room_id', $room->id)->delete();
            ChatRoomMember::where('room_id', $room->id)->delete();
            $room->delete();
        }

        $this->backToRooms();
    }

    // ── Buat Grup Manual ─────────────────────────────────────────────
    public function bukaBuatGrup(): void
    {
        $this->view           = 'buat_grup';
        $this->namaGrup       = '';
        $this->pilihanAnggota = [];
        $this->searchKontak   = '';
    }

    public function togglePilihAnggota(int $userId): void
    {
        if (in_array($userId, $this->pilihanAnggota)) {
            $this->pilihanAnggota = array_values(
                array_filter($this->pilihanAnggota, fn ($id) => $id !== $userId)
            );
        } else {
            $this->pilihanAnggota[] = $userId;
        }
    }

    public function buatGrup(): void
    {
        $this->validate([
            'namaGrup'       => 'required|string|min:3|max:50',
            'pilihanAnggota' => 'required|array|min:1',
        ], [
            'namaGrup.required'       => 'Nama grup wajib diisi.',
            'namaGrup.min'            => 'Nama grup minimal 3 karakter.',
            'pilihanAnggota.required' => 'Pilih minimal 1 anggota.',
            'pilihanAnggota.min'      => 'Pilih minimal 1 anggota.',
        ]);

        $room = ChatRoom::create([
            'type'          => 'group',
            'nama'          => trim($this->namaGrup),
            'dibuat_manual' => true,
            'dibuat_oleh'   => Auth::id(),
        ]);

        // Pembuat sebagai admin
        ChatRoomMember::create(['room_id' => $room->id, 'user_id' => Auth::id(), 'is_admin' => true]);

        foreach (array_unique($this->pilihanAnggota) as $userId) {
            if ($userId !== Auth::id()) {
                ChatRoomMember::firstOrCreate(['room_id' => $room->id, 'user_id' => $userId]);
            }
        }

        $this->namaGrup       = '';
        $this->pilihanAnggota = [];
        $this->openRoom($room->id);
    }

    // ── Kelola Grup ───────────────────────────────────────────────────
    public function bukaKelolaGrup(): void
    {
        if (! $this->isAdminRoom()) return;
        $this->view         = 'kelola_grup';
        $this->viewGrup     = 'anggota';
        $this->searchTambah = '';
        $this->showMembers  = false;
    }

    public function keluarkanAnggota(int $memberId): void
    {
        if (! $this->isAdminRoom()) return;

        $member = ChatRoomMember::where('id', $memberId)
            ->where('room_id', $this->roomId)
            ->where('user_id', '!=', Auth::id())
            ->first();

        $member?->delete();
    }

    public function toggleAdminAnggota(int $memberId): void
    {
        if (! $this->isAdminRoom()) return;

        $member = ChatRoomMember::where('id', $memberId)
            ->where('room_id', $this->roomId)
            ->first();

        if ($member) {
            $member->update(['is_admin' => ! $member->is_admin]);
        }
    }

    public function tambahKeGrup(int $userId): void
    {
        if (! $this->isAdminRoom()) return;

        ChatRoomMember::firstOrCreate([
            'room_id' => $this->roomId,
            'user_id' => $userId,
        ]);
    }

    // ── Helper ───────────────────────────────────────────────────────
    private function getMsgMilik(?int $id): ?ChatMessage
    {
        if (! $id || ! $this->roomId) return null;
        return ChatMessage::where('id', $id)
            ->where('room_id', $this->roomId)
            ->where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subMinutes(30))
            ->first();
    }

    private function isAdminRoom(): bool
    {
        if (! $this->roomId) return false;
        return ChatRoomMember::where('room_id', $this->roomId)
            ->where('user_id', Auth::id())
            ->where('is_admin', true)
            ->exists();
    }

    public function startChatWith(int $userId): void
    {
        $target = User::find($userId);
        if (! $target) return;

        $chatService = app(ChatService::class);
        if (! $chatService->canChatWith(Auth::user(), $target)) return;

        $room = $chatService->findOrCreatePrivateRoom(Auth::user(), $target);
        $this->openRoom($room->id);
    }

    public function loadMore(): void
    {
        $this->loadedCount += 20;
    }

    public function render()
    {
        ChatMessage::where('created_at', '<', now()->subDays(20))->delete();
        ChatRoom::where('type', 'private')
            ->whereDoesntHave('messages')
            ->where('created_at', '<', now()->subHour())
            ->delete();

        $user        = Auth::user();
        $chatService = app(ChatService::class);
        $rooms       = $chatService->getRoomsForUser($user);

        $room           = null;
        $messages       = collect();
        $hasMore        = false;
        $isAdminRoom    = false;

        if ($this->roomId) {
            $room = ChatRoom::with(['members.user.jabatan', 'pinnedMessage.sender'])->find($this->roomId);
            if ($room) {
                $total       = ChatMessage::where('room_id', $this->roomId)->count();
                $hasMore     = $total > $this->loadedCount;
                $messages    = ChatMessage::where('room_id', $this->roomId)
                    ->with('sender.jabatan')
                    ->latest()
                    ->limit($this->loadedCount)
                    ->get()
                    ->reverse()
                    ->values();
                $isAdminRoom = $room->dibuat_manual && $this->isAdminRoom();

                ChatRoomMember::where('room_id', $this->roomId)
                    ->where('user_id', $user->id)
                    ->update(['last_read_at' => now()]);
            }
        }

        // Kontak untuk new_chat dan buat_grup
        $kontakList = collect();
        if (in_array($this->view, ['new_chat', 'buat_grup'])) {
            $reachable = $chatService->getReachableUsers($user);
            if ($this->searchKontak) {
                $kw        = mb_strtolower($this->searchKontak);
                $reachable = $reachable->filter(fn ($u) =>
                    str_contains(mb_strtolower($u->nama), $kw)
                    || str_contains(mb_strtolower($u->jabatan?->nama ?? ''), $kw)
                    || str_contains(mb_strtolower($u->jabatan?->singkatan ?? ''), $kw)
                    || str_contains(mb_strtolower($u->kanwil?->nama ?? ''), $kw)
                    || str_contains(mb_strtolower($u->kppn?->nama ?? ''), $kw)
                );
            }
            $kontakList = $reachable->take(30);
        }

        // Kontak untuk tambah anggota grup (yang belum ada di grup)
        $kontakTambah = collect();
        if ($this->view === 'kelola_grup' && $room) {
            $sudahAnggota = $room->members->pluck('user_id')->toArray();
            $reachable    = $chatService->getReachableUsers($user);
            if ($this->searchTambah) {
                $kw        = mb_strtolower($this->searchTambah);
                $reachable = $reachable->filter(fn ($u) =>
                    str_contains(mb_strtolower($u->nama), $kw)
                    || str_contains(mb_strtolower($u->jabatan?->singkatan ?? ''), $kw)
                );
            }
            $kontakTambah = $reachable->filter(fn ($u) => ! in_array($u->id, $sudahAnggota))->take(20);
        }

        return view('livewire.chat-panel', compact(
            'rooms', 'room', 'messages', 'hasMore',
            'kontakList', 'kontakTambah', 'isAdminRoom'
        ));
    }
}
