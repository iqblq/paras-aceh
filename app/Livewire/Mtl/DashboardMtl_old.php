<?php

namespace App\Livewire\Mtl;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

use App\Models\TlMatrix;
use App\Models\TlAssignment;
use App\Models\Jabatan;


#[Layout('components.layouts.app')]
#[Title('Dashboard MTL')]
class DashboardMtl extends Component
{

    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    */

    public $bidang_id = '';

    public $status_kepatuhan = 'all';





    public function render()
    {


        /*
        |--------------------------------------------------------------------------
        | Dropdown Bidang
        |--------------------------------------------------------------------------
        */


        $bidangs = Jabatan::where(
                'tipe_kantor',
                'kanwil'
            )
            ->whereNotNull(
                'unit_nama'
            )
            ->select(
                'unit_nama'
            )
            ->distinct()
            ->orderBy(
                'unit_nama'
            )
            ->get();







        /*
        |--------------------------------------------------------------------------
        | QUERY DATA MTL
        |--------------------------------------------------------------------------
        */


        $query = TlMatrix::with([

            'assignments.jabatan'

        ]);





        /*
        |--------------------------------------------------------------------------
        | FILTER BIDANG
        |--------------------------------------------------------------------------
        */


        if($this->bidang_id !== ''){


            $query->whereHas(
                'assignments.jabatan',
                function($q){

                    $q->where(
                        'unit_nama',
                        $this->bidang_id
                    );

                }
            );


        }






        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */


        $mtls = $query
            ->latest()
            ->get();







        /*
        |--------------------------------------------------------------------------
        | FILTER KEPATUHAN
        |--------------------------------------------------------------------------
        */


        if(
            $this->status_kepatuhan !== 'all'
        ){


            $mtls = $mtls
                ->filter(function($mtl){


                    return
                    $mtl->compliance_status
                    ===
                    $this->status_kepatuhan;


                });


        }









        /*
        |--------------------------------------------------------------------------
        | KPI COMPLIANCE
        |--------------------------------------------------------------------------
        */


        $onTrack = $mtls
            ->where(
                'compliance_status',
                'on_track'
            )
            ->count();



        $onTime = $mtls
            ->where(
                'compliance_status',
                'on_time'
            )
            ->count();



        $late = $mtls
            ->where(
                'compliance_status',
                'late'
            )
            ->count();



        $overdue = $mtls
            ->where(
                'compliance_status',
                'overdue'
            )
            ->count();









        /*
        |--------------------------------------------------------------------------
        | DATA CHART
        |--------------------------------------------------------------------------
        */


        $complianceChart = [

            'on_track' => $onTrack,

            'on_time' => $onTime,

            'late' => $late,

            'overdue' => $overdue,

        ];









        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */


        return view(
            'components.mtl.dashboard-mtl',
            [


            /*
            |--------------------------------------------------------------------------
            | KPI WORKFLOW
            |--------------------------------------------------------------------------
            */


            'totalMtl' => $mtls->count(),



            'opened' => $mtls
                ->where('status','opened')
                ->count(),



            'working' => TlAssignment::whereIn(
                    'tl_matrix_id',
                    $mtls->pluck('id')
                )
                ->where('status','working')
                ->count(),



            'submitted' => TlAssignment::whereIn(
                    'tl_matrix_id',
                    $mtls->pluck('id')
                )
                ->where('status','submitted')
                ->count(),




            'approved' => TlAssignment::whereIn(
                    'tl_matrix_id',
                    $mtls->pluck('id')
                )
                ->where('status','approved')
                ->count(),






            /*
            |--------------------------------------------------------------------------
            | COMPLIANCE
            |--------------------------------------------------------------------------
            */


            'onTrack' => $onTrack,

            'onTime' => $onTime,

            'late' => $late,

            'overdue' => $overdue,



            'complianceChart' => $complianceChart,



            /*
            |--------------------------------------------------------------------------
            | DATA
            |--------------------------------------------------------------------------
            */


            'mtls' => $mtls,

            'bidangs' => $bidangs,


            ]

        );


    }


}