<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use App\Models\SkloJabatan;

class UpdateSkloKep68Seeder extends Seeder
{
    public function run(): void
    {
        // Daftar 42 Kombinasi Jabatan Unik berdasarkan KEP-68/WPB.01/2026
        $listJabatan = [
            // Pimpinan & Admin
            ['nama' => 'Kepala Kanwil DJPb Provinsi Aceh', 'singkatan' => 'Kakanwil', 'unit_nama' => 'Kanwil DJPb Provinsi Aceh', 'kategori' => 'struktural', 'level' => 1],
            ['nama' => 'Kepala Bagian Umum', 'singkatan' => 'Kabag Umum', 'unit_nama' => 'Bagian Umum', 'kategori' => 'struktural', 'level' => 2],

            // Bagian Umum
            ['nama' => 'Kepala Subbagian Penilaian Kinerja', 'singkatan' => 'Kasubbag Kinerja', 'unit_nama' => 'Subbagian Penilaian Kinerja', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Subbagian Penilaian Kinerja', 'singkatan' => 'Pelaksana Kinerja', 'unit_nama' => 'Subbagian Penilaian Kinerja', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Subbagian Kepegawaian', 'singkatan' => 'Kasubbag Kepegawaian', 'unit_nama' => 'Subbagian Kepegawaian', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Subbagian Kepegawaian', 'singkatan' => 'Pelaksana Kepegawaian', 'unit_nama' => 'Subbagian Kepegawaian', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Subbagian Keuangan', 'singkatan' => 'Kasubbag Keuangan', 'unit_nama' => 'Subbagian Keuangan', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Subbagian Keuangan', 'singkatan' => 'Pelaksana Keuangan', 'unit_nama' => 'Subbagian Keuangan', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Subbagian Tata Usaha dan Rumah Tangga', 'singkatan' => 'Kasubbag TURT', 'unit_nama' => 'Subbagian Tata Usaha dan Rumah Tangga', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Subbagian Tata Usaha dan Rumah Tangga', 'singkatan' => 'Pelaksana TURT', 'unit_nama' => 'Subbagian Tata Usaha dan Rumah Tangga', 'kategori' => 'struktural', 'level' => 4],

            // Bidang PPA I
            ['nama' => 'Kepala Bidang Pembinaan Pelaksanaan I', 'singkatan' => 'Kabid PPA I', 'unit_nama' => 'Bidang Pembinaan Pelaksanaan I', 'kategori' => 'struktural', 'level' => 2],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran I-A', 'singkatan' => 'Kasi PPA I-A', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-A', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I-A', 'singkatan' => 'Pelaksana PPA I-A', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-A', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran I-B', 'singkatan' => 'Kasi PPA I-B', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-B', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I-B', 'singkatan' => 'Pelaksana PPA I-B', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-B', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran I-C', 'singkatan' => 'Kasi PPA I-C', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-C', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I-C', 'singkatan' => 'Pelaksana PPA I-C', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-C', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran I-D', 'singkatan' => 'Kasi PPA I-D', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-D', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran I-D', 'singkatan' => 'Pelaksana PPA I-D', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran I-D', 'kategori' => 'struktural', 'level' => 4],

            // Bidang PPA II
            ['nama' => 'Kepala Bidang Pembinaan Pelaksanaan Anggaran II', 'singkatan' => 'Kabid PPA II', 'unit_nama' => 'Bidang Pembinaan Pelaksanaan Anggaran II', 'kategori' => 'struktural', 'level' => 2],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran II-A', 'singkatan' => 'Kasi PPA II-A', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-A', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II-A', 'singkatan' => 'Pelaksana PPA II-A', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-A', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran II-B', 'singkatan' => 'Kasi PPA II-B', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-B', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II-B', 'singkatan' => 'Pelaksana PPA II-B', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-B', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Pelaksanaan Anggaran II-C', 'singkatan' => 'Kasi PPA II-C', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-C', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Pelaksanaan Anggaran II-C', 'singkatan' => 'Pelaksana PPA II-C', 'unit_nama' => 'Seksi Pembinaan Pelaksanaan Anggaran II-C', 'kategori' => 'struktural', 'level' => 4],

            // Bidang PAPK
            ['nama' => 'Kepala Bidang Pembinaan Akuntansi dan Pelaporan Keuangan', 'singkatan' => 'Kabid PAPK', 'unit_nama' => 'Bidang Pembinaan Akuntansi dan Pelaporan Keuangan', 'kategori' => 'struktural', 'level' => 2],
            ['nama' => 'Kepala Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat', 'singkatan' => 'Kasi PSAPP', 'unit_nama' => 'Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat', 'singkatan' => 'Pelaksana PSAPP', 'unit_nama' => 'Seksi Pembinaan Sistem Akuntansi Pemerintah Pusat', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah', 'singkatan' => 'Kasi PSAPD', 'unit_nama' => 'Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah', 'singkatan' => 'Pelaksana PSAPD', 'unit_nama' => 'Seksi Pembinaan Sistem Akuntansi Pemerintah Daerah', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Analisa, Statistik, dan Penyusunan Laporan', 'singkatan' => 'Kasi ASPL', 'unit_nama' => 'Seksi Analisa, Statistik, dan Penyusunan Laporan', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Analisa, Statistik, dan Penyusunan Laporan', 'singkatan' => 'Pelaksana ASPL', 'unit_nama' => 'Seksi Analisa, Statistik, dan Penyusunan Laporan', 'kategori' => 'struktural', 'level' => 4],

            // Bidang SKKI
            ['nama' => 'Kepala Bidang Supervisi KPPN dan Kepatuhan Internal', 'singkatan' => 'Kabid SKKI', 'unit_nama' => 'Bidang Supervisi KPPN dan Kepatuhan Internal', 'kategori' => 'struktural', 'level' => 2],
            ['nama' => 'Kepala Seksi Kepatuhan Internal', 'singkatan' => 'Kasi KI', 'unit_nama' => 'Seksi Kepatuhan Internal', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Kepatuhan Internal', 'singkatan' => 'Pelaksana KI', 'unit_nama' => 'Seksi Kepatuhan Internal', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Supervisi Proses Bisnis', 'singkatan' => 'Kasi Suprobi', 'unit_nama' => 'Seksi Supervisi Proses Bisnis', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Supervisi Proses Bisnis', 'singkatan' => 'Pelaksana Suprobi', 'unit_nama' => 'Seksi Supervisi Proses Bisnis', 'kategori' => 'struktural', 'level' => 4],
            ['nama' => 'Kepala Seksi Supervisi Teknis Aplikasi', 'singkatan' => 'Kasi STA', 'unit_nama' => 'Seksi Supervisi Teknis Aplikasi', 'kategori' => 'struktural', 'level' => 3],
            ['nama' => 'Pelaksana Seksi Supervisi Teknis Aplikasi', 'singkatan' => 'Pelaksana STA', 'unit_nama' => 'Seksi Supervisi Teknis Aplikasi', 'kategori' => 'struktural', 'level' => 4],

            // Jabatan Fungsional
            ['nama' => 'Analis Perbendaharaan Negara Ahli Pertama', 'singkatan' => 'APN Ahli Pertama', 'unit_nama' => 'Jabatan Fungsional', 'kategori' => 'fungsional', 'level' => 4],
            ['nama' => 'Pranata Keuangan APBN', 'singkatan' => 'Pranata Keuangan APBN', 'unit_nama' => 'Jabatan Fungsional', 'kategori' => 'fungsional', 'level' => 4],
        ];

        foreach ($listJabatan as $item) {
            // Gunakan firstOrCreate agar tidak menduplikat data yang sudah ada
            $jabatan = Jabatan::firstOrCreate(
                ['nama' => $item['nama']],
                [
                    'singkatan'   => $item['singkatan'],
                    'unit_nama'   => $item['unit_nama'],
                    'tipe_kantor' => 'kanwil',
                    'kategori'    => $item['kategori'],
                    'level'       => $item['level'],
                ]
            );

            // Daftarkan ke tabel sklo_jabatans agar otomatis muncul di pilihan Penanggung Jawab MTL
            SkloJabatan::firstOrCreate(
                ['jabatan_id' => $jabatan->id],
                ['aktif' => true]
            );
        }
    }
}