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
        Schema::create('resume_medis_igds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();

            $table->date('tgl_pemeriksaan')->nullable();
            $table->text('anamnesa')->nullable();
            $table->text('pemeriksaan_fisik')->nullable();
            $table->text('diagnosa')->nullable();
            $table->string('kode_icd_x')->nullable();
            $table->string('kode_icd_9_cm')->nullable();
            $table->text('therapie_masuk')->nullable();
            $table->date('tgl_masuk')->nullable();
            $table->text('keterangan')->nullable();

            $table->date('tanggal_ttd')->nullable();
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
        Schema::dropIfExists('resume_medis_igds');
    }
};
