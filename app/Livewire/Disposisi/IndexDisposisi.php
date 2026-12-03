<?php

namespace App\Livewire\Disposisi;

use Livewire\Component;
use App\Models\Disposition;

class IndexDisposisi extends Component
{
    public function render()
    {
        return view('components.disposisi.index-disposisi', [
            'dispositions' => Disposition::latest()->get(),
        ]);
    }
}