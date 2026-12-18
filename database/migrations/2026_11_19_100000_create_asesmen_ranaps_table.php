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
        Schema::create('asesmen_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->string('norm')->nullable()->index();

            $table->date('tgl_masuk')->nullable();
            $table->string('jam_asesmen', 10)->nullable();
            $table->string('cara_masuk')->nullable();
            $table->string('anamnesis_sumber')->nullable();

            $table->text('keluhan_utama')->nullable();
            $table->text('riwayat_penyakit_sekarang')->nullable();
            $table->text('riwayat_penyakit_terdahulu')->nullable();
            $table->text('riwayat_penyakit_keluarga')->nullable();
            $table->text('riwayat_pengobatan')->nullable();

            $table->string('status_alergi')->nullable();
            $table->text('alergi_keterangan')->nullable();

            $table->string('keadaan_umum')->nullable();
            $table->string('kesadaran')->nullable();
            $table->string('gcs_e', 10)->nullable();
            $table->string('gcs_v', 10)->nullable();
            $table->string('gcs_m', 10)->nullable();
            $table->string('sistole', 10)->nullable();
            $table->string('diastole', 10)->nullable();
            $table->string('nadi', 10)->nullable();
            $table->string('pernafasan', 10)->nullable();
            $table->string('suhu', 10)->nullable();
            $table->string('spo2', 10)->nullable();
            $table->string('berat_badan', 10)->nullable();
            $table->string('tinggi_badan', 10)->nullable();

            $table->text('pemeriksaan_fisik')->nullable();
            $table->text('pemeriksaan_penunjang')->nullable();
            $table->text('diagnosa_masuk')->nullable();
            $table->text('diagnosa_banding')->nullable();
            $table->text('rencana_terapi')->nullable();
            $table->text('rencana_asuhan')->nullable();
            $table->text('edukasi')->nullable();

            $table->string('dokter_dpjp')->nullable();
            $table->string('pic')->nullable();
            $table->unsignedBigInteger('user')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesmen_ranaps');
    }
};
