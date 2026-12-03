<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use App\Models\TlAssignment;
use Illuminate\Support\Facades\Auth;

class MyMtl extends Component
{

    protected $listeners = [
        'progress-updated' => '$refresh',
    ];


    public function render()
    {

        $jabatanId = Auth::user()->jabatan_id;


        $assignments = TlAssignment::with([
                'matrix',
                'jabatan'
            ])
            ->where(
                'jabatan_id',
                $jabatanId
            )
            ->latest()
            ->get();



        return view(
            'components.mtl.my-mtl',
            [
                'assignments'=>$assignments
            ]
        )
        ->layout(
            'components.layouts.app'
        );

    }

}