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
        Schema::create('perintah_lisan_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->string('norm')->nullable()->index();

            $table->dateTime('tgl_jam');
            $table->string('jenis_komunikasi')->default('Melalui Telepon');

            // SBAR
            $table->text('situation')->nullable();
            $table->text('background')->nullable();
            $table->text('assessment')->nullable();
            $table->text('recommendation')->nullable();

            // Isi Perintah / Hasil Kritis
            $table->text('isi_perintah');

            // TBAK Verification
            $table->boolean('tbak_tulis')->default(true);
            $table->boolean('tbak_baca')->default(false);
            $table->boolean('tbak_konfirmasi')->default(false);
            $table->dateTime('waktu_konfirmasi')->nullable();

            // Pemberi & Penerima Perintah
            $table->string('pemberi_perintah')->nullable();
            $table->string('penerima_perintah')->nullable();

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
        Schema::dropIfExists('perintah_lisan_ranaps');
    }
};
