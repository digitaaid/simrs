<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kunjungans')) {
            return;
        }

        Schema::table('kunjungans', function (Blueprint $table) {
            if (! Schema::hasColumn('kunjungans', 'pengirim')) {
                $table->string('pengirim')->nullable()->after('cara_masuk');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('kunjungans')) {
            return;
        }

        Schema::table('kunjungans', function (Blueprint $table) {
            if (Schema::hasColumn('kunjungans', 'pengirim')) {
                $table->dropColumn('pengirim');
            }
        });
    }
};
