<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('logo_peta')->where('gambar', 'aceh-map.png')->update(['nama' => 'Aceh']);
        DB::table('logo_peta')->where('gambar', 'indonesia-map.png')->update(['nama' => 'Indonesia (Nasional)']);
    }

    public function down(): void
    {
        DB::table('logo_peta')->where('gambar', 'aceh-map.png')->update(['nama' => 'Provinsi Aceh']);
    }
};
