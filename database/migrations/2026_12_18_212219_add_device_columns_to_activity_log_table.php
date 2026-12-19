<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('properties')->index();
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->string('device')->nullable()->after('user_agent');
            $table->string('browser')->nullable()->after('device');
            $table->string('platform')->nullable()->after('browser');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropIndex(['ip_address']);
            $table->dropIndex(['created_at']);
            $table->dropColumn([
                'ip_address',
                'user_agent',
                'device',
                'browser',
                'platform',
            ]);
        });
    }
};
