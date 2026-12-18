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
        Schema::table('asesmen_igds', function (Blueprint $table) {
            // Waktu & Jenis Kasus (RM3-IGD)
            $table->dateTime('jam_asesmen')->nullable()->after('tgl_masuk');
            $table->json('jenis_kasus')->nullable()->after('jam_asesmen');
            $table->string('jenis_kasus_lainnya')->nullable()->after('jenis_kasus');

            // Tanda-tanda Vital
            $table->string('gcs_e')->nullable()->after('keluhan_utama');
            $table->string('gcs_v')->nullable()->after('gcs_e');
            $table->string('gcs_m')->nullable()->after('gcs_v');
            $table->string('sistole')->nullable()->after('gcs_m');
            $table->string('diastole')->nullable()->after('sistole');
            $table->string('tekanan_darah')->nullable()->after('diastole');
            $table->string('nadi')->nullable()->after('tekanan_darah');
            $table->string('pernafasan')->nullable()->after('nadi');
            $table->string('suhu')->nullable()->after('pernafasan');
            $table->string('berat_badan')->nullable()->after('suhu');
            $table->string('tinggi_badan')->nullable()->after('berat_badan');
            $table->string('refleks_cahaya')->nullable()->after('tinggi_badan');
            $table->string('spo2')->nullable()->after('refleks_cahaya');
            $table->string('pupil_kanan')->nullable()->after('spo2');
            $table->string('pupil_kiri')->nullable()->after('pupil_kanan');
            $table->string('akral')->nullable()->after('pupil_kiri');

            // Status Alergi & Gangguan Perilaku
            $table->string('status_alergi')->nullable()->after('riwayat_alergi');
            $table->text('alergi_keterangan')->nullable()->after('status_alergi');
            $table->json('gangguan_perilaku')->nullable()->after('alergi_keterangan');
            $table->text('pengkajian_restrain')->nullable()->after('gangguan_perilaku');

            // Pemeriksaan Fisik (Peta Tubuh & Catatan)
            $table->json('pemeriksaan_fisik_gambar')->nullable()->after('pengkajian_restrain');
            $table->text('pemeriksaan_fisik_catatan')->nullable()->after('pemeriksaan_fisik_gambar');

            // Halaman 2 RM3-IGD: SOAP, Penunjang, Diagnosis, Asuhan, Tindak Lanjut
            $table->text('subjektif')->nullable()->after('pemeriksaan_fisik_catatan');
            $table->text('objektif')->nullable()->after('subjektif');
            $table->text('penunjang_ekg')->nullable()->after('objektif');
            $table->text('penunjang_radiologi')->nullable()->after('penunjang_ekg');
            $table->text('penunjang_laboratorium')->nullable()->after('penunjang_radiologi');
            $table->text('diagnosa_kerja')->nullable()->after('penunjang_laboratorium');
            $table->text('diagnosa_banding')->nullable()->after('diagnosa_kerja');
            $table->text('sasaran')->nullable()->after('diagnosa_banding');
            $table->text('rencana_asuhan')->nullable()->after('sasaran');
            $table->text('instruksi')->nullable()->after('rencana_asuhan');

            // Disposisi & Tindak Lanjut
            $table->string('konsul_spesialis')->nullable()->after('instruksi');
            $table->string('jam_konsul')->nullable()->after('konsul_spesialis');
            $table->string('status_pulang')->nullable()->after('jam_konsul');
            $table->text('terapi_pulang')->nullable()->after('status_pulang');
            $table->json('tindak_lanjut')->nullable()->after('terapi_pulang');
            $table->string('rujuk_ke')->nullable()->after('tindak_lanjut');
            $table->text('alasan_rujuk')->nullable()->after('rujuk_ke');
            $table->text('edukasi_tindak_lanjut')->nullable()->after('alasan_rujuk');

            // Dokter Jaga & Audit
            $table->string('dokter_jaga')->nullable()->after('edukasi_tindak_lanjut');
            $table->string('pic')->nullable()->after('dokter_jaga');
            $table->unsignedBigInteger('user')->nullable()->after('pic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asesmen_igds', function (Blueprint $table) {
            $table->dropColumn([
                'jam_asesmen',
                'jenis_kasus',
                'jenis_kasus_lainnya',
                'gcs_e',
                'gcs_v',
                'gcs_m',
                'sistole',
                'diastole',
                'tekanan_darah',
                'nadi',
                'pernafasan',
                'suhu',
                'berat_badan',
                'tinggi_badan',
                'refleks_cahaya',
                'spo2',
                'pupil_kanan',
                'pupil_kiri',
                'akral',
                'status_alergi',
                'alergi_keterangan',
                'gangguan_perilaku',
                'pengkajian_restrain',
                'pemeriksaan_fisik_gambar',
                'pemeriksaan_fisik_catatan',
                'subjektif',
                'objektif',
                'penunjang_ekg',
                'penunjang_radiologi',
                'penunjang_laboratorium',
                'diagnosa_kerja',
                'diagnosa_banding',
                'sasaran',
                'rencana_asuhan',
                'instruksi',
                'konsul_spesialis',
                'jam_konsul',
                'status_pulang',
                'terapi_pulang',
                'tindak_lanjut',
                'rujuk_ke',
                'alasan_rujuk',
                'edukasi_tindak_lanjut',
                'dokter_jaga',
                'pic',
                'user',
            ]);
        });
    }
};
