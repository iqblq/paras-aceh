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
        Schema::create('mtl_permissions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('jabatan_id')
                ->constrained('jabatans')
                ->cascadeOnDelete();

            $table->boolean('can_create')
                ->default(false);

            $table->boolean('can_view_all')
                ->default(false);

            $table->boolean('can_assign')
                ->default(false);

            $table->boolean('can_approve')
                ->default(false);

            $table->timestamps();

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mtl_permissions');
    }

};