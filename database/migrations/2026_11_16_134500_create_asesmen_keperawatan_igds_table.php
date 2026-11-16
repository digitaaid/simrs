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
        Schema::create('asesmen_keperawatan_igds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();

            // Waktu Asesmen
            $table->date('tgl_masuk')->nullable();
            $table->dateTime('jam_asesmen')->nullable();

            // Halaman 1: Informasi Kedatangan, Riwayat Penyakit, Pengkajian Fisik
            $table->json('header_kedatangan')->nullable();
            $table->json('riwayat_penyakit')->nullable();
            $table->json('pengkajian_fisik')->nullable();

            // Halaman 2: DOA, Skrining Gizi, Asesmen Nyeri, Risiko Jatuh, Tambahan Anak, Psikososial & Spiritual
            $table->json('doa')->nullable();
            $table->json('skrining_gizi')->nullable();
            $table->json('asesmen_nyeri')->nullable();
            $table->json('risiko_jatuh')->nullable();
            $table->json('asesmen_anak')->nullable();
            $table->json('psikososial_spiritual')->nullable();

            // Halaman 3: Asesmen Fungsional, Edukasi, Masalah, Implementasi, Tindakan Kolaborasi
            $table->json('asesmen_fungsional')->nullable();
            $table->json('edukasi')->nullable();
            $table->json('masalah_keperawatan')->nullable();
            $table->json('implementasi_keperawatan')->nullable();
            $table->json('tindakan_kolaborasi_obat')->nullable();
            $table->json('tindakan_kolaborasi_tindakan')->nullable();

            // Halaman 4: Kondisi Pasien Saat Pindah / Pulang dari IGD
            $table->json('kondisi_pulang')->nullable();

            // Petugas & Audit
            $table->string('perawat_igd')->nullable();
            $table->string('pic')->nullable();
            $table->unsignedBigInteger('user')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesmen_keperawatan_igds');
    }
};
