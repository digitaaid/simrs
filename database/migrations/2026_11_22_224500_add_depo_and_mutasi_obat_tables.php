<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['resep_obats', 'resep_farmasis', 'resep_farmasi_details'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'depo')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('depo', 30)->default('FARMASI')->index();
                });
            }
        }

        if (Schema::hasTable('stok_obats') && Schema::hasColumn('stok_obats', 'depo')) {
            DB::table('stok_obats')
                ->where(function ($q) {
                    $q->whereNull('depo')->orWhere('depo', '');
                })
                ->update(['depo' => 'FARMASI']);
        }

        if (! Schema::hasTable('mutasi_obats')) {
            Schema::create('mutasi_obats', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 50)->unique();
                $table->string('depo_asal', 30)->default('FARMASI')->index();
                $table->string('depo_tujuan', 30)->index();
                $table->dateTime('tanggal_request');
                $table->dateTime('tanggal_approve')->nullable();
                $table->string('status', 30)->default('REQUEST')->index(); // REQUEST, SELESAI, DITOLAK
                $table->text('keterangan')->nullable();
                $table->text('catatan_approval')->nullable();
                $table->unsignedBigInteger('requested_by')->nullable();
                $table->string('requested_by_name')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->string('approved_by_name')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('mutasi_obat_details')) {
            Schema::create('mutasi_obat_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mutasi_obat_id')->constrained('mutasi_obats')->cascadeOnDelete();
                $table->unsignedBigInteger('obat_id')->index();
                $table->string('nama_obat');
                $table->string('satuan', 50)->nullable();
                $table->integer('qty_request');
                $table->integer('qty_approved')->default(0);
                $table->string('no_batch', 100)->nullable();
                $table->date('tgl_expire')->nullable();
                $table->bigInteger('harga_beli')->default(0);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_obat_details');
        Schema::dropIfExists('mutasi_obats');

        foreach (['resep_farmasi_details', 'resep_farmasis', 'resep_obats'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'depo')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('depo');
                });
            }
        }
    }
};
