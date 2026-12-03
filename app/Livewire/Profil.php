<?php

namespace App\Livewire;

use App\Models\Avatar;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Profil Saya')]
class Profil extends Component
{
    use WithFileUploads;

    // ── Edit info ──────────────────────────────────────────────────
    public bool   $editingInfo    = false;
    public string $editNama       = '';
    public string $editHp         = '';
    public string $editEmailPrefix = '';
    public string $editNik        = '';

    // ── Ganti avatar ───────────────────────────────────────────────
    public bool      $showAvatarModal  = false;
    public ?int      $selectedAvatarId = null;
    public ?object   $uploadedAvatar   = null;

    // ── Ganti password ─────────────────────────────────────────────
    public bool   $showPasswordForm   = false;
    public string $currentPassword    = '';
    public string $newPassword        = '';
    public string $newPasswordConfirm = '';
    public bool   $passwordChanged    = false;

    // ── Helper: ambil user yang ter-type ──────────────────────────

    private function authUser(): User
    {
        /** @var User $user */
        $user = Auth::user();
        return $user;
    }

    // ── Computed ───────────────────────────────────────────────────

    #[Computed]
    public function user(): User
    {
        return $this->authUser()->load(['jabatan', 'unit', 'kanwil', 'kppn', 'avatar', 'adminRole']);
    }

    #[Computed]
    public function avatarOptions()
    {
        $user   = $this->user;
        $gender = $user->gender;

        if (! $gender) return Avatar::where('is_silhouette', true)->get();

        $usia = $user->usia;

        $cocok = Avatar::where('gender', $gender)
            ->where('is_silhouette', false)
            ->when($usia, fn ($q) => $q->where('umur_min', '<=', $usia)->where('umur_max', '>=', $usia))
            ->get();

        $siluet = Avatar::where('gender', $gender)->where('is_silhouette', true)->get();

        return $cocok->merge($siluet);
    }

    // ── Edit info ──────────────────────────────────────────────────

    public function bukaEditInfo(): void
    {
        $user = $this->user;
        $this->editNama        = $user->nama;
        $this->editHp          = $user->hp;
        $this->editEmailPrefix = $user->email_prefix ?? '';
        $this->editNik         = $user->nik ?? '';
        $this->editingInfo     = true;
    }

    public function simpanInfo(): void
    {
        $user  = $this->user;
        $rules = [
            'editNama' => 'required|string|max:100',
            'editHp'   => 'required|regex:/^08\d{8,12}$/',
        ];

        if ($user->tipe === 'asn') {
            $rules['editEmailPrefix'] = [
                'required', 'max:60', 'regex:/^[a-zA-Z0-9._-]+$/',
                'unique:users,email_prefix,' . $user->id,
            ];
        } else {
            $rules['editNik'] = [
                'required', 'regex:/^\d{16}$/',
                'unique:users,nik,' . $user->id,
            ];
        }

        $this->validate($rules, [
            'editNama.required'        => 'Nama wajib diisi.',
            'editHp.regex'             => 'Nomor HP harus diawali 08 dan 10–14 digit.',
            'editEmailPrefix.required' => 'Email wajib diisi.',
            'editEmailPrefix.regex'    => 'Email hanya boleh berisi huruf, angka, titik, dan strip.',
            'editEmailPrefix.unique'   => 'Email ini sudah dipakai user lain.',
            'editNik.required'         => 'NIK wajib diisi.',
            'editNik.regex'            => 'NIK harus tepat 16 digit angka.',
            'editNik.unique'           => 'NIK ini sudah dipakai user lain.',
        ]);

        $data = ['nama' => $this->editNama, 'hp' => $this->editHp];
        if ($user->tipe === 'asn') {
            $data['email_prefix'] = $this->editEmailPrefix;
        } else {
            $data['nik'] = $this->editNik;
        }

        $this->authUser()->update($data);
        $this->editingInfo = false;
        unset($this->user);
        $this->dispatch('notify', type: 'success', message: 'Profil berhasil diperbarui.');
    }

    // ── Ganti avatar ───────────────────────────────────────────────

    public function bukaAvatarModal(): void
    {
        $this->selectedAvatarId = $this->user->avatar_id;
        $this->uploadedAvatar   = null;
        $this->showAvatarModal  = true;
    }

    public function simpanAvatar(): void
    {
        if ($this->uploadedAvatar) {
            $this->validate([
                'uploadedAvatar' => 'required|image|mimes:jpg,jpeg,png|max:1024',
            ], ['uploadedAvatar.max' => 'Ukuran file maksimal 1 MB.']);

            $filename = $this->uploadedAvatar->store('', 'avatars');

            $avatar = Avatar::create([
                'filename'      => $filename,
                'gender'        => $this->user->gender ?? 'laki',
                'is_silhouette' => false,
                'umur_min'      => null,
                'umur_max'      => null,
            ]);

            $this->authUser()->update(['avatar_id' => $avatar->id]);
        } elseif ($this->selectedAvatarId) {
            $this->validate([
                'selectedAvatarId' => 'required|exists:avatars,id',
            ]);
            $this->authUser()->update(['avatar_id' => $this->selectedAvatarId]);
        }

        $this->showAvatarModal = false;
        unset($this->user);
        $this->dispatch('notify', type: 'success', message: 'Avatar berhasil diperbarui.');
    }

    // ── Ganti password ─────────────────────────────────────────────

    public function simpanPassword(): void
    {
        if ($this->user->isSekretaris()) return;

        $this->validate([
            'currentPassword'    => 'required',
            'newPassword'        => [
                'required', 'min:8',
                'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[@$!%*?&#^()\-_=+]/',
            ],
            'newPasswordConfirm' => 'required|same:newPassword',
        ], [
            'currentPassword.required'    => 'Password saat ini wajib diisi.',
            'newPassword.required'        => 'Password baru wajib diisi.',
            'newPassword.min'             => 'Password minimal 8 karakter.',
            'newPassword.regex'           => 'Password harus mengandung huruf besar, kecil, angka, dan simbol.',
            'newPasswordConfirm.required' => 'Konfirmasi password wajib diisi.',
            'newPasswordConfirm.same'     => 'Konfirmasi password tidak cocok.',
        ]);

        $authUser = $this->authUser();

        if (! Hash::check($this->currentPassword, $authUser->getAuthPassword())) {
            $this->addError('currentPassword', 'Password saat ini tidak sesuai.');
            return;
        }

        $authUser->update(['password' => Hash::make($this->newPassword)]);

        $this->currentPassword    = '';
        $this->newPassword        = '';
        $this->newPasswordConfirm = '';
        $this->showPasswordForm   = false;
        $this->passwordChanged    = true;
        $this->dispatch('notify', type: 'success', message: 'Password berhasil diubah.');
    }

    public function render()
    {
        return view('livewire.profil', [
            'user' => $this->user,
        ]);
    }
}
