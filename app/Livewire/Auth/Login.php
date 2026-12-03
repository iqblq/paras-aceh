<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Masuk — SI-PANTAS')]
class Login extends Component
{
    public string $identifier       = '';
    public string $password         = '';
    public bool   $rememberUsername = false;

    public function mount(): void
    {
        $saved = request()->cookie('si_pantas_identifier', '');
        if ($saved) {
            $this->identifier       = $saved;
            $this->rememberUsername = true;
        }
    }

    #[Computed]
    public function labelIdentifier(): string
    {
        return preg_match('/^\d{1,18}$/', $this->identifier) ? 'NIP' : 'Username';
    }

    public function login(): void
    {
        $this->validate([
            'identifier' => 'required',
            'password'   => 'required',
        ], [
            'identifier.required' => 'NIP atau username wajib diisi.',
            'password.required'   => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::lower($this->identifier) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('identifier', "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.");
            return;
        }

        $user = \App\Models\User::whereIdentifier($this->identifier)
    ->first();


$attempt = $user && password_verify(
    $this->password,
    $user->password
);


if($attempt){

    Auth::login($user);

}

        if (! $attempt) {
            RateLimiter::hit($throttleKey, 300);
            $label = $this->labelIdentifier();
            $this->addError('identifier', "{$label} atau password salah.");
            $this->password = '';
            $this->dispatch('password-cleared');
            return;
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        if ($this->rememberUsername) {
            Cookie::queue('si_pantas_identifier', $this->identifier, 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('si_pantas_identifier'));
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        activity('auth')
            ->causedBy($user)
            ->performedOn($user)
            ->withProperties(['ip' => request()->ip()])
            ->event('login')
            ->log('Login');

        if ($user->is_first_login) {
            $this->redirect(
                $user->avatar_id
                    ? route('first-login.password')
                    : route('first-login.avatar'),
                navigate: true
            );
            return;
        }

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
