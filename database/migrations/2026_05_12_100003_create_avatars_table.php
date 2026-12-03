<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avatars', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->enum('gender', ['laki', 'perempuan']);
            $table->unsignedTinyInteger('umur_min')->nullable();
            $table->unsignedTinyInteger('umur_max')->nullable();
            $table->boolean('is_silhouette')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avatars');
    }
};
