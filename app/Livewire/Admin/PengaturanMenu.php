<?php

namespace App\Livewire\Admin;

use App\Models\Jabatan;
use App\Models\MenuItem;
use App\Models\MenuJabatanAccess;
use App\Models\MenuUserAccess;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Pengaturan Menu')]
class PengaturanMenu extends Component
{
    // Menu inti yang tidak bisa dihapus (hanya bisa dinonaktifkan atau status diubah)
    private const PROTECTED_KEYS = [
        'dashboard', 'profil',
        'admin.users', 'admin.users.index', 'admin.users.tambah',
        'admin.users.pending', 'admin.avatar',
        'admin.log',
        'admin.pengaturan', 'admin.pengaturan.kanwil', 'admin.menu',
    ];

    public string $tab               = 'jabatan';

    // Seleksi jabatan: jabatanId + unitId (0 = non-Pelaksana)
    public string $selectedJabatanId = '';
    public int    $selectedUnitId    = 0;
    public string $selectedLabel     = '';

    public string $searchUser    = '';
    public ?int   $selectedUserId = null;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    // ── Computed ───────────────────────────────────────────────────

    /**
     * Daftar entri untuk panel kiri:
     * [['label' => string, 'jabatan_id' => int, 'unit_id' => int, 'is_pelaksana' => bool]]
     */
    #[Computed]
    public function jabatanEntries(): array
    {
        $entries = [];

        // Cari jabatan Pelaksana per tipe kantor
        $pelaksanaKanwil  = Jabatan::where('tipe_kantor', 'kanwil') ->where('nama', 'Pelaksana')->value('id');
        $pelaksanaKppn1   = Jabatan::where('tipe_kantor', 'kppn_a1')->where('nama', 'Pelaksana')->value('id');
        $pelaksanaKppn2   = Jabatan::where('tipe_kantor', 'kppn_a2')->where('nama', 'Pelaksana')->value('id');

        // Kanwil DJPb — level 1
        $entries[] = ['type' => 'header', 'label' => 'Kanwil DJPb'];
        $entries[] = ['type' => 'jabatan', 'label' => 'Kepala Kanwil DJPb',
            'jabatan_id' => Jabatan::where('tipe_kantor', 'kanwil')->where('level', 1)->value('id'),
            'unit_id' => 0, 'is_pelaksana' => false];

        // Kanwil: per Bagian/Bidang + Subbag/Seksi di dalamnya
        $bagianBidangs = Jabatan::where('tipe_kantor', 'kanwil')->where('level', 2)->orderBy('nama')->get();
        foreach ($bagianBidangs as $bb) {
            $entries[] = ['type' => 'subheader', 'label' => $bb->unit_nama ?? $bb->nama];
            $entries[] = ['type' => 'jabatan', 'label' => $bb->nama, 'jabatan_id' => $bb->id, 'unit_id' => 0, 'is_pelaksana' => false];

            $subs = Jabatan::where('tipe_kantor', 'kanwil')->where('parent_id', $bb->id)->orderBy('nama')->get();
            foreach ($subs as $sub) {
                $entries[] = ['type' => 'jabatan', 'label' => $sub->nama, 'jabatan_id' => $sub->id, 'unit_id' => 0, 'is_pelaksana' => false];
                if ($pelaksanaKanwil) {
                    $entries[] = ['type' => 'pelaksana', 'label' => 'Pelaksana — ' . ($sub->unit_nama ?? $sub->nama),
                        'jabatan_id' => $pelaksanaKanwil, 'unit_id' => $sub->id, 'is_pelaksana' => true];
                }
            }
        }

        // Kanwil: Jabatan Fungsional
        $entries[] = ['type' => 'subheader', 'label' => 'Jabatan Fungsional Kanwil'];
        foreach (Jabatan::where('tipe_kantor', 'kanwil')->where('kategori', 'fungsional')->orderBy('nama')->get() as $j) {
            $entries[] = ['type' => 'jabatan', 'label' => $j->nama, 'jabatan_id' => $j->id, 'unit_id' => 0, 'is_pelaksana' => false];
        }

        // KPPN A1
        $this->addKppnEntries($entries, 'KPPN Tipe A1', 'kppn_a1', $pelaksanaKppn1);
        // KPPN A2
        $this->addKppnEntries($entries, 'KPPN Tipe A2', 'kppn_a2', $pelaksanaKppn2);

        return $entries;
    }

