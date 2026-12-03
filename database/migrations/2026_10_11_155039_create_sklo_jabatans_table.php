<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::create('sklo_jabatans', function (Blueprint $table) {


            $table->id();


            /*
            |--------------------------------------------------------------------------
            | Jabatan SKLO
            |--------------------------------------------------------------------------
            */

            $table->foreignId('jabatan_id')
                ->constrained('jabatans')
                ->cascadeOnDelete();



            /*
            |--------------------------------------------------------------------------
            | Status aktif
            |--------------------------------------------------------------------------
            */

            $table->boolean('aktif')
                ->default(true);



            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('sklo_jabatans');

    }

};