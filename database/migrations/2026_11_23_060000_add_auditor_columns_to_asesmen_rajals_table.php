<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (!Schema::hasColumn('asesmen_rajals', 'auditor_user_id')) {
                $table->unsignedBigInteger('auditor_user_id')->nullable()->index()->after('user_dokter');
            }
            if (!Schema::hasColumn('asesmen_rajals', 'auditor_name')) {
                $table->string('auditor_name', 255)->nullable()->after('auditor_user_id');
            }
            if (!Schema::hasColumn('asesmen_rajals', 'audited_at')) {
                $table->timestamp('audited_at')->nullable()->after('auditor_name');
            }
            if (!Schema::hasColumn('asesmen_rajals', 'audit_history')) {
                $table->json('audit_history')->nullable()->after('audited_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            foreach (['auditor_user_id', 'auditor_name', 'audited_at', 'audit_history'] as $col) {
                if (Schema::hasColumn('asesmen_rajals', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
