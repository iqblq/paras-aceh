<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MtlPermission;

class MtlPermissionSeeder extends Seeder
{
    public function run(): void
    {

        /*
        |--------------------------------------------------------------------------
        | Kepala Kanwil DJPb
        |--------------------------------------------------------------------------
        |
        | Pimpinan / Executive Monitoring
        |
        | Hak akses:
        | - Melihat seluruh MTL
        | - Tidak mengelola data
        |
        */

        MtlPermission::updateOrCreate(
            [
                'jabatan_id' => 1,
            ],
            [
                'can_create'   => false,
                'can_manage'   => false,
                'can_view_all' => true,
                'can_assign'   => false,
                'can_approve'  => false,
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | Kabid SKKI
        |--------------------------------------------------------------------------
        |
        | Executive Monitoring dan Approval
        |
        | Hak akses:
        | - Melihat seluruh MTL
        | - Melakukan approval
        |
        */

        MtlPermission::updateOrCreate(
            [
                'jabatan_id' => 6,
            ],
            [
                'can_create'   => false,
                'can_manage'   => false,
                'can_view_all' => true,
                'can_assign'   => false,
                'can_approve'  => true,
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | Kasubbag Penilaian Kinerja
        |--------------------------------------------------------------------------
        |
        | Admin Bisnis MTL / Pengelola Utama
        |
        | Hak akses:
        | - Membuat MTL
        | - Mengubah MTL
        | - Menghapus MTL
        | - Mengatur penanggung jawab SKLO
        | - Monitoring dan approval
        |
        */

        MtlPermission::updateOrCreate(
            [
                'jabatan_id' => 10,
            ],
            [
                'can_create'   => true,
                'can_manage'   => true,
                'can_view_all' => true,
                'can_assign'   => true,
                'can_approve'  => true,
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | STA - Supervisi Teknis Aplikasi
        |--------------------------------------------------------------------------
        |
        | Operator Sistem / Backup Admin MTL
        |
        | Hak akses:
        | - Membuat MTL jika diperlukan
        | - Mengelola MTL
        | - Mengatur penugasan
        | - Monitoring dan approval
        |
        */

        MtlPermission::updateOrCreate(
            [
                'jabatan_id' => 39,
            ],
            [
                'can_create'   => true,
                'can_manage'   => true,
                'can_view_all' => true,
                'can_assign'   => true,
                'can_approve'  => true,
            ]
        );

        MtlPermission::updateOrCreate(
    [
        'jabatan_id' => 27,
    ],
    [
        'can_create'   => false,
        'can_manage'   => false,
        'can_view_all' => false,
        'can_assign'   => false,
        'can_approve'  => false,
    ]
);
    }
}