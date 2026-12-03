<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email_domain', 50)->default('@kemenkeu.go.id')->after('email_prefix');
        });

        Schema::table('registration_requests', function (Blueprint $table) {
            $table->string('email_domain', 50)->default('@kemenkeu.go.id')->after('email_prefix');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('email_domain');
        });

        Schema::table('registration_requests', function (Blueprint $table) {
            $table->dropColumn('email_domain');
        });
    }
};
