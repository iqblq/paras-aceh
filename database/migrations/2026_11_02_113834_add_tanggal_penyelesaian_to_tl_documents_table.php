<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('tl_documents', function (Blueprint $table) {
        $table->date('tanggal_penyelesaian')->nullable()->after('keterangan');
    });
}

public function down(): void
{
    Schema::table('tl_documents', function (Blueprint $table) {
        $table->dropColumn('tanggal_penyelesaian');
    });
}
};
