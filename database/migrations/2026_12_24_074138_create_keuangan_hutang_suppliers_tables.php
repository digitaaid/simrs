<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keuangan_hutang_suppliers')) {
            Schema::create('keuangan_hutang_suppliers', function (Blueprint $table): void {
                $table->id();
                $table->string('no_hutang', 50)->unique();
                $table->unsignedBigInteger('supplier_id')->nullable()->index();
                $table->string('nama_supplier', 150);
                $table->string('no_faktur', 100)->nullable()->index();
                $table->date('tanggal_faktur')->index();
                $table->date('tanggal_jatuh_tempo')->nullable()->index();
                $table->decimal('total_hutang', 15, 2)->default(0);
                $table->decimal('total_dibayar', 15, 2)->default(0);
                $table->decimal('sisa_hutang', 15, 2)->default(0);
                $table->enum('status', ['BELUM_LUNAS', 'SEBAGIAN', 'LUNAS', 'BATAL'])->default('BELUM_LUNAS')->index();
                $table->text('keterangan')->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('keuangan_hutang_pembayarans')) {
            Schema::create('keuangan_hutang_pembayarans', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('hutang_supplier_id')
                    ->constrained('keuangan_hutang_suppliers')
                    ->cascadeOnDelete();
                $table->string('no_bukti', 50)->unique();
                $table->date('tanggal_bayar')->index();
                $table->decimal('nominal', 15, 2)->default(0);
                $table->string('metode_bayar', 30)->default('TRANSFER');
                $table->string('no_referensi', 100)->nullable();
                $table->text('catatan')->nullable();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('pic', 120)->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_hutang_pembayarans');
        Schema::dropIfExists('keuangan_hutang_suppliers');
    }
};
