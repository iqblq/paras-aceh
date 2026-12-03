<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kppns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kanwil_id')->constrained('kanwils')->cascadeOnDelete();
            $table->string('nama');
            $table->enum('tipe', ['A1', 'A2']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kppns');
    }
};
