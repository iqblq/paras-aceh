<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->date('deadline')->nullable()->after('persentase_progres');
            $table->enum('prioritas_admin', ['rendah', 'sedang', 'tinggi'])->nullable()->after('deadline');
            $table->text('feedback_user')->nullable()->after('dibalas_at');
            $table->enum('feedback_action', ['diterima', 'revisi'])->nullable()->after('feedback_user');
            $table->timestamp('feedback_at')->nullable()->after('feedback_action');
            $table->timestamp('selesai_at')->nullable()->after('feedback_at');
            $table->timestamp('auto_tutup_at')->nullable()->after('selesai_at');
        });
    }

    public function down(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'prioritas_admin', 'feedback_user', 'feedback_action', 'feedback_at', 'selesai_at', 'auto_tutup_at']);
        });
    }
};
