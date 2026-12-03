<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tl_matrices', function (Blueprint $table) {
            // Menyimpan daftar target output dalam format array/JSON (misal: ["Laporan Evaluasi", "Dokumen Berita Acara"])
            $table->json('target_outputs')->nullable()->after('output_target');
        });
    }

    public function down(): void
    {
        Schema::table('tl_matrices', function (Blueprint $table) {
            $table->dropColumn('target_outputs');
        });
    }
};