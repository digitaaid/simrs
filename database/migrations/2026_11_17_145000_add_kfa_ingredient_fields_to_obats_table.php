<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (!Schema::hasColumn('obats', 'kode_kfa_zat_aktif')) {
                $table->string('kode_kfa_zat_aktif')->nullable()->after('zat_aktif');
            }
            if (!Schema::hasColumn('obats', 'dosis_numerator_nilai')) {
                $table->string('dosis_numerator_nilai')->nullable()->after('kekuatan');
            }
            if (!Schema::hasColumn('obats', 'dosis_numerator_satuan')) {
                $table->string('dosis_numerator_satuan')->nullable()->after('dosis_numerator_nilai');
            }
            if (!Schema::hasColumn('obats', 'dosis_denominator_nilai')) {
                $table->string('dosis_denominator_nilai')->nullable()->after('dosis_numerator_satuan');
            }
            if (!Schema::hasColumn('obats', 'dosis_denominator_satuan')) {
                $table->string('dosis_denominator_satuan')->nullable()->after('dosis_denominator_nilai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            foreach ([
                'kode_kfa_zat_aktif',
                'dosis_numerator_nilai',
                'dosis_numerator_satuan',
                'dosis_denominator_nilai',
                'dosis_denominator_satuan',
            ] as $col) {
                if (Schema::hasColumn('obats', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
