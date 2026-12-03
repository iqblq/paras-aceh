<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\MenuJabatanAccess;
use Illuminate\Database\Seeder;

class ModuleMenuSeeder extends Seeder
{
    public function run(): void
    {


        /*
        |--------------------------------------------------------------------------
        | NONAKTIFKAN MENU MTL LAMA
        |--------------------------------------------------------------------------
        |
        | Tidak dihapus agar aman terhadap foreign key
        |
        */

        MenuItem::whereIn('key', [
            'mtl.dashboard',
            'mtl.matrix',
            'mtl.monitor',
            'mtl.saya',
        ])
        ->update([
            'is_active' => false,
        ]);



        /*
        |--------------------------------------------------------------------------
        | MODUL 4 - MTL
        |--------------------------------------------------------------------------
        */


        $mtl = MenuItem::updateOrCreate(
            [
                'key' => 'mtl',
            ],
            [
                'nama' => 'MTL',
                'icon' => 'clipboard-document-check',
                'route_name' => null,
                'parent_id' => null,
                'urutan' => 10,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' => 'Monitoring dan pengelolaan tindak lanjut',
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | 1. INPUT & KELOLA MTL
        |--------------------------------------------------------------------------
        */

        $manage = MenuItem::updateOrCreate(
            [
                'key' => 'mtl.manage',
            ],
            [
                'nama' => 'Input & Kelola MTL',
                'icon' => 'clipboard-document-check',
                'route_name' => 'mtl.index',
                'parent_id' => $mtl->id,
                'urutan' => 1,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' =>
                    'Input Nota Dinas, membuat matriks, dan membagi penugasan MTL',
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | 2. TINDAK LANJUT SAYA
        |--------------------------------------------------------------------------
        */

        $myTask = MenuItem::updateOrCreate(
            [
                'key' => 'mtl.my-task',
            ],
            [
                'nama' => 'Tindak Lanjut Saya',
                'icon' => 'check-circle',
                'route_name' => 'mtl.saya',
                'parent_id' => $mtl->id,
                'urutan' => 2,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' =>
                    'Daftar tugas tindak lanjut yang diberikan kepada saya',
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | 3. MONITORING & DASHBOARD MTL
        |--------------------------------------------------------------------------
        */

        $monitoring = MenuItem::updateOrCreate(
            [
                'key' => 'mtl.monitoring',
            ],
            [
                'nama' => 'Monitoring & Dashboard MTL',
                'icon' => 'chart-bar',
                'route_name' => 'mtl.dashboard',
                'parent_id' => $mtl->id,
                'urutan' => 3,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' =>
                    'Dashboard statistik, aging, dan monitoring seluruh MTL',
            ]
        );


        /*
|--------------------------------------------------------------------------
| AKSES MENU MTL
|--------------------------------------------------------------------------
|
| 39 = STA
| 27 = Subbag Penilaian Kinerja
| 1  = Kepala Kanwil
| 6  = Kabid SKKI
|
*/


$aksesMtl = [

    // STA - Admin Sistem / Backup Operator
    [
        'jabatan_id' => 39,
        'level' => 'operator',
        'menus' => [
            $mtl,
            $manage,
            $myTask,
            $monitoring,
        ],
    ],


    // Subbag Penilaian Kinerja - Admin Bisnis
    [
        'jabatan_id' => 27,
        'level' => 'operator',
        'menus' => [
            $mtl,
            $manage,
            $myTask,
            $monitoring,
        ],
    ],


    // Kepala Kanwil - Executive
    [
        'jabatan_id' => 1,
        'level' => 'monitor',
        'menus' => [
            $mtl,
            $monitoring,
        ],
    ],


    // Kabid SKKI - Executive
    [
        'jabatan_id' => 6,
        'level' => 'monitor',
        'menus' => [
            $mtl,
            $monitoring,
        ],
    ],

];



/*
|--------------------------------------------------------------------------
| Bersihkan akses lama
|--------------------------------------------------------------------------
*/

MenuJabatanAccess::whereIn(
    'jabatan_id',
    [39,27,1,6]
)
->whereIn(
    'menu_item_id',
    [
        $mtl->id,
        $manage->id,
        $myTask->id,
        $monitoring->id,
    ]
)
->delete();



/*
|--------------------------------------------------------------------------
| Insert akses baru
|--------------------------------------------------------------------------
*/

foreach ($aksesMtl as $akses) {

    foreach ($akses['menus'] as $menu) {

        MenuJabatanAccess::create([

            'menu_item_id' => $menu->id,

            'jabatan_id' => $akses['jabatan_id'],

            'unit_id' => 0,

            'access_level' => $akses['level'],

        ]);

    }

}


        /*
        |--------------------------------------------------------------------------
        | MODUL 5 - DISPOSISI DIGITAL
        |--------------------------------------------------------------------------
        */


        $administrasi = MenuItem::firstOrCreate(
            [
                'key' => 'administrasi',
            ],
            [
                'nama' => 'Administrasi',
                'icon' => 'document-text',
                'route_name' => null,
                'parent_id' => null,
                'urutan' => 20,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' => 'Administrasi internal',
            ]
        );



        MenuItem::firstOrCreate(
            [
                'key' => 'administrasi.disposisi',
            ],
            [
                'nama' => 'Disposisi Digital',
                'icon' => 'paper-airplane',
                'route_name' => 'disposisi.index',
                'parent_id' => $administrasi->id,
                'urutan' => 1,
                'is_public' => false,
                'is_active' => true,
                'has_access_level' => true,
                'status' => 'published',
                'deskripsi' =>
                    'Pengelolaan disposisi pimpinan',
            ]
        );


    }
}