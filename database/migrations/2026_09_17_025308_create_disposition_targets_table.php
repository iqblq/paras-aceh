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
    Schema::create('disposition_targets', function (Blueprint $table) {


        $table->id();


        $table->foreignId('disposition_id')
            ->constrained()
            ->cascadeOnDelete();



        /**
         * Multi recipient berbasis jabatan
         */
        $table->foreignId('target_jabatan_id')
            ->nullable()
            ->constrained('jabatans')
            ->nullOnDelete();



        $table->timestamp('read_at')
            ->nullable();



        $table->string('status')
            ->default('belum_dibaca');


        $table->timestamps();

    });
}
};
