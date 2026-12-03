<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_jabatan_tambahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // Jabatan struktural yang menjadi indukan (untuk fungsional), atau seksi tujuan (untuk Pelaksana)
            $table->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'jabatan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_jabatan_tambahan');
    }
};
