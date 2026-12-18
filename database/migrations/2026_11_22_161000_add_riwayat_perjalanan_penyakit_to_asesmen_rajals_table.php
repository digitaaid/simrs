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
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_perjalanan_penyakit')) {
                $table->text('riwayat_perjalanan_penyakit')->nullable()->after('riwayat_alergi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen_rajals', 'riwayat_perjalanan_penyakit')) {
                $table->dropColumn('riwayat_perjalanan_penyakit');
            }
        });
    }
};
