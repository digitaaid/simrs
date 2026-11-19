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
                $table->date('tgl_masuk')->nullable()->after('tgl_resume');
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_masuk')) {
                $table->string('jam_masuk', 20)->nullable()->after('tgl_masuk');
            }
            if (!Schema::hasColumn('resume_ranaps', 'tgl_keluar')) {
                $table->date('tgl_keluar')->nullable()->after('jam_masuk');
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_keluar')) {
                $table->string('jam_keluar', 20)->nullable()->after('tgl_keluar');
            }
            if (!Schema::hasColumn('resume_ranaps', 'ruang_rawat')) {
                $table->string('ruang_rawat')->nullable()->after('jam_keluar');
            }
            if (!Schema::hasColumn('resume_ranaps', 'dokter_dpjp')) {
                $table->string('dokter_dpjp')->nullable()->after('ruang_rawat');
            }
            if (!Schema::hasColumn('resume_ranaps', 'kode_icd10_utama')) {
                $table->string('kode_icd10_utama', 50)->nullable()->after('diagnosis_primer');
            }
            if (!Schema::hasColumn('resume_ranaps', 'diagnosis_sekunder_list')) {
                $table->json('diagnosis_sekunder_list')->nullable()->after('diagnosis_sekunder');
            }
            if (!Schema::hasColumn('resume_ranaps', 'tindakan_list')) {
                $table->json('tindakan_list')->nullable()->after('tindakan_operasi');
            }
            if (!Schema::hasColumn('resume_ranaps', 'cara_pulang_lainnya')) {
                $table->string('cara_pulang_lainnya')->nullable()->after('dirujukke');
            }
            if (!Schema::hasColumn('resume_ranaps', 'anjuran_kontrol_poli')) {
                $table->string('anjuran_kontrol_poli')->nullable()->after('di_rujuk');
            }
            if (!Schema::hasColumn('resume_ranaps', 'jam_kontrol')) {
                $table->string('jam_kontrol', 20)->nullable()->after('tgl_kontrol');
            }
            if (!Schema::hasColumn('resume_ranaps', 'obat_pulang')) {
                $table->json('obat_pulang')->nullable()->after('jam_kontrol');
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
