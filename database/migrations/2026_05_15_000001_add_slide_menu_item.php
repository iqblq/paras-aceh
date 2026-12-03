<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $parentId = DB::table('menu_items')->where('key', 'admin.pengaturan')->value('id');

        if (! DB::table('menu_items')->where('key', 'admin.pengaturan.slide')->exists()) {
            DB::table('menu_items')->insert([
                'key'           => 'admin.pengaturan.slide',
                'nama'          => 'Slide Halaman Login',
                'icon'          => 'circle',
                'route_name'    => 'admin.pengaturan.slide',
                'parent_id'     => $parentId,
                'urutan'        => 93,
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
        DB::table('menu_items')->where('key', 'admin.pengaturan.slide')->delete();
    }
};
