<?php

namespace App\Livewire\Admin;

use App\Helpers\Generator;
use App\Models\AdminRole;
use App\Models\Jabatan;
use App\Models\User;
use App\Models\UserJabatanTambahan;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Detail User')]
class DetailUser extends Component
{
    public User $user;

    // ── Edit info dasar ────────────────────────────────────────────
    public bool   $editingInfo = false;
    public string $editNama    = '';
    public string $editHp      = '';

    // ── Admin role ─────────────────────────────────────────────────
    public bool   $showRoleModal = false;
    public string $newRole       = '';

    // ── Jabatan tambahan ───────────────────────────────────────────
    public bool   $showJabatanTambahanModal = false;
    public string $newJabatanTambahanId     = '';
    public string $newJabatanTambahanCatatan = '';

    // ── Reset password ─────────────────────────────────────────────
    public bool    $showPasswordModal  = false;
    public string  $newPasswordManual  = '';  // hanya untuk Sekretaris
    public ?string $generatedPassword  = null;

    public function mount(User $user): void
    {
        $this->authorize('view', $user);
        $this->user = $user->load(['jabatan', 'unit', 'kanwil', 'kppn', 'adminRole', 'jabatanTambahan.jabatan', 'avatar']);
    }

    // ── Edit info ──────────────────────────────────────────────────

    public function bukaEditInfo(): void
    {
        $this->editNama = $this->user->nama;
        $this->editHp   = $this->user->hp;
        $this->editingInfo = true;
    }

    public function simpanInfo(): void
    {
        $this->authorize('update', $this->user);

        $this->validate([
            'editNama' => 'required|string|max:100',
            'editHp'   => 'required|regex:/^08\d{8,12}$/',
        ], [
            'editNama.required' => 'Nama wajib diisi.',
            'editHp.regex'      => 'Nomor HP harus diawali 08 dan 10–14 digit.',
        ]);

        $this->user->update(['nama' => $this->editNama, 'hp' => $this->editHp]);
        $this->user->refresh();
        $this->editingInfo = false;
        $this->dispatch('notify', type: 'success', message: 'Data berhasil diperbarui.');
    }

    // ── Admin Role ─────────────────────────────────────────────────

    public function bukaRoleModal(): void
    {
        $this->newRole      = '';
        $this->showRoleModal = true;
    }

    public function assignRole(): void
    {
        $this->validate([
            'newRole' => 'required|in:superadmin,admin_kanwil,admin_kppn',
        ], ['newRole.required' => 'Pilih role yang akan diberikan.']);

        $this->authorize('assignAdminRole', [$this->user, $this->newRole]);

        AdminRole::create([
            'user_id'     => $this->user->id,
            'role'        => $this->newRole,
            'assigned_by' => Auth::id(),
        ]);

        $this->user->refresh()->load('adminRole');
        $this->showRoleModal = false;

        activity('role')
            ->causedBy(Auth::user())
            ->performedOn($this->user)
            ->withProperties(['role' => $this->newRole])
            ->event('role_assigned')
            ->log("Role {$this->newRole} diberikan");

        $this->dispatch('notify', type: 'success', message: 'Role admin berhasil diberikan.');
    }

    public function revokeRole(): void
    {
        $this->authorize('revokeAdminRole', $this->user);

        $revokedRole = $this->user->adminRole?->role;
        $this->user->adminRole?->delete();
        $this->user->refresh()->load('adminRole');

        activity('role')
            ->causedBy(Auth::user())
            ->performedOn($this->user)
            ->withProperties(['role' => $revokedRole])
            ->event('role_revoked')
            ->log("Role {$revokedRole} dicabut");

        $this->dispatch('notify', type: 'success', message: 'Role admin berhasil dicabut.');
    }

