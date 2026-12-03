<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('pengaturan_app')->where('key', 'latar_login_mode')->exists()) {
            DB::table('pengaturan_app')->insert([
                'key'        => 'latar_login_mode',
                'value'      => 'dark',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pengaturan_app')->where('key', 'latar_login_mode')->delete();
    }
};
