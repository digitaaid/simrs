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
            if (! Schema::hasColumn('asesmen_rajals', 'ada_riwayat_penyakit')) {
                $table->boolean('ada_riwayat_penyakit')->default(false)->after('riwayat_penyakit');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_jenis')) {
                $table->string('riwayat_penyakit_jenis')->nullable()->after('ada_riwayat_penyakit');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_snomed_code')) {
                $table->string('riwayat_penyakit_snomed_code')->nullable()->after('riwayat_penyakit_jenis');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_snomed_term')) {
                $table->string('riwayat_penyakit_snomed_term')->nullable()->after('riwayat_penyakit_snomed_code');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_mulai')) {
                $table->date('riwayat_penyakit_mulai')->nullable()->after('riwayat_penyakit_snomed_term');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_usia')) {
                $table->unsignedSmallInteger('riwayat_penyakit_usia')->nullable()->after('riwayat_penyakit_mulai');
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
                Schema::hasColumn('asesmen_rajals', 'ada_riwayat_penyakit') ? 'ada_riwayat_penyakit' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_jenis') ? 'riwayat_penyakit_jenis' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_snomed_code') ? 'riwayat_penyakit_snomed_code' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_snomed_term') ? 'riwayat_penyakit_snomed_term' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_mulai') ? 'riwayat_penyakit_mulai' : null,
                Schema::hasColumn('asesmen_rajals', 'riwayat_penyakit_usia') ? 'riwayat_penyakit_usia' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