    #[Computed]
    public function assignableRoles(): array
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        if ($admin->isSuperadmin()) {
            return ['superadmin' => 'Superadmin', 'admin_kanwil' => 'Admin Kanwil', 'admin_kppn' => 'Admin KPPN'];
        }
        if ($admin->isAdminKanwil()) {
            return ['admin_kppn' => 'Admin KPPN'];
        }
        return [];
    }

    // ── Jabatan Tambahan ───────────────────────────────────────────

    public function bukaJabatanTambahan(): void
    {
        $this->newJabatanTambahanId      = '';
        $this->newJabatanTambahanCatatan = '';
        $this->showJabatanTambahanModal  = true;
    }

    #[Computed]
    public function jabatanTambahanOptions()
    {
        $tipeKantor = $this->user->kanwil_id ? 'kanwil'
            : ($this->user->kppn?->tipe === 'A1' ? 'kppn_a1' : 'kppn_a2');

        // Jabatan struktural level 2-3 yang belum dimiliki user
        $existing = $this->user->jabatanTambahan->pluck('jabatan_id');

        return Jabatan::where('tipe_kantor', $tipeKantor)
            ->whereIn('level', [2, 3])
            ->where('kategori', 'struktural')
            ->whereNotIn('id', $existing)
            ->orderBy('level')
            ->orderBy('nama')
            ->get();
    }

    public function simpanJabatanTambahan(): void
    {
        $this->authorize('update', $this->user);

        $this->validate([
            'newJabatanTambahanId' => 'required|exists:jabatans,id',
        ], ['newJabatanTambahanId.required' => 'Pilih jabatan terlebih dahulu.']);

        UserJabatanTambahan::create([
            'user_id'    => $this->user->id,
            'jabatan_id' => $this->newJabatanTambahanId,
            'catatan'    => $this->newJabatanTambahanCatatan ?: null,
        ]);

        $this->user->refresh()->load(['jabatan', 'unit', 'jabatanTambahan.jabatan', 'kppn']);
        app(ChatService::class)->setupGroupsForUser($this->user);

        $this->showJabatanTambahanModal = false;
        $this->dispatch('notify', type: 'success', message: 'Jabatan tambahan berhasil ditambahkan.');
    }

    public function hapusJabatanTambahan(int $id): void
    {
        $this->authorize('update', $this->user);
        UserJabatanTambahan::findOrFail($id)->delete();
        $this->user->refresh()->load('jabatanTambahan.jabatan');
        $this->dispatch('notify', type: 'success', message: 'Jabatan tambahan dihapus.');
    }

    // ── Reset Password ─────────────────────────────────────────────

    public function bukaPasswordModal(): void
    {
        $this->newPasswordManual = '';
        $this->generatedPassword = null;
        $this->showPasswordModal = true;
    }

    public function resetPassword(): void
    {
        $this->authorize('update', $this->user);

        if ($this->user->isSekretaris()) {
            $this->validate([
                'newPasswordManual' => [
                    'required', 'min:8',
                    'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[@$!%*?&#^()\-_=+]/',
                ],
            ], [
                'newPasswordManual.required' => 'Password wajib diisi.',
                'newPasswordManual.min'      => 'Password minimal 8 karakter.',
                'newPasswordManual.regex'    => 'Password harus mengandung huruf besar, kecil, angka, dan simbol.',
            ]);

            $this->user->update([
                'password'       => Hash::make($this->newPasswordManual),
                'is_first_login' => true,
            ]);

            $this->generatedPassword = $this->newPasswordManual;
        } else {
            $plain = Generator::password();
            $this->user->update([
                'password'       => Hash::make($plain),
                'is_first_login' => true,
            ]);
            $this->generatedPassword = $plain;
        }

        $this->user->refresh();

        activity('keamanan')
            ->causedBy(Auth::user())
            ->performedOn($this->user)
            ->event('password_reset')
            ->log('Password direset oleh admin');
    }

    public function render()
    {
        return view('livewire.admin.detail-user');
    }
}
