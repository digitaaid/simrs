<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function hasIndex(string $table, string $indexName): bool
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);

        return !empty($rows);
    }

    public function up(): void
    {
        if (Schema::hasTable('asesmen_rajals')) {
            Schema::table('asesmen_rajals', function (Blueprint $table) {
                if (!$this->hasIndex('asesmen_rajals', 'idx_asesmen_rajals_antrian_id')) {
                    $table->index('antrian_id', 'idx_asesmen_rajals_antrian_id');
                }
                if (!$this->hasIndex('asesmen_rajals', 'idx_asesmen_rajals_norm')) {
                    $table->index('norm', 'idx_asesmen_rajals_norm');
                }
            });
        }

        if (Schema::hasTable('resep_obat_details')) {
            Schema::table('resep_obat_details', function (Blueprint $table) {
                if (!$this->hasIndex('resep_obat_details', 'idx_resep_obat_details_kunjungan_id')) {
                    $table->index('kunjungan_id', 'idx_resep_obat_details_kunjungan_id');
                }
                if (!$this->hasIndex('resep_obat_details', 'idx_resep_obat_details_antrian_id')) {
                    $table->index('antrian_id', 'idx_resep_obat_details_antrian_id');
                }
            });
        }

        if (Schema::hasTable('stok_obats')) {
            Schema::table('stok_obats', function (Blueprint $table) {
                if (!$this->hasIndex('stok_obats', 'idx_stok_obats_obat_id')) {
                    $table->index('obat_id', 'idx_stok_obats_obat_id');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('asesmen_rajals')) {
            Schema::table('asesmen_rajals', function (Blueprint $table) {
                if ($this->hasIndex('asesmen_rajals', 'idx_asesmen_rajals_antrian_id')) {
                    $table->dropIndex('idx_asesmen_rajals_antrian_id');
                }
                if ($this->hasIndex('asesmen_rajals', 'idx_asesmen_rajals_norm')) {
                    $table->dropIndex('idx_asesmen_rajals_norm');
                }
            });
        }

        if (Schema::hasTable('resep_obat_details')) {
            Schema::table('resep_obat_details', function (Blueprint $table) {
                if ($this->hasIndex('resep_obat_details', 'idx_resep_obat_details_kunjungan_id')) {
                    $table->dropIndex('idx_resep_obat_details_kunjungan_id');
                }
                if ($this->hasIndex('resep_obat_details', 'idx_resep_obat_details_antrian_id')) {
                    $table->dropIndex('idx_resep_obat_details_antrian_id');
                }
            });
        }

        if (Schema::hasTable('stok_obats')) {
            Schema::table('stok_obats', function (Blueprint $table) {
                if ($this->hasIndex('stok_obats', 'idx_stok_obats_obat_id')) {
                    $table->dropIndex('idx_stok_obats_obat_id');
                }
            });
        }
    }
};
