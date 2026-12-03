<?php

namespace App\Services;

use App\Models\TlMatrix;


class MtlDashboardService
{

    /**
     * Summary utama dashboard
     */
    public function summary(): array
{

    $mtls = TlMatrix::all();


    return [

        'total' => $mtls->count(),


        'on_track' => $mtls
            ->filter(fn($mtl) =>
                $mtl->compliance_status === 'on_track'
            )
            ->count(),


        'overdue' => $mtls
            ->filter(fn($mtl) =>
                $mtl->compliance_status === 'overdue'
            )
            ->count(),


        'on_time' => $mtls
            ->filter(fn($mtl) =>
                $mtl->compliance_status === 'on_time'
            )
            ->count(),


        'late' => $mtls
            ->filter(fn($mtl) =>
                $mtl->compliance_status === 'late'
            )
            ->count(),

    ];

}



    /**
     * Daftar MTL yang perlu perhatian
     */
    public function priorityList()
{

    return TlMatrix::all()

        ->filter(function($mtl){

            return in_array(
                $mtl->compliance_status,
                [
                    'overdue',
                    'late'
                ]
            );

        })

        ->sortBy('deadline_penyelesaian')

        ->take(10)

        ->values();

}



    /**
     * Statistik per unit
     */
    public function byUnit()
    {

        return TlMatrix::with('units')
            ->get()
            ->flatMap(function($mtl){

                return $mtl->units->map(function($unit){

                    return [
                        'unit'=>$unit->nama_unit,
                        'jumlah'=>1
                    ];

                });

            })

            ->groupBy('unit')

            ->map(function($items,$unit){

                return [
                    'unit'=>$unit,
                    'jumlah'=>$items->count()
                ];

            })

            ->values();

    }


}