<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('dispositions', function (Blueprint $table) {

        $table->id();


        $table->string('nomor_disposisi');

        $table->date('tanggal_disposisi');


        $table->string('perihal');

        $table->text('instruksi');


        /**
         * Dokumen rahasia tidak masuk aplikasi
         */
        $table->string('sifat')
            ->default('biasa');


        $table->string('status')
            ->default('draft');



        $table->foreignId('created_by')
            ->constrained('users');


        $table->timestamps();

    });
}
};
