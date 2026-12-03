<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daftar semua menu item sistem
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('nama');
            $table->string('icon', 30)->default('circle');
            $table->string('route_name')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->unsignedSmallInteger('urutan')->default(0);
            // null = semua bisa, 'any_admin' = hanya admin, 'superadmin' = hanya superadmin
            $table->string('required_role', 30)->nullable();
            // true = tampil untuk semua jabatan (kecuali di-revoke), false = tersembunyi kecuali di-grant
            $table->boolean('is_public')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });

        // Jabatan mana yang bisa akses menu tertentu (jika is_public=false)
        Schema::create('menu_jabatan_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->cascadeOnDelete();
            $table->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['menu_item_id', 'jabatan_id']);
        });

        // Override akses per user (mengalahkan setting jabatan)
        Schema::create('menu_user_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('can_access');  // true = paksa tampil, false = paksa sembunyi
            $table->timestamps();

            $table->unique(['menu_item_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_user_access');
        Schema::dropIfExists('menu_jabatan_access');
        Schema::dropIfExists('menu_items');
    }
};
