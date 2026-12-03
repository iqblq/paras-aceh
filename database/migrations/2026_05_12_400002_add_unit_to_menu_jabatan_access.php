<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_jabatan_access', function (Blueprint $table) {
            // Drop FK dulu agar unique bisa dihapus
            $table->dropForeign(['menu_item_id']);
            $table->dropForeign(['jabatan_id']);

            $table->dropUnique(['menu_item_id', 'jabatan_id']);

            // Tambah kolom unit_id: 0 = bukan Pelaksana, >0 = id unit Subbag/Seksi
            $table->unsignedBigInteger('unit_id')->default(0)->after('jabatan_id');

            // Unique baru: kombinasi menu + jabatan + unit
            $table->unique(['menu_item_id', 'jabatan_id', 'unit_id']);

            // Re-add FK
            $table->foreign('menu_item_id')->references('id')->on('menu_items')->cascadeOnDelete();
            $table->foreign('jabatan_id')->references('id')->on('jabatans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('menu_jabatan_access', function (Blueprint $table) {
            $table->dropForeign(['menu_item_id']);
            $table->dropForeign(['jabatan_id']);
            $table->dropUnique(['menu_item_id', 'jabatan_id', 'unit_id']);
            $table->dropColumn('unit_id');
            $table->unique(['menu_item_id', 'jabatan_id']);
            $table->foreign('menu_item_id')->references('id')->on('menu_items')->cascadeOnDelete();
            $table->foreign('jabatan_id')->references('id')->on('jabatans')->cascadeOnDelete();
        });
    }
};
