<?php

namespace App\Livewire;

use App\Models\Tiket;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Tiket Saya')]
class TiketSaya extends Component
{
    use WithPagination;

    public ?int $detailId = null;

    public function lihat(int $id): void
    {
        $this->detailId = $this->detailId === $id ? null : $id;
    }

    public function render()
    {
        $tikets = Tiket::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $detail = $this->detailId
            ? Tiket::where('id', $this->detailId)->where('user_id', Auth::id())->first()
            : null;

        return view('livewire.tiket-saya', compact('tikets', 'detail'));
    }
}
