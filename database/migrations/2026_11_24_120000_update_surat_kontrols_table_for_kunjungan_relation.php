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
        Schema::table('surat_kontrols', function (Blueprint $table) {
            $table->unsignedBigInteger('kunjungan_id')->nullable()->after('id')->index();
            $table->unsignedBigInteger('antrian_id')->nullable()->after('kunjungan_id')->index();
            $table->string('status', 30)->default('dibuat')->after('antrian_id')->index();
            $table->text('alasan_tidak_kontrol')->nullable()->after('status');
            $table->unsignedBigInteger('user_id')->nullable()->after('user')->index();
            $table->softDeletes();

            $table->string('noSuratKontrol')->nullable()->change();
            $table->string('noSepAsalKontrol')->nullable()->change();
            $table->date('tglRencanaKontrol')->nullable()->change();
            $table->date('tglTerbitKontrol')->nullable()->change();
            $table->string('nomorkartu')->nullable()->change();
            $table->string('poliKontrol')->nullable()->change();
            $table->string('kodeDokter')->nullable()->change();
            $table->string('user')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_kontrols', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'kunjungan_id',
                'antrian_id',
                'status',
                'alasan_tidak_kontrol',
                'user_id',
            ]);
        });
    }
};
