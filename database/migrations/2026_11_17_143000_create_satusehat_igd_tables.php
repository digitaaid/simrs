<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kunjungan_diagnosas')) {
            Schema::create('kunjungan_diagnosas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kunjungan_id')->index();
                $table->string('kodekunjungan')->index();
                $table->string('jenis')->default('kerja'); // awal, kerja, banding, sekunder
                $table->string('kode_icd10')->index();
                $table->string('nama_icd10');
                $table->string('verification_status')->default('confirmed'); // confirmed, provisional, differential
                $table->string('id_condition')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('kunjungan_lokasi_histories')) {
            Schema::create('kunjungan_lokasi_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kunjungan_id')->index();
                $table->string('kodekunjungan')->index();
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->string('id_location')->nullable();
                $table->string('nama_lokasi');
                $table->string('status_encounter')->default('arrived'); // arrived, triaged, in-progress, finished, cancelled
                $table->dateTime('waktu_mulai');
                $table->dateTime('waktu_selesai')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('penunjang_orders')) {
            Schema::create('penunjang_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kunjungan_id')->index();
                $table->string('kodekunjungan')->index();
                $table->string('jenis'); // LAB, RAD
                $table->string('no_permintaan')->nullable()->index();
                $table->string('kode_loinc')->nullable();
                $table->string('nama_pemeriksaan');
                $table->string('prioritas')->default('routine'); // routine, urgent (CITO)
                $table->string('dokter_pengirim')->nullable();
                $table->string('diagnosa_klinis')->nullable();
                $table->text('catatan')->nullable();
                $table->string('status_puasa')->nullable();
                $table->string('alergi_kontras')->nullable();
                $table->string('status_kehamilan')->nullable();
                $table->string('modalitas')->nullable();
                $table->string('ae_title')->nullable();
                $table->json('spesimen_data')->nullable();
                $table->json('hasil_data')->nullable();
                $table->string('nilai_hasil')->nullable();
                $table->string('nilai_rujukan')->nullable();
                $table->string('interpretasi')->nullable();
                $table->boolean('is_kritis')->default(false);
                $table->dateTime('waktu_permintaan')->nullable();
                $table->dateTime('waktu_hasil')->nullable();
                $table->string('id_servicerequest')->nullable();
                $table->string('id_specimen')->nullable();
                $table->string('id_observation')->nullable();
                $table->string('id_imaging_study')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('satusehat_logs')) {
            Schema::create('satusehat_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kunjungan_id')->nullable()->index();
                $table->string('kodekunjungan')->nullable()->index();
                $table->string('resource_type')->index();
                $table->string('local_table')->nullable();
                $table->unsignedBigInteger('local_id')->nullable();
                $table->string('satusehat_id')->nullable()->index();
                $table->string('method')->default('POST');
                $table->string('status')->default('pending'); // pending, success, failed
                $table->longText('request_payload')->nullable();
                $table->longText('response_payload')->nullable();
                $table->text('error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('satusehat_logs');
        Schema::dropIfExists('penunjang_orders');
        Schema::dropIfExists('kunjungan_lokasi_histories');
        Schema::dropIfExists('kunjungan_diagnosas');
    }
};
