<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $parentId = DB::table('menu_items')->where('key', 'admin.pengaturan')->value('id');

        if (! DB::table('menu_items')->where('key', 'admin.pengaturan.latar-login')->exists()) {
            DB::table('menu_items')->insert([
                'key'           => 'admin.pengaturan.latar-login',
                'nama'          => 'Latar Halaman Login',
                'icon'          => 'circle',
                'route_name'    => 'admin.pengaturan.latar-login',
                'parent_id'     => $parentId,
                'urutan'        => 95,
                'required_role' => 'superadmin',
                'is_public'     => false,
                'is_active'     => true,
                'status'        => 'published',
                'deskripsi'     => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        if (! DB::table('pengaturan_app')->where('key', 'latar_login')->exists()) {
            DB::table('pengaturan_app')->insert([
                'key'        => 'latar_login',
                'value'      => 'jaringan-partikel',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')->where('key', 'admin.pengaturan.latar-login')->delete();
        DB::table('pengaturan_app')->where('key', 'latar_login')->delete();
    }
};
