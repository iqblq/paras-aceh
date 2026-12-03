<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use App\Models\Tiket;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Lazy;
use Livewire\Component;

class FabToggle extends Component
{
    public int $pengaduanBadge = 0;
    public int $chatBadge      = 0;

    public function mount(): void
    {
        $this->refreshBadges();
    }

    public function refreshBadges(): void
    {
        $user = Auth::user();

        if (! $user->isSuperadmin()) {
            $this->pengaduanBadge = Tiket::where('user_id', $user->id)
                ->whereIn('status', ['baru', 'diproses', 'selesai'])
                ->count();
        }

        $this->chatBadge = ChatMessage::unreadCountForUser($user);
    }

    public function render()
    {
        return view('livewire.fab-toggle');
    }
}
