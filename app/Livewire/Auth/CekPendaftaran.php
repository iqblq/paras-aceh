<?php

namespace App\Livewire\Auth;

use App\Models\RegistrationRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Cek Status Pendaftaran — SI-PANTAS')]
class CekPendaftaran extends Component
{
    public string  $nip      = '';
    public string  $token    = '';
    public bool    $checked  = false;
    public ?RegistrationRequest $result = null;

    public function cek(): void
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

        $this->result = RegistrationRequest::where('nip', $this->nip)
            ->where('token', strtoupper(trim($this->token)))
            ->with(['jabatan', 'kanwil', 'kppn', 'reviewedBy'])
            ->latest()
            ->first();

        $this->checked = true;
    }

    public function render()
    {
        return view('livewire.auth.cek-pendaftaran');
    }
}
