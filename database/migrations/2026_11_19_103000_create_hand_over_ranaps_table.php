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
        Schema::create('hand_over_ranaps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kunjungan_id')->index();
            $table->string('kodekunjungan')->index();
            $table->string('norm')->nullable();
            $table->dateTime('waktu_serah_terima');
            $table->text('hal_kritikal')->nullable();
            $table->string('yang_menyerahkan')->nullable();
            $table->string('yang_menerima')->nullable();
            $table->string('mengetahui_pasien_keluarga')->nullable();
            $table->text('evaluasi')->nullable();
            $table->dateTime('evaluasi_waktu')->nullable();
            $table->string('verifikasi_karu_ppja')->nullable();
            $table->boolean('status_verifikasi')->default(false);
            $table->string('user')->nullable();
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
        Schema::dropIfExists('hand_over_ranaps');
    }
};
