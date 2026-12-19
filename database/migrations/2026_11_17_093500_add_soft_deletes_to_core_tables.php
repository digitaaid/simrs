<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        // Master data
        'pasiens',
        'dokters',
        'perawats',
        'pegawais',
        'units',
        'obats',
        'tindakans',
        'kamars',
        'beds',
        // Rekam medis & transaksi klinis
        'kunjungans',
        'antrians',
        'asesmen_rajals',
        'asesmen_igds',
        'triase_igds',
        'asesmen_keperawatan_igds',
        'discharge_planning_igds',
        'resume_medis_igds',
        'cppt_ranaps',
        'resume_ranaps',
        'soap',
        'resep_obats',
        'resep_obat_details',
        'resep_farmasis',
        'resep_farmasi_details',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
