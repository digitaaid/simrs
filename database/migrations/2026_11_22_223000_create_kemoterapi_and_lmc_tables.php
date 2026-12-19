<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('resep_kemoterapis')) {
            Schema::create('resep_kemoterapis', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->dateTime('waktu');
                $table->string('norm')->index();
                $table->string('nama');
                $table->string('diagnosa')->nullable();
                $table->string('diagnosa_icd10')->nullable();
                $table->string('regimen')->nullable();
                $table->string('siklus_ke', 50)->nullable();
                $table->string('berat_badan', 50)->nullable();
                $table->string('tinggi_badan', 50)->nullable();
                $table->string('bsa', 50)->nullable();
                $table->text('premedikasi')->nullable();
                $table->text('protokol_obat')->nullable();
                $table->text('instruksi_pemberian')->nullable();
                $table->text('catatan')->nullable();
                $table->string('dpjp')->nullable();
                $table->string('user');
                $table->string('pic')->nullable();
                $table->string('status')->default('1');
                $table->string('kunjungan_id')->nullable()->index();
                $table->string('kodekunjungan')->nullable()->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('jadwal_liburs')) {
            Schema::create('jadwal_liburs', function (Blueprint $table) {
                $table->id();
                $table->string('kodepoli');
                $table->string('namapoli');
                $table->string('kodedokter');
                $table->string('namadokter');
                $table->date('tanggalawal');
                $table->date('tanggalakhir');
                $table->text('keterangan');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('file_upload_pasiens')) {
            Schema::create('file_upload_pasiens', function (Blueprint $table) {
                $table->id();
                $table->string('kodebooking')->nullable()->index();
                $table->string('antrian_id')->nullable()->index();
                $table->string('kodekunjungan')->nullable()->index();
                $table->string('kunjungan_id')->nullable()->index();
                $table->string('norm')->nullable()->index();
                $table->string('namapasien')->nullable();
                $table->string('nama');
                $table->string('label')->nullable();
                $table->string('type');
                $table->string('fileurl');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('sbar_tbaks')) {
            Schema::create('sbar_tbaks', function (Blueprint $table) {
                $table->id();
                $table->string('kunjungan_id')->index();
                $table->string('kodekunjungan')->index();
                $table->string('antrian_id')->nullable();
                $table->string('kodebooking')->nullable();
                $table->string('counter')->nullable();
                $table->string('norm')->index();
                $table->string('nama');
                $table->string('tgl_lahir')->nullable();
                $table->string('gender')->nullable();
                $table->text('situation')->nullable();
                $table->text('background')->nullable();
                $table->text('assessment')->nullable();
                $table->text('recomendation')->nullable();
                $table->text('tulis')->nullable();
                $table->text('baca')->nullable();
                $table->text('konfirmasi')->nullable();
                $table->dateTime('waktu_sbar')->nullable();
                $table->string('pengirim')->nullable();
                $table->string('no_pengirim')->nullable();
                $table->string('user_pengirim')->nullable();
                $table->dateTime('waktu_tbak')->nullable();
                $table->string('penerima')->nullable();
                $table->string('no_penerima')->nullable();
                $table->string('user_penerima')->nullable();
                $table->string('status')->default('1');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sbar_tbaks');
        Schema::dropIfExists('file_upload_pasiens');
        Schema::dropIfExists('jadwal_liburs');
        Schema::dropIfExists('resep_kemoterapis');
    }
};
