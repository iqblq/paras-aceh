<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('mtl_permissions', function (Blueprint $table) {

            $table->boolean('can_manage')
                ->default(false)
                ->after('can_create');

        });
    }



    public function down(): void
    {
        Schema::table('mtl_permissions', function (Blueprint $table) {

            $table->dropColumn('can_manage');

        });
    }

};