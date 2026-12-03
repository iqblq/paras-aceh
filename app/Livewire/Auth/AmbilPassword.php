<?php

namespace App\Livewire\Auth;

use App\Models\RegistrationRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Ambil Password — SI-PANTAS')]
class AmbilPassword extends Component
{
    public string  $nip           = '';
    public string  $token         = '';
    public ?string $generatedPassword = null;
    public bool    $submitted     = false;

    public function cari(): void
    {
        $this->validate([
            'nip'   => 'required|regex:/^\d{18}$/',
            'token' => 'required|size:4',
        ], [
            'nip.required'   => 'NIP wajib diisi.',
            'nip.regex'      => 'NIP harus 18 digit angka.',
            'token.required' => 'Token wajib diisi.',
            'token.size'     => 'Token harus tepat 4 karakter.',
        ]);

        $request = RegistrationRequest::where('nip', $this->nip)
            ->where('token', strtoupper(trim($this->token)))
            ->where('status', 'approved')
            ->whereNotNull('generated_password')
            ->first();

        if (! $request) {
            $this->addError('token', 'NIP / token tidak ditemukan, atau permohonan belum disetujui.');
            return;
        }

        $this->generatedPassword = $request->generated_password;
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.auth.ambil-password');
    }
}
