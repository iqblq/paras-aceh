<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_requests', function (Blueprint $table) {
            $table->id();

            // Data yang diisi calon user
            $table->string('nama');
            $table->string('nip', 18);
            $table->string('email_prefix');
            $table->string('hp', 15);
            $table->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnDelete();

            // Kantor yang dituju (salah satu diisi)
            $table->foreignId('kanwil_id')->nullable()->constrained('kanwils')->nullOnDelete();
            $table->foreignId('kppn_id')->nullable()->constrained('kppns')->nullOnDelete();

            // Token 4 karakter untuk mengambil password
            $table->string('token', 4);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Diisi Admin saat review
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('rejection_reason')->nullable();

            // Password plaintext disimpan sementara, dikosongkan setelah login pertama
            $table->string('generated_password')->nullable();

            // Unit kerja (Subbag/Seksi) khusus untuk Pelaksana
            $table->foreignId('unit_id')->nullable()->constrained('jabatans')->nullOnDelete();

            // FK ke user yang terbentuk setelah disetujui
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_requests');
    }
};
