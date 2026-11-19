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
        Schema::create('resume_keperawatan_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->string('norm')->nullable()->index();

            $table->date('tgl_keluar')->nullable();
            $table->string('jam_keluar', 10)->nullable();
            $table->string('ruang_rawat')->nullable();
            $table->string('dokter_dpjp')->nullable();

            // 1. Keadaan Umum
            $table->string('suhu', 15)->nullable();
            $table->string('nadi', 15)->nullable();
            $table->string('rr', 15)->nullable();
            $table->string('td', 25)->nullable();

            $table->json('diet_nutrisi')->nullable();
            $table->string('diet_khusus_ket')->nullable();
            $table->json('bab')->nullable();
            $table->json('bak')->nullable();
            $table->string('kateter_tgl')->nullable();
            $table->json('luka_operasi')->nullable();
            $table->string('luka_cairan_ket')->nullable();
            $table->json('transfer_mobilisasi')->nullable();
            $table->json('alat_bantu')->nullable();
            $table->string('alat_bantu_lain')->nullable();

            // Khusus Pasien Kebidanan
            $table->string('kontra_uterus')->nullable();
            $table->string('tinggi_fundus_uteri')->nullable();
            $table->json('vulva')->nullable();
            $table->string('luka_perineum')->nullable();
            $table->string('lochea_jumlah')->nullable();
            $table->string('lochea_warna')->nullable();
            $table->string('lochea_bau')->nullable();

            // 2. Edukasi
            $table->json('edukasi')->nullable();

            // 3. Diagnosa Keperawatan & 4. Anjuran
            $table->json('diagnosa_keperawatan')->nullable();
            $table->json('anjuran_perawatan')->nullable();

            // 5. Manajemen Nyeri
            $table->string('nyeri_obat')->nullable();
            $table->string('nyeri_efek_samping')->nullable();
            $table->string('nyeri_bertambah')->nullable();

            // 6. Barang & Hasil Pemeriksaan
            $table->json('barang_diserahkan')->nullable();

            // 7. Rencana Kontrol Selanjutnya
            $table->json('rencana_kontrol')->nullable();

            // Penyerahan
            $table->date('tgl_penyerahan')->nullable();
            $table->string('jam_penyerahan', 10)->nullable();
            $table->string('perawat_bidan')->nullable();
            $table->string('penerima_keluarga')->nullable();

            $table->unsignedBigInteger('user')->nullable();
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
        Schema::dropIfExists('resume_keperawatan_ranaps');
    }
};
