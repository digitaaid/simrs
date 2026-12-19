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
        Schema::create('surat_perintah_rawat_inaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_asal_id')->nullable()->index();
            $table->string('kode_kunjungan_asal')->nullable()->index();
            $table->unsignedBigInteger('antrian_id')->nullable()->index();
            $table->unsignedBigInteger('kunjungan_ranap_id')->nullable()->index();
            $table->string('kode_kunjungan_ranap')->nullable()->index();
            $table->string('norm')->nullable()->index();

            // POLIKLINIK (RM 3-RJ) atau IGD (RM10-IGD)
            $table->string('asal_masuk', 30)->default('POLIKLINIK')->index();
            $table->string('nomor_surat')->nullable();

            // Data Pasien pada Surat
            $table->string('nama')->nullable();
            $table->string('umur')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->text('alamat')->nullable();

            // Data Klinis
            $table->text('diagnosa')->nullable();
            $table->string('nama_poliklinik')->nullable();
            $table->text('terapi_igd')->nullable();
            $table->string('dokter_merawat')->nullable();

            // Pengesahan
            $table->string('dokter_pengirim')->nullable();
            $table->string('dokter_pengirim_sip')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->text('catatan')->nullable();

            $table->string('pic')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_perintah_rawat_inaps');
    }
};
