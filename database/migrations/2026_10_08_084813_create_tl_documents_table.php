<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tl_documents', function (Blueprint $table) {
            $table->id();

            // Relasi Utama MTL
            $table->foreignId('tl_matrix_id')
                ->constrained('tl_matrices')
                ->cascadeOnDelete();

            // Relasi Progress History (Opsional)
            $table->foreignId('tl_progress_history_id')
                ->nullable()
                ->constrained('tl_progress_histories')
                ->nullOnDelete();

            // Jenis Dokumen & Keterangan
            $table->string('jenis')->default('output'); // nota_dinas, bukti_output, lampiran_nd
            $table->text('keterangan')->nullable();

            // Informasi File Physical
            $table->string('nama_file');
            $table->string('storage_path');
            $table->string('file_extension')->nullable();
            $table->integer('file_size')->nullable();

            // User Upload Tracker
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Composite Index untuk Performa Filter Dokumen Per MTL
            $table->index(['tl_matrix_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tl_documents');
    }
};