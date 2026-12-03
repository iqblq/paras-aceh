<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        // ── KANWIL DJPb ──────────────────────────────────────────────────────

        // Level 1
        Jabatan::create([
            'nama'        => 'Kepala Kanwil DJPb',
            'singkatan'   => 'Kepala Kanwil',
            'unit_nama'   => 'Kanwil DJPb',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 1,
            'parent_id'   => null,
        ]);

        // Level 2 — Bagian/Bidang
        $bagUmum = Jabatan::create([
            'nama'        => 'Kepala Bagian Umum',
            'singkatan'   => 'Kabag Umum',
            'unit_nama'   => 'Bagian Umum',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 2,
            'parent_id'   => null,
        ]);

        $bidPPA1 = Jabatan::create([
            'nama'        => 'Kepala Bidang Pembinaan Pelaksanaan Anggaran I',
            'singkatan'   => 'Kabid PPA I',
            'unit_nama'   => 'Bidang Pembinaan Pelaksanaan Anggaran I',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 2,
            'parent_id'   => null,
        ]);

        $bidPPA2 = Jabatan::create([
            'nama'        => 'Kepala Bidang Pembinaan Pelaksanaan Anggaran II',
            'singkatan'   => 'Kabid PPA II',
            'unit_nama'   => 'Bidang Pembinaan Pelaksanaan Anggaran II',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 2,
            'parent_id'   => null,
        ]);

        $bidPAPK = Jabatan::create([
            'nama'        => 'Kepala Bidang Pembinaan Akuntansi dan Pelaporan Keuangan',
            'singkatan'   => 'Kabid PAPK',
            'unit_nama'   => 'Bidang Pembinaan Akuntansi dan Pelaporan Keuangan',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 2,
            'parent_id'   => null,
        ]);

        $bidSKKI = Jabatan::create([
            'nama'        => 'Kepala Bidang Supervisi KPPN dan Kepatuhan Internal',
            'singkatan'   => 'Kabid SKKI',
            'unit_nama'   => 'Bidang Supervisi KPPN dan Kepatuhan Internal',
            'tipe_kantor' => 'kanwil',
            'kategori'    => 'struktural',
            'level'       => 2,
            'parent_id'   => null,
        ]);

        // Level 3 — Subbagian (di bawah Bagian Umum)
        foreach ([
            ['Kepala Subbagian Kepegawaian',                'Kasubbag Kepegawaian', 'Subbagian Kepegawaian'],
            ['Kepala Subbagian Keuangan',                   'Kasubbag Keuangan',    'Subbagian Keuangan'],
            ['Kepala Subbagian Tata Usaha dan Rumah Tangga','Kasubbag TURT',        'Subbagian Tata Usaha dan Rumah Tangga'],
            ['Kepala Subbagian Penilaian Kinerja',          'Kasubbag PK',          'Subbagian Penilaian Kinerja'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kanwil',
                'kategori'    => 'struktural',
                'level'       => 3,
                'parent_id'   => $bagUmum->id,
            ]);
        }

        // Level 3 — Seksi di bawah Bidang PPA I
        foreach ([
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran I A', 'Kasi PPA I A', 'Seksi Pembinaan Pelaksanaan Anggaran I A'],
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran I B', 'Kasi PPA I B', 'Seksi Pembinaan Pelaksanaan Anggaran I B'],
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran I C', 'Kasi PPA I C', 'Seksi Pembinaan Pelaksanaan Anggaran I C'],
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran I D', 'Kasi PPA I D', 'Seksi Pembinaan Pelaksanaan Anggaran I D'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kanwil',
                'kategori'    => 'struktural',
                'level'       => 3,
                'parent_id'   => $bidPPA1->id,
            ]);
        }

        // Level 3 — Seksi di bawah Bidang PPA II
        foreach ([
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran II A', 'Kasi PPA II A', 'Seksi Pembinaan Pelaksanaan Anggaran II A'],
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran II B', 'Kasi PPA II B', 'Seksi Pembinaan Pelaksanaan Anggaran II B'],
            ['Kepala Seksi Pembinaan Pelaksanaan Anggaran II C', 'Kasi PPA II C', 'Seksi Pembinaan Pelaksanaan Anggaran II C'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kanwil',
                'kategori'    => 'struktural',
                'level'       => 3,
                'parent_id'   => $bidPPA2->id,
            ]);
        }

        // Level 3 — Seksi di bawah Bidang PAPK
        foreach ([
            ['Kepala Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat',              'Kasi PSAPP', 'Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat'],
            ['Kepala Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah',             'Kasi PSAPD', 'Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah'],
            ['Kepala Seksi Analisa, Statistik, dan Penyusunan Laporan Keuangan',      'Kasi ASPLK', 'Seksi Analisa, Statistik, dan Penyusunan Laporan Keuangan'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kanwil',
                'kategori'    => 'struktural',
                'level'       => 3,
                'parent_id'   => $bidPAPK->id,
            ]);
        }

        // Level 3 — Seksi di bawah Bidang SKKI
        foreach ([
            ['Kepala Seksi Supervisi Proses Bisnis',     'Kasi SPB', 'Seksi Supervisi Proses Bisnis'],
            ['Kepala Seksi Supervisi Teknis Aplikasi',   'Kasi STA', 'Seksi Supervisi Teknis Aplikasi'],
            ['Kepala Seksi Kepatuhan Internal',          'Kasi KI',  'Seksi Kepatuhan Internal'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kanwil',
                'kategori'    => 'struktural',
                'level'       => 3,
                'parent_id'   => $bidSKKI->id,
            ]);
        }

        // Level 4 — Pelaksana Kanwil DJPb
