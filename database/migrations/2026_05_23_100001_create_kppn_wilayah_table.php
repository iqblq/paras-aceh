<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kppn_wilayah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kppn_id')->constrained('kppns')->cascadeOnDelete();
            $table->char('kode_omspan', 4);  // KODE PEMDA OMSPAN, misal '0601'
            $table->char('kode_bps', 4);     // Kode BPS (CC_2 GADM), misal '1108' → untuk matching GeoJSON
            $table->string('nama');           // Nama bersih, misal 'Kab. Aceh Besar'
            $table->timestamps();

            $table->unique(['kppn_id', 'kode_omspan']);
            $table->index('kode_omspan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kppn_wilayah');
    }
};
