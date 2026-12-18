<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('jadwal_dokters') && !Schema::hasColumn('jadwal_dokters', 'deleted_at')) {
            Schema::table('jadwal_dokters', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('jadwal_dokters') && Schema::hasColumn('jadwal_dokters', 'deleted_at')) {
            Schema::table('jadwal_dokters', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
