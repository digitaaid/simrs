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
        Schema::create('discharge_planning_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->string('norm')->nullable();

            $table->date('tgl_masuk')->nullable();
            $table->string('jam_masuk', 20)->nullable();
            $table->string('ruang_rawat')->nullable();
            $table->string('dokter_dpjp')->nullable();

            $table->text('alasan_masuk_klinik')->nullable();
            $table->text('diagnosa_medis')->nullable();
            $table->text('estimasi_rencana_pemulangan')->nullable();

            // 1. Pengaruh Rawat Inap
            $table->string('pengaruh_pasien_keluarga', 10)->nullable();
            $table->string('pengaruh_pasien_keluarga_ket')->nullable();
            $table->string('pengaruh_pekerjaan', 10)->nullable();
            $table->string('pengaruh_pekerjaan_ket')->nullable();
            $table->string('pengaruh_keuangan', 10)->nullable();
            $table->string('pengaruh_keuangan_ket')->nullable();

            // 2. Antisipasi terhadap masalah saat pulang
            $table->string('antisipasi_masalah', 10)->nullable();
            $table->text('antisipasi_masalah_ket')->nullable();

            // 3. Bantuan diperlukan dalam hal
            $table->json('bantuan_diperlukan')->nullable();
            $table->string('bantuan_lainnya')->nullable();

            // 4. Adakah yang membantu keperluan diatas
            $table->string('ada_yang_membantu', 10)->nullable();
            $table->text('ada_yang_membantu_ket')->nullable();

            // 5 - 12
            $table->string('tinggal_sendiri', 10)->nullable();
            $table->text('tinggal_sendiri_ket')->nullable();
            $table->string('peralatan_medis', 10)->nullable();
            $table->text('peralatan_medis_ket')->nullable();
            $table->string('alat_bantu', 10)->nullable();
            $table->text('alat_bantu_ket')->nullable();
            $table->string('perawatan_khusus', 10)->nullable();
            $table->text('perawatan_khusus_ket')->nullable();
            $table->string('masalah_kebutuhan_pribadi', 10)->nullable();
            $table->text('masalah_kebutuhan_pribadi_ket')->nullable();
            $table->string('nyeri_kronis', 10)->nullable();
            $table->text('nyeri_kronis_ket')->nullable();
            $table->string('edukasi_kesehatan', 10)->nullable();
            $table->text('edukasi_kesehatan_ket')->nullable();
            $table->string('ketrampilan_khusus', 10)->nullable();
            $table->text('ketrampilan_khusus_ket')->nullable();

            $table->date('tgl_ttd')->nullable();
            $table->string('nama_perawat')->nullable();
            $table->string('user')->nullable();
            $table->string('pic')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discharge_planning_ranaps');
    }
};
