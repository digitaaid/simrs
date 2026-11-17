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
        Schema::create('discharge_planning_igds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();

            $table->date('tgl_masuk')->nullable();
            $table->date('tgl_keluar')->nullable();
            $table->string('diagnosa_masuk')->nullable();
            $table->string('diagnosa_keluar')->nullable();
            $table->string('keadaan_pulang')->nullable();

            // 1. Kontrol
            $table->date('kontrol_tanggal')->nullable();
            $table->string('kontrol_waktu')->nullable();

            // 2. Lanjutan perawatan di rumah & 3. Aturan diet / nutrisi
            $table->text('lanjutan_perawatan')->nullable();
            $table->text('aturan_diet')->nullable();

            // 4. Obat-obatan yang masih diminum (Nama Obat, Dosis, Efek Samping)
            $table->json('obat_pulang')->nullable();

            // 5. Hasil Lab & Lain-lain
            $table->text('hasil_lab')->nullable();
            $table->text('lain_lain')->nullable();

            // Tanda tangan
            $table->date('tanggal_ttd')->nullable();
            $table->string('pasien_keluarga')->nullable();
            $table->string('perawat')->nullable();
            $table->string('dokter')->nullable();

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
        Schema::dropIfExists('discharge_planning_igds');
    }
};
