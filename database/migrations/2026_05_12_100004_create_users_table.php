<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['asn', 'sekretaris']);

            // ASN only
            $table->string('nip', 18)->nullable()->unique();
            $table->string('email_prefix')->nullable()->unique();

            // Sekretaris only
            $table->string('nik', 16)->nullable();
            $table->string('username')->nullable()->unique();

            // Shared
            $table->string('nama');
            $table->string('hp', 15);

            // Kantor (salah satu pasti diisi)
            $table->foreignId('kanwil_id')->nullable()->constrained('kanwils')->nullOnDelete();
            $table->foreignId('kppn_id')->nullable()->constrained('kppns')->nullOnDelete();

            // Jabatan utama (null untuk Sekretaris)
            $table->foreignId('jabatan_id')->nullable()->constrained('jabatans')->nullOnDelete();

            // Unit kerja (Subbag/Seksi) khusus untuk Pelaksana
            $table->foreignId('unit_id')->nullable()->constrained('jabatans')->nullOnDelete();

            // Avatar (dipilih saat login pertama)
            $table->foreignId('avatar_id')->nullable()->constrained('avatars')->nullOnDelete();

            $table->string('password');
            $table->boolean('is_first_login')->default(true);
            $table->enum('status', ['active', 'inactive'])->default('active');

            // Siapa yang mendaftarkan (null jika self-register lalu disetujui)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
