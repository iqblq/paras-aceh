<?php

namespace App\Livewire;

use App\Models\Kppn;
use App\Models\User;
use App\Models\TlMatrix;
use App\Models\RegistrationRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;


#[Layout('components.layouts.app')]
#[Title('Dashboard')]

class Dashboard extends Component
{


    public function render()
    {

        /** @var User $user */

        $user = Auth::user()
            ->load([
                'jabatan',
                'unit',
                'kanwil',
                'kppn',
                'adminRole'
            ]);


        $stats = $this->buildStats($user);


        return view(
            'livewire.dashboard',
            compact(
                'user',
                'stats'
            )
        );

    }





    private function buildStats(User $user): array
    {


        $base = [
            'user' => $user
        ];






        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN
        |--------------------------------------------------------------------------
        */


        if ($user->isSuperadmin()) {


            return array_merge($base,[


                'totalUser'
                    =>
                    User::count(),


                'userAktif'
                    =>
                    User::where(
                        'status',
                        'active'
                    )
                    ->count(),


                'totalKanwil'
                    =>
                    \App\Models\Kanwil::count(),


                'totalKppn'
                    =>
                    Kppn::count(),


                'pending'
                    =>
                    RegistrationRequest::where(
                        'status',
                        'pending'
                    )
                    ->count(),


                'logHariIni'
                    =>
                    Activity::whereDate(
                        'created_at',
                        today()
                    )
                    ->count(),


            ]);

        }







        /*
        |--------------------------------------------------------------------------
        | ADMIN KANWIL
        |--------------------------------------------------------------------------
        */


        if ($user->isAdminKanwil()) {


            $kppnIds = Kppn::where(
                'kanwil_id',
                $user->kanwil_id
            )
            ->pluck('id');



            return array_merge($base,[


                'totalUser'
                    =>
                    User::manageableBy($user)
                    ->count(),



                'userAktif'
                    =>
                    User::manageableBy($user)
                    ->where(
                        'status',
                        'active'
                    )
                    ->count(),



                'totalKppn'
                    =>
                    $kppnIds->count(),



                'pending'
                    =>
                    RegistrationRequest::where(
                        'status',
                        'pending'
                    )
                    ->where(function($q) use ($user,$kppnIds){


                        $q->where(
                            'kanwil_id',
                            $user->kanwil_id
                        )
                        ->orWhereIn(
                            'kppn_id',
                            $kppnIds
                        );


                    })
                    ->count(),



                'logHariIni'
                    =>
                    Activity::whereDate(
                        'created_at',
                        today()
                    )
                    ->whereIn(
                        'causer_id',
                        User::manageableBy($user)
                        ->pluck('id')
                    )
                    ->count(),



            ]);


        }








        /*
        |--------------------------------------------------------------------------
        | ADMIN KPPN
        |--------------------------------------------------------------------------
        */


        if ($user->isAdminKppn()) {


            return array_merge($base,[


                'totalUser'
                    =>
                    User::manageableBy($user)
                    ->count(),



                'userAktif'
                    =>
                    User::manageableBy($user)
                    ->where(
                        'status',
                        'active'
                    )
                    ->count(),



                'pending'
                    =>
                    RegistrationRequest::where(
                        'status',
                        'pending'
                    )
                    ->where(
                        'kppn_id',
                        $user->kppn_id
                    )
                    ->count(),



                'logHariIni'
                    =>
                    Activity::whereDate(
                        'created_at',
                        today()
                    )
                    ->whereIn(
                        'causer_id',
                        User::manageableBy($user)
                        ->pluck('id')
                    )
                    ->count(),


            ]);


        }








        /*
        |--------------------------------------------------------------------------
        | USER / LO / PELAKSANA MTL
        |--------------------------------------------------------------------------
        */


        $jabatanIds = $user->semuaJabatanIds();




        /*
        |--------------------------------------------------------------------------
        | MTL berdasarkan SKLO
        |--------------------------------------------------------------------------
        */


        $mtlSaya = TlMatrix::whereHas(
            'assignments',
            function($q) use ($jabatanIds){


                $q->whereIn(
                    'jabatan_id',
                    $jabatanIds
                );


            }
        );





        return array_merge($base,[



            'logSendiri'
                =>
                Activity::where(
                    'causer_id',
                    $user->id
                )
                ->count(),




            /*
            |--------------------------------------------------------------------------
            | Total MTL yang menjadi tanggung jawab jabatan
            |--------------------------------------------------------------------------
            */


            'totalMtl'
                =>
                (clone $mtlSaya)
                ->count(),






            /*
            |--------------------------------------------------------------------------
            | MTL masih berjalan
            |--------------------------------------------------------------------------
            */


            'mtlBerjalan'
                =>
                (clone $mtlSaya)
                ->whereIn(
                    'status',
                    [
                        'opened',
                        'process'
                    ]
                )
                ->count(),






            /*
            |--------------------------------------------------------------------------
            | MTL selesai
            |--------------------------------------------------------------------------
            */


            'mtlSelesai'
                =>
                (clone $mtlSaya)
                ->where(
                    'status',
                    'closed'
                )
                ->count(),



        ]);

    }


}