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
        Schema::table('resume_ranaps', function (Blueprint $table) {
            if (!Schema::hasColumn('resume_ranaps', 'tgl_masuk')) {
                $table->date('tgl_masuk')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_masuk')) {
                $table->string('jam_masuk', 20)->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'tgl_keluar')) {
                $table->date('tgl_keluar')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_keluar')) {
                $table->string('jam_keluar', 20)->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'ruang_rawat')) {
                $table->string('ruang_rawat')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'dokter_dpjp')) {
                $table->string('dokter_dpjp')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'kode_icd10_utama')) {
                $table->string('kode_icd10_utama', 50)->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'diagnosis_sekunder_list')) {
                $table->json('diagnosis_sekunder_list')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'tindakan_list')) {
                $table->json('tindakan_list')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'dirujukke')) {
                $table->string('dirujukke')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'noSuratMeninggal')) {
                $table->string('noSuratMeninggal')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'di_rujuk')) {
                $table->string('di_rujuk')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'cara_pulang_lainnya')) {
                $table->string('cara_pulang_lainnya')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'anjuran_kontrol_poli')) {
                $table->string('anjuran_kontrol_poli')->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_kontrol')) {
                $table->string('jam_kontrol', 20)->nullable();
            }
            if (!Schema::hasColumn('resume_ranaps', 'obat_pulang')) {
                $table->json('obat_pulang')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resume_ranaps', function (Blueprint $table) {
            $columns = [
                'tgl_masuk',
                'jam_masuk',
                'tgl_keluar',
                'jam_keluar',
                'ruang_rawat',
                'dokter_dpjp',
                'kode_icd10_utama',
                'diagnosis_sekunder_list',
                'tindakan_list',
                'cara_pulang_lainnya',
                'anjuran_kontrol_poli',
                'jam_kontrol',
                'obat_pulang',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('resume_ranaps', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
