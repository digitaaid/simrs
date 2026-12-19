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
        Schema::table('jadwal_dokters', function (Blueprint $table) {
            $table->integer('kuota_jkn')->nullable()->after('kapasitas');
            $table->integer('kuota_nonjkn')->nullable()->after('kuota_jkn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_dokters', function (Blueprint $table) {
            $table->dropColumn(['kuota_jkn', 'kuota_nonjkn']);
        });
    }
};
