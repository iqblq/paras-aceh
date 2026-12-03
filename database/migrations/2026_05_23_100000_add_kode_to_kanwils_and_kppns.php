<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kanwils', function (Blueprint $table) {
            $table->string('kode', 3)->nullable()->after('id'); // W01, W02, dst
        });

        Schema::table('kppns', function (Blueprint $table) {
            $table->string('kode_omspan', 3)->nullable()->after('id'); // 001, 089, 074, dst
        });
    }

    public function down(): void
    {
        Schema::table('kanwils', function (Blueprint $table) {
            $table->dropColumn('kode');
        });

        Schema::table('kppns', function (Blueprint $table) {
            $table->dropColumn('kode_omspan');
        });
    }
};
