<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_rooms', function (Blueprint $table) {
            $table->foreignId('kanwil_id')->nullable()->after('jabatan_id')
                ->constrained('kanwils')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('chat_rooms', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Kanwil::class);
            $table->dropColumn('kanwil_id');
        });
    }
};
