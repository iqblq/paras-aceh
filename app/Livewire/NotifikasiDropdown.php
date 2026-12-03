<?php

namespace App\Livewire;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotifikasiDropdown extends Component
{
    public bool $open = false;

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function tandaiDibaca(int $id): void
    {
        Notifikasi::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);
    }

    public function tandaiSemuaDibaca(): void
    {
        Notifikasi::where('user_id', Auth::id())
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $this->dispatch('notify', type: 'success', message: 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function hapus(int $id): void
    {
        Notifikasi::where('id', $id)->where('user_id', Auth::id())->delete();
    }

    #[On('notifikasi-baru')]
    public function refresh(): void {}

    public function render()
    {
        $notifs  = Notifikasi::where('user_id', Auth::id())
            ->orderByRaw('dibaca_at IS NOT NULL')
            ->latest()
            ->limit(20)
            ->get();

        $unread = $notifs->whereNull('dibaca_at')->count();

        return view('livewire.notifikasi-dropdown', compact('notifs', 'unread'));
    }
}
