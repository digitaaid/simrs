<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kasir_shifts')) {
            Schema::create('kasir_shifts', function (Blueprint $table) {
                $table->id();
                $table->string('kode_shift', 50)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('nama_kasir', 150);
                $table->enum('status', ['OPEN', 'CLOSED'])->default('OPEN')->index();
                $table->dateTime('waktu_buka')->index();
                $table->dateTime('waktu_tutup')->nullable()->index();
                $table->decimal('modal_awal', 15, 2)->default(0);
                $table->text('catatan_buka')->nullable();
                $table->text('catatan_tutup')->nullable();
                $table->unsignedBigInteger('closed_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('kasir_laporans')) {
            Schema::create('kasir_laporans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_laporan', 50)->unique();
                $table->unsignedBigInteger('kasir_shift_id')->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('nama_kasir', 150);
                $table->dateTime('waktu_buka');
                $table->dateTime('waktu_tutup');
                $table->decimal('modal_awal', 15, 2)->default(0);
                $table->unsignedInteger('jumlah_transaksi')->default(0);
                $table->unsignedInteger('jumlah_rajal')->default(0);
                $table->unsignedInteger('jumlah_ranap')->default(0);
                $table->unsignedInteger('jumlah_igd')->default(0);
                $table->decimal('total_layanan', 15, 2)->default(0);
                $table->decimal('total_farmasi', 15, 2)->default(0);
                $table->decimal('total_diskon', 15, 2)->default(0);
                $table->decimal('total_tagihan', 15, 2)->default(0);
                $table->decimal('total_tunai', 15, 2)->default(0);
                $table->decimal('total_non_tunai', 15, 2)->default(0);
                $table->decimal('total_bpjs', 15, 2)->default(0);
                $table->decimal('total_asuransi_piutang', 15, 2)->default(0);
                $table->decimal('total_penerimaan', 15, 2)->default(0);
                $table->decimal('saldo_sistem', 15, 2)->default(0);
                $table->decimal('saldo_aktual_kas', 15, 2)->default(0);
                $table->decimal('selisih_kas', 15, 2)->default(0);
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('kunjungans') && !Schema::hasColumn('kunjungans', 'kasir_shift_id')) {
            Schema::table('kunjungans', function (Blueprint $table) {
                $table->unsignedBigInteger('kasir_shift_id')->nullable()->after('user4')->index();
            });
        }

        if (Schema::hasTable('keuangan_pembayarans') && !Schema::hasColumn('keuangan_pembayarans', 'kasir_shift_id')) {
            Schema::table('keuangan_pembayarans', function (Blueprint $table) {
                $table->unsignedBigInteger('kasir_shift_id')->nullable()->after('resep_farmasi_id')->index();
            });
        }

        if (Schema::hasTable('kunjungans') && !Schema::hasColumn('kunjungans', 'kasir_shift_id')) {
            Schema::table('kunjungans', function (Blueprint $table) {
                $table->unsignedBigInteger('kasir_shift_id')->nullable()->after('user4')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kunjungans') && Schema::hasColumn('kunjungans', 'kasir_shift_id')) {
            Schema::table('kunjungans', function (Blueprint $table) {
                $table->dropIndex(['kasir_shift_id']);
                $table->dropColumn('kasir_shift_id');
            });
        }

        if (Schema::hasTable('keuangan_pembayarans') && Schema::hasColumn('keuangan_pembayarans', 'kasir_shift_id')) {
            Schema::table('keuangan_pembayarans', function (Blueprint $table) {
                $table->dropIndex(['kasir_shift_id']);
                $table->dropColumn('kasir_shift_id');
            });
        }

        if (Schema::hasTable('kunjungans') && Schema::hasColumn('kunjungans', 'kasir_shift_id')) {
            Schema::table('kunjungans', function (Blueprint $table) {
                $table->dropIndex(['kasir_shift_id']);
                $table->dropColumn('kasir_shift_id');
            });
        }

        Schema::dropIfExists('kasir_laporans');
        Schema::dropIfExists('kasir_shifts');
    }
};
