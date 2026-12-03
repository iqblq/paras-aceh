<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Apakah menu ini mendukung level akses (Operator/Verifikator/Monitor)
        Schema::table('menu_items', function (Blueprint $table) {
            $table->boolean('has_access_level')->default(false)->after('is_active');
        });

        // Level akses per jabatan: null = hanya on/off, atau salah satu level
        Schema::table('menu_jabatan_access', function (Blueprint $table) {
            $table->enum('access_level', ['operator', 'verifikator', 'monitor'])
                ->nullable()->after('jabatan_id');
        });

        // Level akses override per user
        Schema::table('menu_user_access', function (Blueprint $table) {
            $table->enum('access_level', ['operator', 'verifikator', 'monitor'])
                ->nullable()->after('can_access');
        });
    }

    public function down(): void
    {
        Schema::table('menu_user_access',   fn ($t) => $t->dropColumn('access_level'));
        Schema::table('menu_jabatan_access', fn ($t) => $t->dropColumn('access_level'));
        Schema::table('menu_items',          fn ($t) => $t->dropColumn('has_access_level'));
    }
};