    private function addKppnEntries(array &$entries, string $label, string $tipe, ?int $pelaksanaId): void
    {
        $entries[] = ['type' => 'header', 'label' => $label];

        // Level 1: Kepala KPPN
        $kepala = Jabatan::where('tipe_kantor', $tipe)->where('level', 1)->first();
        if ($kepala) {
            $entries[] = ['type' => 'jabatan', 'label' => $kepala->nama, 'jabatan_id' => $kepala->id, 'unit_id' => 0, 'is_pelaksana' => false];
        }

        // Level 2: Subbag/Seksi + Pelaksana
        foreach (Jabatan::where('tipe_kantor', $tipe)->where('level', 2)->where('kategori', 'struktural')->orderBy('nama')->get() as $sub) {
            $entries[] = ['type' => 'jabatan', 'label' => $sub->nama, 'jabatan_id' => $sub->id, 'unit_id' => 0, 'is_pelaksana' => false];
            if ($pelaksanaId) {
                $entries[] = ['type' => 'pelaksana', 'label' => 'Pelaksana — ' . ($sub->unit_nama ?? $sub->nama),
                    'jabatan_id' => $pelaksanaId, 'unit_id' => $sub->id, 'is_pelaksana' => true];
            }
        }

        // Jabatan Fungsional
        foreach (Jabatan::where('tipe_kantor', $tipe)->where('kategori', 'fungsional')->orderBy('nama')->get() as $j) {
            $entries[] = ['type' => 'jabatan', 'label' => $j->nama, 'jabatan_id' => $j->id, 'unit_id' => 0, 'is_pelaksana' => false];
        }
    }

    /** Semua menu aktif untuk tab Urutan (termasuk admin + publik) */
    #[Computed]
    public function allMenuTree()
    {
        return MenuItem::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();
    }

    #[Computed]
    public function configurableMenuTree()
    {
        return MenuItem::with(['children', 'jabatanAccess'])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->whereIn('status', ['published', 'beta'])   // exclude progress
            ->where(function ($q) {
                $q->whereNull('route_name')
                  ->orWhere(fn ($q) => $q->whereNotNull('route_name')->where('is_public', false)->whereNull('required_role'));
            })
            ->orderBy('urutan')
            ->get()
            ->filter(function (MenuItem $menu) {
                if ($menu->route_name === null) {
                    return $menu->children->contains(fn ($c) => ! $c->is_public && $c->required_role === null);
                }
                return true;
            })
            ->values();
    }

    /** [menu_item_id => access_level|'granted'] untuk (jabatanId, unitId) terpilih */
    #[Computed]
    public function jabatanAccess(): array
    {
        if (! $this->selectedJabatanId) return [];

        return MenuJabatanAccess::where('jabatan_id', $this->selectedJabatanId)
            ->where('unit_id', $this->selectedUnitId)
            ->pluck('access_level', 'menu_item_id')
            ->map(fn ($v) => $v ?? 'granted')
            ->all();
    }

    /**
     * Hak akses jabatan dari user terpilih (sebelum override).
     * [menu_item_id => 'monitor'|'operator'|'verifikator'|'granted'|null]
     * null = jabatan user tidak punya akses ke menu itu
     */
    #[Computed]
    public function userJabatanAccess(): array
    {
        if (! $this->selectedUserId) return [];

        $user = User::with('jabatan')->find($this->selectedUserId);
        if (! $user || ! $user->jabatan_id) return [];

        $isPelaksana = $user->jabatan && str_contains($user->jabatan->nama, 'Pelaksana');
        $unitId      = ($isPelaksana && $user->unit_id) ? $user->unit_id : 0;

        return MenuJabatanAccess::where('jabatan_id', $user->jabatan_id)
            ->where('unit_id', $unitId)
            ->pluck('access_level', 'menu_item_id')
            ->map(fn ($v) => $v ?? 'granted')
            ->all();
    }

    /** User yang punya setidaknya satu override menu (custom access) */
    #[Computed]
    public function usersWithOverrides()
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        $userIdsWithOverride = MenuUserAccess::distinct()->pluck('user_id');

