<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TlMatrix;
use App\Models\TlAssignment;
use App\Models\Jabatan;
use App\Models\Unit;
use App\Models\User;

class MtlStandardSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil User Admin/Pelaksana sebagai creator
        $user = User::first() ?? User::factory()->create();

        // 1. DATA MTL UNTUK BIDANG SKKI (unit_id = 7)
        $mtlSkki = TlMatrix::create([
            'nomor_mtl'             => 'ND-101/WPB.01/SKKI/2026',
            'perihal'               => 'Monitoring & Evaluasi Pelaksanaan TI pada KPPN',
            'sumber_nd'             => 'Kanwil DJPb Provinsi Aceh',
            'tanggal_nd'            => '2026-10-01',
            'deadline_penyelesaian' => '2026-10-31',
            'progress'              => 0,
            'status'                => 'opened',
            'source_input'          => 'manual',
            'created_by'            => $user->id,
        ]);

        // Hubungkan ke Unit SKKI (ID 7) via Pivot & Assignment Jabatan Kasi STA (ID 22)
        $mtlSkki->units()->attach(7);
        TlAssignment::create([
            'tl_matrix_id' => $mtlSkki->id,
            'jabatan_id'   => 22, // Kasi STA
            'role'         => 'penanggung_jawab',
        ]);

        // 2. DATA MTL UNTUK BIDANG PAPK (unit_id = 6)
        $mtlPapk = TlMatrix::create([
            'nomor_mtl'             => 'ND-202/WPB.01/PAPK/2026',
            'perihal'               => 'Penyusunan Laporan Keuangan Pemerintah Daerah',
            'sumber_nd'             => 'Bidang PAPK',
            'tanggal_nd'            => '2026-10-05',
            'deadline_penyelesaian' => '2026-11-15',
            'progress'              => 25,
            'status'                => 'opened',
            'source_input'          => 'manual',
            'created_by'            => $user->id,
        ]);

        // Hubungkan ke Unit PAPK (ID 6) via Pivot & Assignment Jabatan Kasi ASPL (ID 76)
        $mtlPapk->units()->attach(6);
        TlAssignment::create([
            'tl_matrix_id' => $mtlPapk->id,
            'jabatan_id'   => 76, // Kasi ASPL
            'role'         => 'penanggung_jawab',
        ]);

        // 3. DATA MTL UNTUK BIDANG PPA II (unit_id = 2)
        $mtlPpa2 = TlMatrix::create([
            'nomor_mtl'             => 'ND-303/WPB.01/PPA2/2026',
            'perihal'               => 'Kajian Kinerja Eksekusi Anggaran KKL',
            'sumber_nd'             => 'Bidang PPA II',
            'tanggal_nd'            => '2026-10-10',
            'deadline_penyelesaian' => '2026-11-30',
            'progress'              => 50,
            'status'                => 'opened',
            'source_input'          => 'manual',
            'created_by'            => $user->id,
        ]);

        // Hubungkan ke Unit PPA II (ID 2) via Pivot & Assignment Jabatan Kabid PPA II (ID 4)
        $mtlPpa2->units()->attach(2);
        TlAssignment::create([
            'tl_matrix_id' => $mtlPpa2->id,
            'jabatan_id'   => 4, // Kabid PPA II
            'role'         => 'penanggung_jawab',
        ]);
    }
}