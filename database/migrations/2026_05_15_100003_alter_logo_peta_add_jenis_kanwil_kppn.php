<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logo_peta', function (Blueprint $table) {
            $table->enum('jenis', ['nasional', 'provinsi', 'kppn'])->default('provinsi')->after('nama');
            $table->foreignId('kanwil_id')->nullable()->after('jenis')->constrained('kanwils')->nullOnDelete();
            $table->foreignId('kppn_id')->nullable()->after('kanwil_id')->constrained('kppns')->nullOnDelete();
        });

        // Update jenis untuk data yang sudah ada
        DB::table('logo_peta')->where('nama', 'Indonesia (Nasional)')->update(['jenis' => 'nasional']);
        DB::table('logo_peta')->where('nama', 'Aceh')->update(['jenis' => 'provinsi']);

        // Link peta Aceh ke kanwil yang sesuai
        $kanwilAceh = DB::table('kanwils')->where('provinsi', 'Aceh')->first();
        if ($kanwilAceh) {
            DB::table('logo_peta')->where('nama', 'Aceh')->update(['kanwil_id' => $kanwilAceh->id]);
        }
    }

    public function down(): void
    {
        Schema::table('logo_peta', function (Blueprint $table) {
            $table->dropForeign(['kanwil_id']);
            $table->dropForeign(['kppn_id']);
            $table->dropColumn(['jenis', 'kanwil_id', 'kppn_id']);
        });
    }
};
