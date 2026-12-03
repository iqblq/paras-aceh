<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom Foreign Key unit_id ke tabel jabatans
        Schema::table('jabatans', function (Blueprint $table) {
            $table->foreignId('unit_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('units')
                  ->nullOnDelete();
        });

        // 2. Data Migration: Petakan unit_nama lama ke unit_id baru secara otomatis
        $units = DB::table('units')->get();

        foreach ($units as $unit) {
            $keywords = [];
            $kode = strtoupper($unit->kode_unit ?? '');
            $nama = strtoupper($unit->nama_unit ?? '');

            // Pemetaan kata kunci spesifik per Bidang/Unit Kanwil Aceh
            if ($kode === 'SKKI' || str_contains($nama, 'SUPERVISI') || str_contains($nama, 'KEPATUHAN')) {
                $keywords = ['SUPERVISI PROSES BISNIS', 'SUPERVISI TEKNIS APLIKASI', 'KEPATUHAN INTERNAL', 'SUPERVISI', 'STA', 'SPB', 'KI', 'SKKI'];
            } elseif ($kode === 'PPA1' || str_contains($nama, 'PPA I') || str_contains($nama, 'PPA 1')) {
                $keywords = ['PPA I', 'PPA 1', 'PPA-I', 'PPA1'];
            } elseif ($kode === 'PPA2' || str_contains($nama, 'PPA II') || str_contains($nama, 'PPA 2')) {
                $keywords = ['PPA II', 'PPA 2', 'PPA-II', 'PPA2'];
            } elseif ($kode === 'AKLAP' || str_contains($nama, 'AKUNTANSI') || str_contains($nama, 'PELAPORAN')) {
                $keywords = ['AKUNTANSI', 'PELAPORAN', 'ASPL', 'ASPLK', 'AKLAP', 'PAPK'];
            } elseif ($kode === 'UMUM' || str_contains($nama, 'UMUM')) {
                $keywords = ['BAGIAN UMUM', 'SUBBAGIAN', 'UMUM', 'TU'];
            } else {
                if (!empty($kode)) $keywords[] = $kode;
                if (!empty($nama)) $keywords[] = $nama;
            }

            // Eksekusi Update unit_id pada tabel jabatans
            foreach ($keywords as $kw) {
                DB::table('jabatans')
                    ->where(function ($q) use ($kw) {
                        $q->where('unit_nama', 'ilike', '%' . $kw . '%')
                          ->orWhere('nama', 'ilike', '%' . $kw . '%')
                          ->orWhere('singkatan', 'ilike', '%' . $kw . '%');
                    })
                    ->update(['unit_id' => $unit->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jabatans', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }
};