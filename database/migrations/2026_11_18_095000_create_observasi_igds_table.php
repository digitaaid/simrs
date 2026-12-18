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
        Schema::create('observasi_igds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->dateTime('waktu_observasi')->nullable();

            // Tanda-Tanda Vital
            $table->string('tensi')->nullable();
            $table->string('nadi')->nullable();
            $table->string('suhu')->nullable();
            $table->string('pernafasan')->nullable();

            // Kondisi & Tindakan
            $table->string('keadaan_umum')->nullable();
            $table->string('gcs')->nullable();
            $table->text('tindakan')->nullable();
            $table->string('lateralisasi')->nullable();
            $table->text('keterangan')->nullable();

            // TTD & Nama Petugas
            $table->string('ttd_nama')->nullable();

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
        Schema::dropIfExists('observasi_igds');
    }
};
