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
        Schema::create('grafik_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->unsignedBigInteger('kunjungan_asal_id')->nullable()->index();
            $table->string('kode_kunjungan_asal')->nullable()->index();
            $table->unsignedBigInteger('kunjungan_ranap_id')->nullable()->index();
            $table->string('kode_kunjungan_ranap')->nullable()->index();
            $table->string('norm')->nullable()->index();
            $table->string('asal_input', 20)->nullable()->index();

            $table->date('tanggal')->index();
            $table->unsignedTinyInteger('jam_slot')->index(); // 6, 12, 18, 24
            $table->string('waktu_observasi', 10)->nullable();

            $table->integer('nadi')->nullable();
            $table->decimal('suhu', 4, 1)->nullable();
            $table->integer('pernafasan')->nullable();
            $table->integer('tekanan_darah_sistole')->nullable();
            $table->integer('tekanan_darah_diastole')->nullable();
            $table->decimal('berat_badan', 5, 1)->nullable();
            $table->decimal('tinggi_badan', 5, 1)->nullable();

            $table->integer('cairan_masuk_oral')->nullable();
            $table->integer('cairan_masuk_enteral')->nullable();
            $table->string('cairan_masuk_lainnya_label')->nullable();
            $table->integer('cairan_masuk_lainnya')->nullable();

            $table->integer('cairan_keluar_kemih')->nullable();
            $table->integer('cairan_keluar_muntah')->nullable();
            $table->string('cairan_keluar_lainnya_label')->nullable();
            $table->integer('cairan_keluar_lainnya')->nullable();

            $table->string('defekasi')->nullable();
            $table->string('berkemih')->nullable();
            $table->text('catatan')->nullable();

            $table->string('nama_perawat')->nullable();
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
        Schema::dropIfExists('grafik_ranaps');
    }
};