// Dibuat berdasarkan unit/seksi agar dropdown penugasan tidak ambigu

foreach ([

    [
        'Pelaksana Subbagian Kepegawaian',
        'Pelaksana Kepeg',
        'Subbagian Kepegawaian'
    ],

    [
        'Pelaksana Subbagian Keuangan',
        'Pelaksana Keu',
        'Subbagian Keuangan'
    ],

    [
        'Pelaksana Subbagian Tata Usaha dan Rumah Tangga',
        'Pelaksana TURT',
        'Subbagian Tata Usaha dan Rumah Tangga'
    ],

    [
        'Pelaksana Subbagian Penilaian Kinerja',
        'Pelaksana PK',
        'Subbagian Penilaian Kinerja'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I A',
        'Pelaksana PPA I A',
        'Seksi Pembinaan Pelaksanaan Anggaran I A'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I B',
        'Pelaksana PPA I B',
        'Seksi Pembinaan Pelaksanaan Anggaran I B'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I C',
        'Pelaksana PPA I C',
        'Seksi Pembinaan Pelaksanaan Anggaran I C'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I D',
        'Pelaksana PPA I D',
        'Seksi Pembinaan Pelaksanaan Anggaran I D'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II A',
        'Pelaksana PPA II A',
        'Seksi Pembinaan Pelaksanaan Anggaran II A'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II B',
        'Pelaksana PPA II B',
        'Seksi Pembinaan Pelaksanaan Anggaran II B'
    ],

    [
        'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II C',
        'Pelaksana PPA II C',
        'Seksi Pembinaan Pelaksanaan Anggaran II C'
    ],

    [
        'Pelaksana Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat',
        'Pelaksana PSAPP',
        'Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat'
    ],

    [
        'Pelaksana Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah',
        'Pelaksana PSAPD',
        'Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah'
    ],

    [
        'Pelaksana Seksi Analisa, Statistik, dan Penyusunan Laporan Keuangan',
        'Pelaksana ASPLK',
        'Seksi Analisa, Statistik, dan Penyusunan Laporan Keuangan'
    ],

    [
        'Pelaksana Seksi Supervisi Proses Bisnis',
        'Pelaksana SPB',
        'Seksi Supervisi Proses Bisnis'
    ],

    [
        'Pelaksana Seksi Supervisi Teknis Aplikasi',
        'Pelaksana STA',
        'Seksi Supervisi Teknis Aplikasi'
    ],

    [
        'Pelaksana Seksi Kepatuhan Internal',
        'Pelaksana KI',
        'Seksi Kepatuhan Internal'
    ],

] as [$nama, $singkatan, $unitNama]) {


    Jabatan::create([

        'nama' => $nama,

        'singkatan' => $singkatan,

        'unit_nama' => $unitNama,

        'tipe_kantor' => 'kanwil',

        'kategori' => 'struktural',

        'level' => 4,

        'parent_id' => null,

    ]);

}

        Jabatan::create([
            'nama' => 'Jabatan Fungsional Pranata Keuangan APBN', 'singkatan' => 'Bendahara', 'unit_nama' => null,
            'tipe_kantor' => 'kanwil', 'kategori' => 'fungsional', 'level' => 4, 'parent_id' => null,
        ]);
        Jabatan::create([
            'nama' => 'Jabatan Fungsional Analis Perbendaharaan Negara', 'singkatan' => 'APN', 'unit_nama' => null,
            'tipe_kantor' => 'kanwil', 'kategori' => 'fungsional', 'level' => 4, 'parent_id' => null,
        ]);

        // ── KPPN TIPE A1 ─────────────────────────────────────────────────────

        Jabatan::create([
            'nama' => 'Kepala KPPN', 'singkatan' => 'Kepala KPPN', 'unit_nama' => 'KPPN',
            'tipe_kantor' => 'kppn_a1', 'kategori' => 'struktural', 'level' => 1, 'parent_id' => null,
        ]);

        foreach ([
            ['Kepala Subbagian Umum',                                   'Kasubbag Umum', 'Subbagian Umum'],
            ['Kepala Seksi Pencairan Dana',                              'Kasi PD',       'Seksi Pencairan Dana'],
            ['Kepala Seksi Manajemen Satker dan Kepatuhan Internal',     'Kasi MSKI',     'Seksi Manajemen Satker dan Kepatuhan Internal'],
            ['Kepala Seksi Bank',                                        'Kasi Bank',     'Seksi Bank'],
            ['Kepala Seksi Verifikasi dan Akuntansi',                   'Kasi Vera',     'Seksi Verifikasi dan Akuntansi'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kppn_a1',
                'kategori'    => 'struktural',
                'level'       => 2,
                'parent_id'   => null,
            ]);
        }

        Jabatan::create([
            'nama' => 'Pelaksana', 'singkatan' => 'Pelaksana', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a1', 'kategori' => 'struktural', 'level' => 3, 'parent_id' => null,
        ]);
        Jabatan::create([
            'nama' => 'Jabatan Fungsional Pembina Teknis Perbendaharaan Negara', 'singkatan' => 'PTPN', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a1', 'kategori' => 'fungsional', 'level' => 3, 'parent_id' => null,
        ]);
        Jabatan::create([
            'nama' => 'Jabatan Fungsional Pranata Keuangan APBN', 'singkatan' => 'Bendahara', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a1', 'kategori' => 'fungsional', 'level' => 3, 'parent_id' => null,
        ]);

        // ── KPPN TIPE A2 ─────────────────────────────────────────────────────

        Jabatan::create([
            'nama' => 'Kepala KPPN', 'singkatan' => 'Kepala KPPN', 'unit_nama' => 'KPPN',
            'tipe_kantor' => 'kppn_a2', 'kategori' => 'struktural', 'level' => 1, 'parent_id' => null,
        ]);

        foreach ([
            ['Kepala Subbagian Umum',                                               'Kasubbag Umum', 'Subbagian Umum'],
            ['Kepala Seksi Pencairan Dana dan Manajemen Satker',                    'Kasi PDMS',     'Seksi Pencairan Dana dan Manajemen Satker'],
            ['Kepala Seksi Bank',                                                    'Kasi Bank',     'Seksi Bank'],
            ['Kepala Seksi Verifikasi, Akuntansi, dan Kepatuhan Internal',         'Kasi VeraKI',   'Seksi Verifikasi, Akuntansi, dan Kepatuhan Internal'],
        ] as [$nama, $singkatan, $unitNama]) {
            Jabatan::create([
                'nama'        => $nama,
                'singkatan'   => $singkatan,
                'unit_nama'   => $unitNama,
                'tipe_kantor' => 'kppn_a2',
                'kategori'    => 'struktural',
                'level'       => 2,
                'parent_id'   => null,
            ]);
        }

        Jabatan::create([
            'nama' => 'Pelaksana', 'singkatan' => 'Pelaksana', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a2', 'kategori' => 'struktural', 'level' => 3, 'parent_id' => null,
        ]);
        Jabatan::create([
            'nama' => 'Jabatan Fungsional Pembina Teknis Perbendaharaan Negara', 'singkatan' => 'PTPN', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a2', 'kategori' => 'fungsional', 'level' => 3, 'parent_id' => null,
        ]);
        Jabatan::create([
            'nama' => 'Jabatan Fungsional Pranata Keuangan APBN', 'singkatan' => 'Bendahara', 'unit_nama' => null,
            'tipe_kantor' => 'kppn_a2', 'kategori' => 'fungsional', 'level' => 3, 'parent_id' => null,
        ]);
    }
}
