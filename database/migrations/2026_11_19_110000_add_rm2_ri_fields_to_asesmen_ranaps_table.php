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
        Schema::table('asesmen_ranaps', function (Blueprint $table) {
            $table->string('ruang_rawat')->nullable()->after('jam_asesmen');

            // Status Ada / Tidak Ada pada Anamnesis
            $table->string('status_pengobatan')->nullable()->after('anamnesis_sumber');
            $table->string('status_penyakit_dahulu')->nullable()->after('riwayat_penyakit_sekarang');
            $table->string('status_penyakit_keluarga')->nullable()->after('riwayat_penyakit_terdahulu');

            // Pemeriksaan Sistem Organ (16 organ: Normal / Ada Kelainan)
            $table->json('pemeriksaan_organ')->nullable()->after('tinggi_badan');

            // Status Lokalis
            $table->text('status_lokalis')->nullable()->after('pemeriksaan_fisik');

            // Asesmen Nyeri
            $table->string('nyeri_ada')->nullable()->after('status_lokalis');
            $table->string('nyeri_skala', 10)->nullable()->after('nyeri_ada');
            $table->string('nyeri_frekuensi')->nullable()->after('nyeri_skala');
            $table->string('nyeri_lama')->nullable()->after('nyeri_frekuensi');
            $table->string('nyeri_menjalar')->nullable()->after('nyeri_lama');
            $table->string('nyeri_menjalar_ke')->nullable()->after('nyeri_menjalar');
            $table->string('nyeri_kualitas')->nullable()->after('nyeri_menjalar_ke');

            // Rencana Pemeriksaan Penunjang
            $table->text('penunjang_lab')->nullable()->after('pemeriksaan_penunjang');
            $table->text('penunjang_rad')->nullable()->after('penunjang_lab');
            $table->text('penunjang_lainnya')->nullable()->after('penunjang_rad');

            // Rencana Asuhan Medis (Operatif / Non Operatif)
            $table->text('rencana_operatif')->nullable()->after('diagnosa_banding');
            $table->text('rencana_non_operatif')->nullable()->after('rencana_operatif');

            // Perencanaan Pulang / Discharge Planning
            $table->string('discharge_info_lama_rawat')->nullable()->after('edukasi');
            $table->json('discharge_perawatan_lanjutan')->nullable()->after('discharge_info_lama_rawat');

            // Tanda Tangan DPJP
            $table->date('tgl_ttd')->nullable()->after('dokter_dpjp');
            $table->string('jam_ttd', 10)->nullable()->after('tgl_ttd');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_ranaps', function (Blueprint $table) {
            $table->dropColumn([
                'ruang_rawat',
                'status_pengobatan',
                'status_penyakit_dahulu',
                'status_penyakit_keluarga',
                'pemeriksaan_organ',
                'status_lokalis',
                'nyeri_ada',
                'nyeri_skala',
                'nyeri_frekuensi',
                'nyeri_lama',
                'nyeri_menjalar',
                'nyeri_menjalar_ke',
                'nyeri_kualitas',
                'penunjang_lab',
                'penunjang_rad',
                'penunjang_lainnya',
                'rencana_operatif',
                'rencana_non_operatif',
                'discharge_info_lama_rawat',
                'discharge_perawatan_lanjutan',
                'tgl_ttd',
                'jam_ttd',
            ]);
        });
    }
};
