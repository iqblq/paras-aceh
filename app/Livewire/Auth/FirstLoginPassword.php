<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Buat Password — SI-PANTAS')]
class FirstLoginPassword extends Component
{
    public string $password         = '';
    public string $passwordConfirm  = '';

    public function mount(): void
    {
        $user = Auth::user();

        if (! $user->is_first_login) {
            $this->redirect(route('dashboard'), navigate: true);
            return;
        }

        // Belum pilih avatar → kembali ke step 1
        if (! $user->avatar_id) {
            $this->redirect(route('first-login.avatar'), navigate: true);
        }
    }

    public function simpan(): void
    {
        $this->validate([
            'password' => [
                'required',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&#^()\-_=+]/',
            ],
            'passwordConfirm' => 'required|same:password',
        ], [
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal 8 karakter.',
            'password.regex'         => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'passwordConfirm.required' => 'Konfirmasi password wajib diisi.',
            'passwordConfirm.same'   => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();
        $user->update([
            'password'       => Hash::make($this->password),
            'is_first_login' => false,
        ]);

        // Hapus generated_password dari registration_request jika ada
        $user->registrationRequest?->update(['generated_password' => null]);

        session()->regenerate();

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.first-login-password');
    }
}