        return User::manageableBy($admin)
            ->whereIn('id', $userIdsWithOverride)
            ->with(['jabatan', 'unit', 'kanwil', 'kppn'])
            ->orderBy('nama')
            ->get()
            ->map(function ($user) {
                $user->override_count = MenuUserAccess::where('user_id', $user->id)->count();
                return $user;
            });
    }

    #[Computed]
    public function userSearchResults()
    {
        if (strlen($this->searchUser) < 2) return collect();
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        return User::manageableBy($admin)
            ->where(fn ($q) => $q->where('nama', 'like', '%' . $this->searchUser . '%')
                ->orWhere('nip', 'like', '%' . $this->searchUser . '%')
                ->orWhere('username', 'like', '%' . $this->searchUser . '%'))
            ->with(['jabatan', 'kanwil', 'kppn'])
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function selectedUser(): ?User
    {
        return $this->selectedUserId
            ? User::with(['jabatan', 'unit', 'kanwil', 'kppn'])->find($this->selectedUserId)
            : null;
    }

    #[Computed]
    public function userOverrides(): array
    {
        if (! $this->selectedUserId) return [];
        return MenuUserAccess::where('user_id', $this->selectedUserId)
            ->get()
            ->keyBy('menu_item_id')
            ->map(fn ($r) => ['can_access' => (bool) $r->can_access, 'access_level' => $r->access_level])
            ->all();
    }

    // ── Actions ────────────────────────────────────────────────────

    public function pilihJabatan(int $jabatanId, int $unitId, string $label): void
    {
        $this->selectedJabatanId = (string) $jabatanId;
        $this->selectedUnitId    = $unitId;
        $this->selectedLabel     = $label;
        unset($this->jabatanAccess);
    }

    public function setJabatanAccess(int $menuItemId, ?string $level): void
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();
        if (! $authUser->isSuperadmin()) abort(403);
        if (! $this->selectedJabatanId) return;

        if ($level === null) {
            MenuJabatanAccess::where('menu_item_id', $menuItemId)
                ->where('jabatan_id', $this->selectedJabatanId)
                ->where('unit_id', $this->selectedUnitId)
                ->delete();
        } else {
            MenuJabatanAccess::updateOrCreate(
                ['menu_item_id' => $menuItemId, 'jabatan_id' => $this->selectedJabatanId, 'unit_id' => $this->selectedUnitId],
                ['access_level' => $level === 'granted' ? null : $level]
            );
        }

        unset($this->jabatanAccess);
        $this->dispatch('notify', type: 'success', message: 'Akses menu disimpan.');
    }

    public function pilihUser(int $userId): void
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if (! $admin->canManageUser(User::findOrFail($userId))) abort(403);
        $this->selectedUserId = $userId;
        $this->searchUser     = '';
        unset($this->userOverrides, $this->selectedUser, $this->userSearchResults);
    }

    public function setUserOverride(int $menuItemId, ?bool $canAccess, ?string $level = null): void
    {
        if (! $this->selectedUserId) return;
        /** @var \App\Models\User $admin */
        $admin = Auth::user();
        if (! $admin->canManageUser(User::findOrFail($this->selectedUserId))) abort(403);

        if ($canAccess === null) {
            MenuUserAccess::where('menu_item_id', $menuItemId)->where('user_id', $this->selectedUserId)->delete();
        } else {
            MenuUserAccess::updateOrCreate(
                ['menu_item_id' => $menuItemId, 'user_id' => $this->selectedUserId],
                ['can_access' => $canAccess, 'access_level' => $canAccess ? $level : null]
            );
        }

        unset($this->userOverrides, $this->usersWithOverrides);
        $this->dispatch('notify', type: 'success', message: 'Override menu disimpan.');
    }

    /**
     * Simpan urutan baru setelah drag-and-drop.
     * $parentId = null → root menus; int → children dari parent tersebut
     */
    public function simpanUrutan(?int $parentId, array $orderedIds): void
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();
        if (! $authUser->isSuperadmin()) abort(403);

        foreach ($orderedIds as $index => $menuId) {
            MenuItem::where('id', (int) $menuId)
                ->where('parent_id', $parentId)
                ->update(['urutan' => ($index + 1) * 10]);
        }

        // Refresh computed properties yang bergantung pada urutan
        unset($this->configurableMenuTree, $this->menuTree);
        $this->dispatch('notify', type: 'success', message: 'Urutan menu disimpan.');
    }

    // ── State: Kelola Menu ─────────────────────────────────────────
    public bool   $showMenuModal  = false;
    public ?int   $editMenuId     = null;
    public string $formNama       = '';
    public string $formIcon       = 'circle';
    public string $formRoute      = '';
    public string $formParentId   = '';
    public string $formStatus     = 'progress';
    public bool   $formIsPublic   = false;
    public string $formRole       = '';
    public bool   $formHasLevel   = false;
    public string $formDeskripsi  = '';

    // ── Computed: Kelola Menu ──────────────────────────────────────

    #[Computed]
    public function parentOptions()
    {
        return MenuItem::whereNull('parent_id')->where('is_active', true)->orderBy('urutan')->get();
    }

    // ── Actions: Kelola Menu ───────────────────────────────────────

    public function bukaFormTambah(?int $parentId = null): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        $this->resetErrorBag();
        $this->editMenuId    = null;
        $this->formNama      = '';
        $this->formIcon      = 'circle';
        $this->formRoute     = '';
        $this->formParentId  = $parentId ? (string) $parentId : '';
        $this->formStatus    = 'progress';
        $this->formIsPublic  = false;
        $this->formRole      = '';
        $this->formHasLevel  = false;
        $this->formDeskripsi = '';
        $this->showMenuModal = true;
    }

    public function bukaFormEdit(int $menuId): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        $menu = MenuItem::findOrFail($menuId);
        $this->resetErrorBag();
        $this->editMenuId    = $menuId;
        $this->formNama      = $menu->nama;
        $this->formIcon      = $menu->icon;
        $this->formRoute     = $menu->route_name ?? '';
        $this->formParentId  = $menu->parent_id ? (string) $menu->parent_id : '';
        $this->formStatus    = $menu->status;
        $this->formIsPublic  = $menu->is_public;
        $this->formRole      = $menu->required_role ?? '';
        $this->formHasLevel  = $menu->has_access_level;
        $this->formDeskripsi = $menu->deskripsi ?? '';
        $this->showMenuModal = true;
    }

    public function simpanMenu(): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        $data = $this->validate([
            'formNama'     => 'required|string|max:80',
            'formIcon'     => 'required|string|max:30',
            'formStatus'   => 'required|in:published,beta,progress',
            'formDeskripsi'=> 'nullable|string|max:255',
        ], [
            'formNama.required' => 'Nama menu wajib diisi.',
        ]);

        $payload = [
            'nama'          => $this->formNama,
            'icon'          => $this->formIcon,
            'route_name'    => $this->formRoute ?: null,
            'parent_id'     => $this->formParentId ?: null,
            'status'        => $this->formStatus,
            'is_public'     => $this->formIsPublic,
            'required_role' => $this->formRole ?: null,
            'has_access_level' => $this->formHasLevel,
            'deskripsi'     => $this->formDeskripsi ?: null,
            'is_active'     => true,
        ];

        if ($this->editMenuId) {
            MenuItem::findOrFail($this->editMenuId)->update($payload);
            $msg = 'Menu berhasil diperbarui.';
        } else {
            // Urutan = terakhir di grupnya
            $maxUrutan = MenuItem::where('parent_id', $this->formParentId ?: null)->max('urutan') ?? 0;
            $payload['urutan'] = $maxUrutan + 10;
            $payload['key']    = 'custom.' . \Str::slug($this->formNama) . '.' . time();
            MenuItem::create($payload);
            $msg = 'Menu baru berhasil ditambahkan.';
        }

        $this->showMenuModal = false;
        unset($this->allMenuTree, $this->configurableMenuTree, $this->parentOptions);
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    public function ubahStatus(int $menuId, string $status): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        MenuItem::findOrFail($menuId)->update(['status' => $status]);
        unset($this->allMenuTree, $this->configurableMenuTree);
        $this->dispatch('notify', type: 'success', message: 'Status menu diperbarui.');
    }

    public function hapusMenu(int $menuId): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        $menu = MenuItem::findOrFail($menuId);

        // Menu inti aplikasi tidak boleh dihapus
        if (in_array($menu->key, self::PROTECTED_KEYS)) {
            $this->dispatch('notify', type: 'error', message: 'Menu inti aplikasi tidak bisa dihapus. Nonaktifkan atau ubah status ke Progress jika tidak ingin ditampilkan.');
            return;
        }

        $menu->children()->delete();
        $menu->jabatanAccess()->delete();
        $menu->userAccess()->delete();
        $menu->delete();

        unset($this->allMenuTree, $this->configurableMenuTree);
        $this->dispatch('notify', type: 'success', message: 'Menu berhasil dihapus.');
    }

    public function toggleAktif(int $menuId): void
    {
        /** @var \App\Models\User $a */ $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);

        $menu = MenuItem::findOrFail($menuId);
        $menu->update(['is_active' => ! $menu->is_active]);
        unset($this->allMenuTree, $this->configurableMenuTree);
    }

    public function render()
    {
        return view('livewire.admin.pengaturan-menu');
    }
}
