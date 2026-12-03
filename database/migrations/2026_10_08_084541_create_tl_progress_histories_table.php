<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('tl_progress_histories', function (Blueprint $table) {


            $table->id();


            /*
            |--------------------------------------------------------------------------
            | Relasi MTL
            |--------------------------------------------------------------------------
            */

            $table->foreignId('tl_matrix_id')
                ->constrained('tl_matrices')
                ->cascadeOnDelete();



            /*
            |--------------------------------------------------------------------------
            | User yang melakukan update
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();



            /*
            |--------------------------------------------------------------------------
            | Progress
            |--------------------------------------------------------------------------
            */

            $table->integer('progress')
                ->default(0);



            /*
            |--------------------------------------------------------------------------
            | Status progress
            |--------------------------------------------------------------------------
            */

            $table->string('status')
                ->default('progress');


            /*
            
            progress
            completed
            revision

            */



            /*
            |--------------------------------------------------------------------------
            | Detail aktivitas
            |--------------------------------------------------------------------------
            */

            $table->text('aktivitas')
                ->nullable();


            $table->text('catatan')
                ->nullable();



            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('tl_progress_histories');

    }

};