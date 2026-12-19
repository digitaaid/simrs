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
            if (! Schema::hasColumn('asesmen_rajals', 'ada_rencana_tindak_lanjut')) {
                $table->boolean('ada_rencana_tindak_lanjut')->default(false)->after('edukasi_snomed_term');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'jadwal_kontrol')) {
                $table->dateTime('jadwal_kontrol')->nullable()->after('ada_rencana_tindak_lanjut');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'uraian_tindak_lanjut')) {
                $table->text('uraian_tindak_lanjut')->nullable()->after('jadwal_kontrol');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'poli_tujuan_kontrol')) {
                $table->text('poli_tujuan_kontrol')->nullable()->after('uraian_tindak_lanjut');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'instruksi_tindak_lanjut')) {
                $table->text('instruksi_tindak_lanjut')->nullable()->after('poli_tujuan_kontrol');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'ada_rujukan_faskes')) {
                $table->boolean('ada_rujukan_faskes')->default(false)->after('instruksi_tindak_lanjut');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujukan_jenis_faskes')) {
                $table->text('rujukan_jenis_faskes')->nullable()->after('ada_rujukan_faskes');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujukan_snomed_code')) {
                $table->text('rujukan_snomed_code')->nullable()->after('rujukan_jenis_faskes');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujukan_snomed_term')) {
                $table->text('rujukan_snomed_term')->nullable()->after('rujukan_snomed_code');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujukan_uraian')) {
                $table->text('rujukan_uraian')->nullable()->after('rujukan_snomed_term');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'rujukan_instruksi')) {
                $table->text('rujukan_instruksi')->nullable()->after('rujukan_uraian');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'kondisi_saat_keluar')) {
                $table->text('kondisi_saat_keluar')->nullable()->after('rujukan_instruksi');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'waktu_pulang')) {
                $table->dateTime('waktu_pulang')->nullable()->after('kondisi_saat_keluar');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'cara_pulang')) {
                $table->text('cara_pulang')->nullable()->after('waktu_pulang');
            }
            if (! Schema::hasColumn('asesmen_rajals', 'keterangan_pulang')) {
                $table->text('keterangan_pulang')->nullable()->after('cara_pulang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_rajals', function (Blueprint $table) {
            $columns = [
                'ada_rencana_tindak_lanjut',
                'jadwal_kontrol',
                'uraian_tindak_lanjut',
                'poli_tujuan_kontrol',
                'instruksi_tindak_lanjut',
                'ada_rujukan_faskes',
                'rujukan_jenis_faskes',
                'rujukan_snomed_code',
                'rujukan_snomed_term',
                'rujukan_uraian',
                'rujukan_instruksi',
                'kondisi_saat_keluar',
                'waktu_pulang',
                'cara_pulang',
                'keterangan_pulang',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('asesmen_rajals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
