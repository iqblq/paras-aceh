<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            ['key' => 'latar_cuaca_mode',  'value' => 'cerah'],
            ['key' => 'latar_jam_mode',     'value' => 'auto'],
            ['key' => 'latar_tampil_jam',   'value' => '1'],
        ];

        foreach ($rows as $row) {
            if (! DB::table('pengaturan_app')->where('key', $row['key'])->exists()) {
                DB::table('pengaturan_app')->insert(array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function down(): void
    {
        DB::table('pengaturan_app')
            ->whereIn('key', ['latar_cuaca_mode', 'latar_jam_mode', 'latar_tampil_jam'])
            ->delete();
    }
};
