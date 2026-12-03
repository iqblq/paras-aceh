<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tl_matrices', function (Blueprint $table) {
            $table->id();

            // Identitas MTL
            $table->string('nomor_mtl')->unique();
            $table->text('perihal');
            $table->text('uraian')->nullable();

            // Informasi Tindak Lanjut & Target Output (Support String & JSONB PostgreSQL)
            $table->text('tindak_lanjut')->nullable();
            $table->string('output_target')->nullable();
            $table->jsonb('target_outputs')->nullable(); // Kolom JSONB untuk target output dinamis

            // Sumber & Tanggal Nota Dinas
            $table->string('sumber_nd')->nullable();
            $table->date('tanggal_nd')->nullable()->index(); // Indexing tanggal ND

            // Deadline Monitoring (Main Filter Index)
            $table->date('deadline_penyelesaian')->nullable()->index(); // Indexing deadline penyelesaian

            // Progress & Status Workflow
            $table->integer('progress')->default(0);
            $table->string('status')->default('opened')->index(); // Indexing status (opened/closed)
            $table->string('status_waktu')->default('on_track');
            $table->date('tanggal_selesai')->nullable();

            // Sumber Input Data
            $table->string('source_input')->default('manual');

            // User Tracking
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            // Support SoftDeletes & Timestamps
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tl_matrices');
    }
};