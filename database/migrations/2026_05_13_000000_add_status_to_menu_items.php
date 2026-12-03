<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // published = normal | beta = muncul dengan label (Beta) | progress = tersembunyi
            $table->enum('status', ['published', 'beta', 'progress'])
                ->default('progress')
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', fn ($t) => $t->dropColumn('status'));
    }
};
