<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\AdminRole;
use App\Models\Jabatan;
use App\Models\Kanwil;


class UserSeeder extends Seeder
{

    public function run(): void
    {

        $kanwilAceh = Kanwil::where(
            'provinsi',
            'Aceh'
        )->first();



        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN APLIKASI
        |--------------------------------------------------------------------------
        |
        | STA SKKI
        |
        */


        $jabatanSTA = Jabatan::where(
            'nama',
            'Pelaksana Seksi Supervisi Teknis Aplikasi'
        )
        ->where(
            'tipe_kantor',
            'kanwil'
        )
        ->first();



        $budi = User::create([

            'tipe'=>'asn',

            'nip'=>'197501011999031001',

            'email_prefix'=>'budi.santoso',

            'nama'=>'Budi Santoso',

            'hp'=>'081234567890',

            'kanwil_id'=>$kanwilAceh->id,

            'jabatan_id'=>$jabatanSTA->id,

            'password'=>Hash::make(
                'password123'
            ),

            'is_first_login'=>false,

            'status'=>'active',

        ]);



        AdminRole::create([

            'user_id'=>$budi->id,

            'role'=>'superadmin',

        ]);






        /*
        |--------------------------------------------------------------------------
        | LO KANWIL MTL
        |--------------------------------------------------------------------------
        |
        | Pak Panda
        |
        */


        $jabatanLO = Jabatan::where(
            'nama',
            'Kepala Subbagian Penilaian Kinerja'
        )
        ->where(
            'tipe_kantor',
            'kanwil'
        )
        ->first();



        User::create([

            'tipe'=>'asn',

            'nip'=>'198002022006012002',

            'email_prefix'=>'panda',

            'nama'=>'Panda',

            'hp'=>'081234567891',

            'kanwil_id'=>$kanwilAceh->id,

            'jabatan_id'=>$jabatanLO->id,

            'password'=>Hash::make(
                'password123'
            ),

            'is_first_login'=>false,

            'status'=>'active',

        ]);







        /*
        |--------------------------------------------------------------------------
        | KEPALA KANWIL
        |--------------------------------------------------------------------------
        */


        $jabatanKepala = Jabatan::where(
            'nama',
            'Kepala Kanwil DJPb'
        )
        ->where(
            'tipe_kantor',
            'kanwil'
        )
        ->first();



        User::create([

            'tipe'=>'asn',

            'nip'=>'198001012005011001',

            'email_prefix'=>'kepala.kanwil',

            'nama'=>'Kepala Kanwil DJPb',

            'hp'=>'081234567892',

            'kanwil_id'=>$kanwilAceh->id,

            'jabatan_id'=>$jabatanKepala->id,

            'password'=>Hash::make(
                'password123'
            ),

            'is_first_login'=>false,

            'status'=>'active',

        ]);







        /*
        |--------------------------------------------------------------------------
        | KABID SKKI
        |--------------------------------------------------------------------------
        */


        $jabatanKabid = Jabatan::where(
            'nama',
            'Kepala Bidang Supervisi KPPN dan Kepatuhan Internal'
        )
        ->where(
            'tipe_kantor',
            'kanwil'
        )
        ->first();



        User::create([

            'tipe'=>'asn',

            'nip'=>'198503032010011001',

            'email_prefix'=>'kabid.skki',

            'nama'=>'Kabid SKKI',

            'hp'=>'081234567893',

            'kanwil_id'=>$kanwilAceh->id,

            'jabatan_id'=>$jabatanKabid->id,

            'password'=>Hash::make(
                'password123'
            ),

            'is_first_login'=>false,

            'status'=>'active',

        ]);



    }

}