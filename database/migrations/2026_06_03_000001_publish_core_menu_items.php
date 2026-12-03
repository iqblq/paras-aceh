<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $coreKeys = [
        'dashboard',
        'profil',
        'admin.users',
        'admin.users.index',
        'admin.users.tambah',
        'admin.users.pending',
        'admin.avatar',
        'admin.log',
        'admin.pengaturan',
        'admin.pengaturan.kanwil',
        'admin.menu',
        'admin.pengaturan.slide',
        'admin.pengaturan.logo',
        'admin.pengaturan.latar-login',
    ];

    public function up(): void
    {
        DB::table('menu_items')
            ->whereIn('key', $this->coreKeys)
            ->update(['status' => 'published']);
    }

    public function down(): void
    {
        DB::table('menu_items')
            ->whereIn('key', $this->coreKeys)
            ->update(['status' => 'progress']);
    }
};
