<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('keuangan_akuns')) {
            Schema::create('keuangan_akuns', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 30)->unique();
                $table->string('nama', 150);
                $table->enum('tipe', ['aset', 'kewajiban', 'ekuitas', 'pendapatan', 'beban'])->index();
                $table->string('kategori', 80)->nullable();
                $table->decimal('saldo_awal', 15, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->text('keterangan')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            $now = now();
            DB::table('keuangan_akuns')->insert([
                ['kode' => '1-101', 'nama' => 'Kas Tunai Kasir', 'tipe' => 'aset', 'kategori' => 'Kas & Bank', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Kas penerimaan tunai kasir harian', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '1-102', 'nama' => 'Bank / QRIS / Transfer', 'tipe' => 'aset', 'kategori' => 'Kas & Bank', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Rekening bank operasional, QRIS & EDC', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '1-201', 'nama' => 'Piutang Klaim BPJS Kesehatan', 'tipe' => 'aset', 'kategori' => 'Piutang', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Tagihan klaim JKN/BPJS yang belum cair', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '1-202', 'nama' => 'Piutang Pasien Umum & Asuransi', 'tipe' => 'aset', 'kategori' => 'Piutang', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Tagihan pasien/asuransi swasta belum lunas', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '2-101', 'nama' => 'Hutang Supplier Obat & BMHP', 'tipe' => 'kewajiban', 'kategori' => 'Hutang Usaha', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Kewajiban pembelian obat/alkes ke distributor', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '3-101', 'nama' => 'Modal / Ekuitas Klinik', 'tipe' => 'ekuitas', 'kategori' => 'Modal', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Ekuitas operasional fasilitas kesehatan', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '4-101', 'nama' => 'Pendapatan Layanan Rawat Jalan', 'tipe' => 'pendapatan', 'kategori' => 'Pendapatan Medis', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pendapatan poliklinik rawat jalan', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '4-102', 'nama' => 'Pendapatan Layanan IGD', 'tipe' => 'pendapatan', 'kategori' => 'Pendapatan Medis', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pendapatan instalasi gawat darurat', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '4-103', 'nama' => 'Pendapatan Layanan Rawat Inap', 'tipe' => 'pendapatan', 'kategori' => 'Pendapatan Medis', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pendapatan perawatan & akomodasi rawat inap', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '4-104', 'nama' => 'Pendapatan Farmasi & Penjualan Obat', 'tipe' => 'pendapatan', 'kategori' => 'Pendapatan Farmasi', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pendapatan resep & penjualan obat apotek', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '4-201', 'nama' => 'Pendapatan Lain-Lain', 'tipe' => 'pendapatan', 'kategori' => 'Pendapatan Non-Medis', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pendapatan di luar layanan medis utama', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '5-101', 'nama' => 'Beban Gaji, Tunjangan & Jasa Medis', 'tipe' => 'beban', 'kategori' => 'Beban SDM', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Payroll pegawai, dokter, perawat & apoteker', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '5-102', 'nama' => 'Beban Pengadaan Obat & BMHP', 'tipe' => 'beban', 'kategori' => 'Beban Farmasi', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Pembelian stok obat, reagen & alkes habis pakai', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '5-103', 'nama' => 'Beban Operasional, Listrik & Utilitas', 'tipe' => 'beban', 'kategori' => 'Beban Operasional', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Listrik, air, internet, ATK, kebersihan & perawatan', 'created_at' => $now, 'updated_at' => $now],
                ['kode' => '5-104', 'nama' => 'Beban Pemeliharaan Alkes & Gedung', 'tipe' => 'beban', 'kategori' => 'Beban Operasional', 'saldo_awal' => 0, 'is_active' => true, 'keterangan' => 'Kalibrasi alat medis & perbaikan sarana prasarana', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (!Schema::hasTable('keuangan_pembayarans')) {
            Schema::create('keuangan_pembayarans', function (Blueprint $table) {
                $table->id();
                $table->string('no_kwitansi', 50)->unique();
                $table->dateTime('tanggal_bayar')->index();
                $table->string('sumber', 20)->default('rajal')->index(); // rajal, igd, ranap, apotek
                $table->unsignedBigInteger('kunjungan_id')->nullable()->index();
                $table->string('kode_kunjungan', 80)->nullable()->index();
                $table->unsignedBigInteger('resep_farmasi_id')->nullable()->index();
                $table->string('norm', 50)->nullable()->index();
                $table->string('nama_pasien', 150);
                $table->string('jaminan_kode', 50)->nullable();
                $table->string('nama_jaminan', 120)->nullable();
                $table->string('unit_nama', 120)->nullable();
                $table->decimal('total_layanan', 15, 2)->default(0);
                $table->decimal('total_farmasi', 15, 2)->default(0);
                $table->decimal('diskon', 15, 2)->default(0);
                $table->decimal('total_tagihan', 15, 2)->default(0);
                $table->decimal('jumlah_bayar', 15, 2)->default(0);
                $table->decimal('kembalian', 15, 2)->default(0);
                $table->decimal('sisa_piutang', 15, 2)->default(0);
                $table->string('metode_bayar', 30)->default('TUNAI')->index(); // TUNAI, QRIS, TRANSFER, DEBIT, BPJS, ASURANSI, PIUTANG
                $table->string('status', 20)->default('LUNAS')->index(); // LUNAS, SEBAGIAN, PIUTANG, BATAL
                $table->string('no_referensi', 100)->nullable();
                $table->text('catatan')->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('keuangan_transaksis')) {
            Schema::create('keuangan_transaksis', function (Blueprint $table) {
                $table->id();
                $table->string('no_bukti', 50)->unique();
                $table->date('tanggal')->index();
                $table->enum('jenis', ['PEMASUKAN', 'PENGELUARAN', 'JURNAL'])->index();
                $table->unsignedBigInteger('akun_id')->index();
                $table->unsignedBigInteger('akun_lawan_id')->nullable()->index();
                $table->string('kategori', 100)->nullable();
                $table->string('deskripsi', 255);
                $table->string('pihak_terkait', 150)->nullable();
                $table->string('referensi_type', 60)->nullable();
                $table->unsignedBigInteger('referensi_id')->nullable();
                $table->string('metode_bayar', 30)->default('TUNAI');
                $table->decimal('nominal', 15, 2)->default(0);
                $table->string('status', 20)->default('POSTED')->index(); // POSTED, DRAFT, BATAL
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('keuangan_payrolls')) {
            Schema::create('keuangan_payrolls', function (Blueprint $table) {
                $table->id();
                $table->string('no_slip', 50)->unique();
                $table->string('periode', 7)->index(); // YYYY-MM
                $table->unsignedBigInteger('pegawai_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('nama_pegawai', 150);
                $table->string('jabatan', 80)->nullable();
                $table->string('departemen', 100)->nullable();
                $table->unsignedSmallInteger('hari_hadir')->default(0);
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->decimal('tunjangan', 15, 2)->default(0);
                $table->decimal('jasa_medis', 15, 2)->default(0);
                $table->decimal('lembur_insentif', 15, 2)->default(0);
                $table->decimal('potongan_bpjs', 15, 2)->default(0);
                $table->decimal('potongan_pajak', 15, 2)->default(0);
                $table->decimal('potongan_lain', 15, 2)->default(0);
                $table->decimal('total_terima', 15, 2)->default(0);
                $table->string('status', 20)->default('DRAFT')->index(); // DRAFT, DISETUJUI, DIBAYAR
                $table->date('tanggal_bayar')->nullable();
                $table->text('catatan')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['periode', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_payrolls');
        Schema::dropIfExists('keuangan_transaksis');
        Schema::dropIfExists('keuangan_pembayarans');
        Schema::dropIfExists('keuangan_akuns');
    }
};
