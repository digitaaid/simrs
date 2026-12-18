<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // 1. Konversi kolom FK *_id dari VARCHAR(255) ke BIGINT UNSIGNED NULL
        //    agar MySQL dapat memanfaatkan B-Tree index saat dibandingkan dengan kolom id (BIGINT UNSIGNED).
        $fkColumns = [
            'stok_obats' => ['obat_id'],
            'resep_farmasi_details' => ['obat_id', 'kunjungan_id', 'antrian_id'],
            'resep_obat_details' => ['obat_id', 'kunjungan_id', 'antrian_id'],
            'asesmen_rajals' => ['kunjungan_id', 'antrian_id'],
            'layanans' => ['kunjungan_id', 'antrian_id'],
            'resep_obats' => ['kunjungan_id', 'antrian_id'],
            'resep_farmasis' => ['kunjungan_id', 'antrian_id'],
        ];

        foreach ($fkColumns as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }

                $colInfo = DB::selectOne("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$column]);
                if (!$colInfo || str_contains(strtolower((string) $colInfo->Type), 'bigint')) {
                    continue;
                }

                // Pastikan tidak ada string kosong / non-numerik sebelum konversi tipe kolom
                DB::statement("UPDATE `{$table}` SET `{$column}` = NULL WHERE `{$column}` = '' OR (`{$column}` IS NOT NULL AND `{$column}` NOT REGEXP '^[0-9]+$')");
                DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `{$column}` BIGINT UNSIGNED NULL");
            }
        }

        // 2. Tambahkan index yang belum tersedia pada kolom FK utama pemeriksaan dokter & resep
        $indexes = [
            ['stok_obats', 'obat_id', 'idx_stok_obats_obat_id'],
            ['resep_obat_details', 'kunjungan_id', 'idx_resep_obat_details_kunjungan_id'],
            ['resep_obat_details', 'antrian_id', 'idx_resep_obat_details_antrian_id'],
            ['asesmen_rajals', 'antrian_id', 'idx_asesmen_rajals_antrian_id'],
            ['resep_obats', 'antrian_id', 'idx_resep_obats_antrian_id'],
            ['resep_farmasis', 'antrian_id', 'idx_resep_farmasis_antrian_id'],
        ];

        foreach ($indexes as [$table, $column, $indexName]) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }

            $exists = DB::selectOne(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1",
                [$table, $indexName]
            );

            if (!$exists) {
                DB::statement("CREATE INDEX `{$indexName}` ON `{$table}` (`{$column}`)");
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $indexes = [
            ['stok_obats', 'idx_stok_obats_obat_id'],
            ['resep_obat_details', 'idx_resep_obat_details_kunjungan_id'],
            ['resep_obat_details', 'idx_resep_obat_details_antrian_id'],
            ['asesmen_rajals', 'idx_asesmen_rajals_antrian_id'],
            ['resep_obats', 'idx_resep_obats_antrian_id'],
            ['resep_farmasis', 'idx_resep_farmasis_antrian_id'],
        ];

        foreach ($indexes as [$table, $indexName]) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $exists = DB::selectOne(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1",
                [$table, $indexName]
            );

            if ($exists) {
                DB::statement("DROP INDEX `{$indexName}` ON `{$table}`");
            }
        }
    }
};
