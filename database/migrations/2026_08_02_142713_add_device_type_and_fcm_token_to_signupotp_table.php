<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('signupotp', function (Blueprint $table) {
            $table->string('device_type')->nullable()->after('otp');
            $table->string('fcm_token')->nullable()->after('device_type');
        });
    }

    public function down(): void
    {
        Schema::table('signupotp', function (Blueprint $table) {
            $table->dropColumn(['device_type', 'fcm_token']);
        });
    }
};
