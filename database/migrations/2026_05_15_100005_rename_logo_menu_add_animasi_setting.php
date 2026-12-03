<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Rename menu item logo-peta → logo
        DB::table('menu_items')
            ->where('key', 'admin.pengaturan.logo-peta')
            ->update([
                'key'        => 'admin.pengaturan.logo',
                'nama'       => 'Logo',
                'route_name' => 'admin.pengaturan.logo',
                'updated_at' => now(),
            ]);

        // Tambah setting animasi aktif
        if (! DB::table('pengaturan_app')->where('key', 'animasi_logo')->exists()) {
            DB::table('pengaturan_app')->insert([
                'key'        => 'animasi_logo',
                'value'      => 'radar',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')
            ->where('key', 'admin.pengaturan.logo')
            ->update([
                'key'        => 'admin.pengaturan.logo-peta',
                'nama'       => 'Logo Peta',
                'route_name' => 'admin.pengaturan.logo-peta',
                'updated_at' => now(),
            ]);

        DB::table('pengaturan_app')->where('key', 'animasi_logo')->delete();
    }
};
