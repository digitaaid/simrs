<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('telaah_reseps')) {
            Schema::create('telaah_reseps', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('resep_obat_id')->nullable()->index();
                $table->unsignedBigInteger('kunjungan_id')->nullable()->index();
                $table->string('kode_resep', 100)->nullable()->index();
                $table->string('norm', 50)->nullable()->index();

                // Telaah Administratif
                $table->boolean('adm_kejelasan_tulisan')->default(true);
                $table->boolean('adm_identitas_pasien')->default(true);
                $table->boolean('adm_identitas_dokter')->default(true);
                $table->boolean('adm_tanggal_resep')->default(true);

                // Telaah Farmasetik
                $table->boolean('far_bentuk_sediaan')->default(true);
                $table->boolean('far_kekuatan_dosis')->default(true);
                $table->boolean('far_jumlah_obat')->default(true);
                $table->boolean('far_stabilitas_kompatibilitas')->default(true);

                // Telaah Klinis
                $table->boolean('kli_tepat_indikasi')->default(true);
                $table->boolean('kli_tepat_dosis')->default(true);
                $table->boolean('kli_aturan_penggunaan')->default(true);
                $table->boolean('kli_duplikasi_obat')->default(true);
                $table->boolean('kli_alergi_obat')->default(true);
                $table->boolean('kli_interaksi_obat')->default(true);
                $table->boolean('kli_kontraindikasi')->default(true);

                $table->string('status_telaah', 30)->default('Sesuai')->index();
                $table->text('catatan_telaah')->nullable();

                // PIO / Konseling
                $table->boolean('pio_diberikan')->default(false);
                $table->string('pio_materi', 255)->nullable();
                $table->text('pio_catatan')->nullable();
                $table->string('penerima_obat', 150)->nullable();

                $table->string('apoteker', 150)->nullable();
                $table->string('pic', 150)->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('meso_reports')) {
            Schema::create('meso_reports', function (Blueprint $table): void {
                $table->id();
                $table->string('kode_meso', 80)->unique();
                $table->unsignedBigInteger('kunjungan_id')->nullable()->index();
                $table->unsignedBigInteger('resep_obat_id')->nullable()->index();
                $table->unsignedBigInteger('obat_id')->nullable()->index();
                $table->string('nama_obat', 255);
                $table->string('norm', 50)->nullable()->index();
                $table->string('nama_pasien', 255);
                $table->date('tanggal_kejadian')->index();
                $table->text('gejala_reaksi');
                $table->string('tingkat_keparahan', 30)->default('Ringan')->index();
                $table->text('tindakan_diambil')->nullable();
                $table->string('outcome', 50)->default('Membaik');
                $table->string('pelapor', 150)->nullable();
                $table->string('apoteker', 150)->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('meso_reports');
        Schema::dropIfExists('telaah_reseps');
    }
};
