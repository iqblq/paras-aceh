<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('singkatan', 60)->nullable();
            // Nama unit tanpa prefix "Kepala" (untuk display info jabatan)
            $table->string('unit_nama')->nullable();
            $table->enum('tipe_kantor', ['kanwil', 'kppn_a1', 'kppn_a2']);
            $table->enum('kategori', ['struktural', 'fungsional']);
            // 1 = Kepala Kantor, 2 = Kepala Bagian/Bidang, 3 = Kepala Subbag/Seksi, 4 = Pelaksana/Fungsional
            $table->unsignedTinyInteger('level');
            // Parent = Kepala Bagian/Bidang yang menaungi Subbag/Seksi ini
            $table->foreignId('parent_id')->nullable()->constrained('jabatans')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatans');
    }
};
