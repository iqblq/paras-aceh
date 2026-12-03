<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logo_peta', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('gambar');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // Seed 2 data awal
        DB::table('logo_peta')->insert([
            [
                'nama'       => 'Provinsi Aceh',
                'gambar'     => 'aceh-map.png',
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama'       => 'Indonesia (Nasional)',
                'gambar'     => 'indonesia-map.png',
                'is_default' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('logo_peta');
    }
};
