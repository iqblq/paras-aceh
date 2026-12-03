<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('tl_import_logs', function (Blueprint $table) {


            $table->id();



            /*
            |--------------------------------------------------------------------------
            | Informasi file import
            |--------------------------------------------------------------------------
            */

            $table->string('nama_file');


            $table->string('storage_path')
                ->nullable();



            /*
            |--------------------------------------------------------------------------
            | Statistik import
            |--------------------------------------------------------------------------
            */

            $table->integer('total_data')
                ->default(0);


            $table->integer('berhasil')
                ->default(0);


            $table->integer('gagal')
                ->default(0);



            /*
            |--------------------------------------------------------------------------
            | Status proses import
            |--------------------------------------------------------------------------
            */

            $table->string('status')
                ->default('processing');


            /*
            
            processing
            success
            failed
            partial

            */



            /*
            |--------------------------------------------------------------------------
            | User upload
            |--------------------------------------------------------------------------
            */

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();



            /*
            |--------------------------------------------------------------------------
            | Catatan error import
            |--------------------------------------------------------------------------
            */

            $table->text('error_log')
                ->nullable();



            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('tl_import_logs');

    }

};