<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Token Pendaftaran — SI-PANTAS')]
class TokenDisplay extends Component
{
    public string $token = '';
    public string $nip   = '';

    public function mount(): void
    {
        $this->token = session('register_token', '');
        $this->nip   = session('register_nip', '');

        // Jika tidak ada token di session, kembalikan ke halaman daftar
        if (! $this->token) {
            $this->redirect(route('register'), navigate: true);
            return;
        }

        // Hapus dari session agar tidak bisa diakses ulang
        session()->forget(['register_token', 'register_nip']);
    }

    public function render()
    {
        return view('livewire.auth.token-display');
    }
}
