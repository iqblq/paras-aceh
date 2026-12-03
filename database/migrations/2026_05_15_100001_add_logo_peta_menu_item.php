<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $parentId = DB::table('menu_items')->where('key', 'admin.pengaturan')->value('id');

        if (! DB::table('menu_items')->where('key', 'admin.pengaturan.logo-peta')->exists()) {
            DB::table('menu_items')->insert([
                'key'           => 'admin.pengaturan.logo-peta',
                'nama'          => 'Logo Peta',
                'icon'          => 'circle',
                'route_name'    => 'admin.pengaturan.logo-peta',
                'parent_id'     => $parentId,
                'urutan'        => 94,
                'required_role' => 'superadmin',
                'is_public'     => false,
                'is_active'     => true,
                'status'        => 'published',
                'deskripsi'     => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('menu_items')->where('key', 'admin.pengaturan.logo-peta')->delete();
    }
};
