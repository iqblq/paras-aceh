<?php

namespace App\Livewire\Auth;

use App\Models\Avatar;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Pilih Avatar — SI-PANTAS')]
class FirstLoginAvatar extends Component
{
    public ?int $selectedAvatarId = null;

    public function mount(): void
    {
        $user = Auth::user();

        // Sudah selesai first-login → ke dashboard
        if (! $user->is_first_login) {
            $this->redirect(route('dashboard'), navigate: true);
            return;
        }

        // Avatar sudah dipilih → lanjut ke step password
        if ($user->avatar_id) {
            $this->redirect(route('first-login.password'), navigate: true);
        }
    }

    public function simpan(): void
    {
        $this->validate([
            'selectedAvatarId' => 'required|exists:avatars,id',
        ], [
            'selectedAvatarId.required' => 'Pilih salah satu avatar terlebih dahulu.',
            'selectedAvatarId.exists'   => 'Avatar tidak valid.',
        ]);

        $user = Auth::user();
        $user->update(['avatar_id' => $this->selectedAvatarId]);

        // Sekretaris tidak set password sendiri → langsung selesai first-login
        if ($user->isSekretaris()) {
            $user->update(['is_first_login' => false]);
            session()->regenerate();
            $this->redirect(route('dashboard'), navigate: true);
            return;
        }

        $this->redirect(route('first-login.password'), navigate: true);
    }

    public function render()
    {
        $user    = Auth::user();
        $avatars = Avatar::where('gender', $user->gender)
            ->where(function ($q) use ($user) {
                $usia = $user->usia;
                if ($usia === null) {
                    $q->where('is_silhouette', true);
                } else {
                    $q->where('is_silhouette', false)
                        ->where('umur_min', '<=', $usia)
                        ->where('umur_max', '>=', $usia)
                        ->orWhere('is_silhouette', true)->where('gender', $user->gender);
                }
            })
            ->orderBy('is_silhouette')
            ->get();

        // Fallback: jika tidak ada avatar yang cocok, tampilkan semua
        if ($avatars->isEmpty()) {
            $avatars = Avatar::all();
        }

        return view('livewire.auth.first-login-avatar', compact('avatars'));
    }
}
