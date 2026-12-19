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
            if (! Schema::hasColumn('asesmen_rajals', 'ada_riwayat_penyakit_keluarga')) {
                $table->boolean('ada_riwayat_penyakit_keluarga')->default(false)->after('riwayat_penyakit_keluarga');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_hubungan')) {
                $table->string('riwayat_penyakit_keluarga_hubungan', 50)->nullable()->after('ada_riwayat_penyakit_keluarga');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_snomed_code')) {
                $table->string('riwayat_penyakit_keluarga_snomed_code', 50)->nullable()->after('riwayat_penyakit_keluarga_hubungan');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_snomed_term')) {
                $table->text('riwayat_penyakit_keluarga_snomed_term')->nullable()->after('riwayat_penyakit_keluarga_snomed_code');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('asesmen_rajals', 'ada_riwayat_penyakit_keluarga') ? 'ada_riwayat_penyakit_keluarga' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_hubungan') ? 'riwayat_penyakit_keluarga_hubungan' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_snomed_code') ? 'riwayat_penyakit_keluarga_snomed_code' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_keluarga_snomed_term') ? 'riwayat_penyakit_keluarga_snomed_term' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
