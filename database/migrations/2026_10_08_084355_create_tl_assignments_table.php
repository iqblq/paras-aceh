<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tl_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tl_matrix_id')
                ->constrained('tl_matrices')
                ->cascadeOnDelete();

            $table->foreignId('jabatan_id')
                ->nullable()
                ->constrained('jabatans')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('role')->default('terkait'); // penanggung_jawab, terkait, reviewer

            $table->timestamps();

            // Cegah duplikasi penugasan untuk MTL dan Jabatan yang sama
            $table->unique(['tl_matrix_id', 'jabatan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tl_assignments');
    }
};