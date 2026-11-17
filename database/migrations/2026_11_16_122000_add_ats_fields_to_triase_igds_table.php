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
        Schema::table('triase_igds', function (Blueprint $table) {
            $table->string('kodekunjungan')->nullable()->after('kunjungan_id')->index();
            $table->text('keluhan_utama')->nullable()->after('kodekunjungan');
            $table->tinyInteger('level_triase')->nullable()->after('keluhan_utama');
            $table->json('ats_items')->nullable()->after('level_triase');

            // Tanda-Tanda Vital
            $table->string('tekanan_darah')->nullable()->after('ats_items');
            $table->string('nadi')->nullable()->after('tekanan_darah');
            $table->string('pernafasan')->nullable()->after('nadi');
            $table->string('suhu')->nullable()->after('pernafasan');
            $table->string('spo2')->nullable()->after('suhu');
            $table->string('gcs_e')->nullable()->after('spo2');
            $table->string('gcs_v')->nullable()->after('gcs_e');
            $table->string('gcs_m')->nullable()->after('gcs_v');
            $table->string('pupil_kanan')->nullable()->after('gcs_m');
            $table->string('pupil_kiri')->nullable()->after('pupil_kanan');
            $table->string('refleks_cahaya')->nullable()->after('pupil_kiri');
            $table->string('akral')->nullable()->after('refleks_cahaya');
            $table->string('tinggi_badan')->nullable()->after('akral');
            $table->string('berat_badan')->nullable()->after('tinggi_badan');

            // Alergi & Golongan Darah
            $table->string('alergi_obat')->nullable()->after('berat_badan');
            $table->text('alergi_makanan')->nullable()->after('alergi_obat');
            $table->text('alergi_lainnya')->nullable()->after('alergi_makanan');
            $table->string('golongan_darah')->nullable()->after('alergi_lainnya');
            $table->string('rhesus')->nullable()->after('golongan_darah');

            // Petugas & Waktu Asesmen
            $table->string('dokter_igd')->nullable()->after('rhesus');
            $table->string('perawat_igd')->nullable()->after('dokter_igd');
            $table->dateTime('waktu_asesmen')->nullable()->after('perawat_igd');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('triase_igds', function (Blueprint $table) {
            $table->dropColumn([
                'kodekunjungan',
                'keluhan_utama',
                'level_triase',
                'ats_items',
                'tekanan_darah',
                'nadi',
                'pernafasan',
                'suhu',
                'spo2',
                'gcs_e',
                'gcs_v',
                'gcs_m',
                'pupil_kanan',
                'pupil_kiri',
                'refleks_cahaya',
                'akral',
                'tinggi_badan',
                'berat_badan',
                'alergi_obat',
                'alergi_makanan',
                'alergi_lainnya',
                'golongan_darah',
                'rhesus',
                'dokter_igd',
                'perawat_igd',
                'waktu_asesmen',
            ]);
        });
    }
};
