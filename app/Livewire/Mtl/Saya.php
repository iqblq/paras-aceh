<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use App\Models\TlAssignment;
use Illuminate\Support\Facades\Auth;

class Saya extends Component
{

    public function render()
    {

        $assignments = TlAssignment::with([
                'matrix',
                'jabatan'
            ])
            ->where(
                'jabatan_id',
                Auth::user()->jabatan_id
            )
            ->latest()
            ->get();


        return view(
            'components.mtl.saya',
            [
                'assignments'=>$assignments
            ]
        );
    }

}