<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungans', function (Blueprint $table) {
            if (! Schema::hasColumn('kunjungans', 'frista')) {
                $table->boolean('frista')->default(false)->after('sep');
            }
            if (! Schema::hasColumn('kunjungans', 'fingerprint')) {
                $table->boolean('fingerprint')->default(false)->after('frista');
            }
            if (! Schema::hasColumn('kunjungans', 'kessan')) {
                $table->boolean('kessan')->default(false)->after('fingerprint');
            }
        });

        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'rujuk_igd')) {
                $table->boolean('rujuk_igd')->default(false)->after('instruksi_medis');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujuk_faskes')) {
                $table->boolean('rujuk_faskes')->default(false)->after('rujuk_igd');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kunjungans', function (Blueprint $table) {
            foreach (['frista', 'fingerprint', 'kessan'] as $col) {
                if (Schema::hasColumn('kunjungans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('asesmen_rajals', function (Blueprint $table) {
            foreach (['rujuk_igd', 'rujuk_faskes'] as $col) {
                if (Schema::hasColumn('asesmen_rajals', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
