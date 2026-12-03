<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use App\Models\TlMatrix;
use App\Models\TlProgressHistory;
use App\Models\TlDocument;
use Carbon\Carbon;


class DevelopmentSeeder extends Seeder
{

    public function run(): void
    {


        /*
        |--------------------------------------------------------------------------
        | Ambil user existing
        |--------------------------------------------------------------------------
        */

        $user = User::first();



        /*
        |--------------------------------------------------------------------------
        | Buat unit dummy
        |--------------------------------------------------------------------------
        */

        $ppa1 = Unit::firstOrCreate(
            [
                'kode_unit'=>'PPA1'
            ],
            [
                'nama_unit'=>'Bidang Pembinaan Pelaksanaan Anggaran I'
            ]
        );


        $ppa2 = Unit::firstOrCreate(
            [
                'kode_unit'=>'PPA2'
            ],
            [
                'nama_unit'=>'Bidang Pembinaan Pelaksanaan Anggaran II'
            ]
        );


        $umum = Unit::firstOrCreate(
            [
                'kode_unit'=>'UMUM'
            ],
            [
                'nama_unit'=>'Bagian Umum'
            ]
        );



        /*
        |--------------------------------------------------------------------------
        | 1. MTL ON TRACK
        |--------------------------------------------------------------------------
        */

        $mtl1 = TlMatrix::create([

            'nomor_mtl'=>'MTL-DEV-001',

            'perihal'=>'Monitoring Realisasi Anggaran Triwulan I',

            'uraian'=>'Pelaksanaan monitoring realisasi anggaran.',

            'sumber_nd'=>'ND-001/TEST',

            'tanggal_nd'=>'2026-10-01',

            'deadline_penyelesaian'=>'2026-10-31',

            'progress'=>50,

            'status'=>'progress',

            'source_input'=>'manual',

            'created_by'=>$user->id,

        ]);


        $mtl1->units()->attach($ppa1->id);



        TlProgressHistory::create([

            'tl_matrix_id'=>$mtl1->id,

            'user_id'=>$user->id,

            'progress'=>50,

            'status'=>'progress',

            'aktivitas'=>'Pengumpulan data',

            'catatan'=>'Sedang berjalan',

        ]);



        /*
        |--------------------------------------------------------------------------
        | 2. OVERDUE
        |--------------------------------------------------------------------------
        */


        $mtl2 = TlMatrix::create([

            'nomor_mtl'=>'MTL-DEV-002',

            'perihal'=>'Penyusunan Laporan Evaluasi',

            'uraian'=>'Penyusunan laporan evaluasi kegiatan.',

            'sumber_nd'=>'ND-002/TEST',

            'tanggal_nd'=>'2026-09-01',

            'deadline_penyelesaian'=>'2026-09-30',

            'progress'=>40,

            'status'=>'progress',

            'source_input'=>'manual',

            'created_by'=>$user->id,

        ]);


        $mtl2->units()->attach($ppa2->id);



        TlProgressHistory::create([

            'tl_matrix_id'=>$mtl2->id,

            'user_id'=>$user->id,

            'progress'=>40,

            'status'=>'progress',

            'aktivitas'=>'Penyusunan draft',

            'catatan'=>'Belum selesai',

        ]);



        /*
        |--------------------------------------------------------------------------
        | 3. SELESAI TEPAT WAKTU
        |--------------------------------------------------------------------------
        */


        $mtl3 = TlMatrix::create([

            'nomor_mtl'=>'MTL-DEV-003',

            'perihal'=>'Penyelesaian Administrasi Kegiatan',

            'uraian'=>'Finalisasi administrasi.',

            'sumber_nd'=>'ND-003/TEST',

            'tanggal_nd'=>'2026-09-01',

            'deadline_penyelesaian'=>'2026-10-10',

            'tanggal_selesai'=>'2026-10-08',

            'progress'=>100,

            'status'=>'closed',

            'source_input'=>'manual',

            'created_by'=>$user->id,

        ]);


        $mtl3->units()->attach($umum->id);



        /*
        |--------------------------------------------------------------------------
        | 4. SELESAI TERLAMBAT
        |--------------------------------------------------------------------------
        */


        $mtl4 = TlMatrix::create([

            'nomor_mtl'=>'MTL-DEV-004',

            'perihal'=>'Penyelesaian Laporan Tahunan',

            'uraian'=>'Penyelesaian laporan tahunan.',

            'sumber_nd'=>'ND-004/TEST',

            'tanggal_nd'=>'2026-09-01',

            'deadline_penyelesaian'=>'2026-10-05',

            'tanggal_selesai'=>'2026-10-15',

            'progress'=>100,

            'status'=>'closed',

            'source_input'=>'manual',

            'created_by'=>$user->id,

        ]);


        $mtl4->units()->attach($ppa1->id);



    }

}