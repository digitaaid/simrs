<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        if (! empty($exists)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    public function up(): void
    {
        $this->addIndexIfMissing('resep_obats', 'idx_resep_obats_waktu', ['waktu']);
        $this->addIndexIfMissing('resep_obats', 'idx_resep_obats_kode', ['kode']);
        $this->addIndexIfMissing('resep_obats', 'idx_resep_obats_status_waktu', ['status', 'waktu']);

        $this->addIndexIfMissing('resep_obat_details', 'idx_resep_obat_details_resep_id', ['resep_id']);
        $this->addIndexIfMissing('resep_obat_details', 'idx_resep_obat_details_koderesep', ['koderesep']);
        $this->addIndexIfMissing('resep_obat_details', 'idx_resep_obat_details_obat_id', ['obat_id']);

        $this->addIndexIfMissing('resep_farmasis', 'idx_resep_farmasis_kode', ['kode']);
        $this->addIndexIfMissing('resep_farmasis', 'idx_resep_farmasis_waktu', ['waktu']);
        $this->addIndexIfMissing('resep_farmasis', 'idx_resep_farmasis_kunjungan_id', ['kunjungan_id']);

        $this->addIndexIfMissing('resep_farmasi_details', 'idx_resep_farmasi_details_resep_id', ['resep_id']);
        $this->addIndexIfMissing('resep_farmasi_details', 'idx_resep_farmasi_details_koderesep', ['koderesep']);
        $this->addIndexIfMissing('resep_farmasi_details', 'idx_resep_farmasi_details_obat_id', ['obat_id']);
    }

    public function down(): void
    {
        $map = [
            'resep_obats' => ['idx_resep_obats_waktu', 'idx_resep_obats_kode', 'idx_resep_obats_status_waktu'],
            'resep_obat_details' => ['idx_resep_obat_details_resep_id', 'idx_resep_obat_details_koderesep', 'idx_resep_obat_details_obat_id'],
            'resep_farmasis' => ['idx_resep_farmasis_kode', 'idx_resep_farmasis_waktu', 'idx_resep_farmasis_kunjungan_id'],
            'resep_farmasi_details' => ['idx_resep_farmasi_details_resep_id', 'idx_resep_farmasi_details_koderesep', 'idx_resep_farmasi_details_obat_id'],
        ];

        foreach ($map as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($indexes as $indexName) {
                $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
                if (! empty($exists)) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($indexName));
                }
            }
        }
    }
};
