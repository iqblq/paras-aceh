<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_rooms', function (Blueprint $table) {
            $table->boolean('dibuat_manual')->default(false)->after('kppn_id');
            $table->foreignId('dibuat_oleh')->nullable()->after('dibuat_manual')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('chat_room_members', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('last_read_at');
        });
    }

    public function down(): void
    {
        Schema::table('chat_rooms', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\User::class, 'dibuat_oleh');
            $table->dropColumn(['dibuat_manual', 'dibuat_oleh']);
        });

        Schema::table('chat_room_members', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
