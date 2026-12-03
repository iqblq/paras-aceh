<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('tl_matrix_units', function (Blueprint $table) {


            $table->id();


            /*
            |--------------------------------------------------------------------------
            | Relasi ke MTL
            |--------------------------------------------------------------------------
            */

            $table->foreignId('tl_matrix_id')
                ->constrained('tl_matrices')
                ->cascadeOnDelete();



            /*
            |--------------------------------------------------------------------------
            | Relasi ke Unit
            |--------------------------------------------------------------------------
            */

            $table->foreignId('unit_id')
                ->constrained('units')
                ->cascadeOnDelete();



            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('tl_matrix_units');

    }

};