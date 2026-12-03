<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('major')->default(1);
            $table->unsignedTinyInteger('minor')->default(0);
            $table->unsignedTinyInteger('patch')->default(0);
            $table->string('jenis', 20)->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        DB::table('app_versions')->insert([
            'major'      => 1,
            'minor'      => 0,
            'patch'      => 0,
            'jenis'      => 'deployment',
            'keterangan' => 'Versi Deployment',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_versions');
    }
};
