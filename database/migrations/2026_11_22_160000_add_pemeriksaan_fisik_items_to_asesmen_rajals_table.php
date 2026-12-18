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
            if (! Schema::hasColumn('asesmen_rajals', 'pemeriksaan_fisik_perawat_items')) {
                $table->json('pemeriksaan_fisik_perawat_items')->nullable()->after('pemeriksaan_fisik_perawat');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            if (Schema::hasColumn('asesmen_rajals', 'pemeriksaan_fisik_perawat_items')) {
                $table->dropColumn('pemeriksaan_fisik_perawat_items');
            }
        });
    }
};
