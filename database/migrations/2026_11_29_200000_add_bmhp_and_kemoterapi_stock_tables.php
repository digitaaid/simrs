<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            if (! Schema::hasColumn('layanans', 'obat_id')) {
                $table->unsignedBigInteger('obat_id')->nullable()->after('tarif_id')->index();
            }
            if (! Schema::hasColumn('layanans', 'stok_obat_id')) {
                $table->unsignedBigInteger('stok_obat_id')->nullable()->after('obat_id');
            }
            if (! Schema::hasColumn('layanans', 'depo')) {
                $table->string('depo', 50)->nullable()->after('stok_obat_id');
            }
        });

        Schema::table('resep_kemoterapis', function (Blueprint $table) {
            if (! Schema::hasColumn('resep_kemoterapis', 'stok_dipotong_at')) {
                $table->timestamp('stok_dipotong_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('resep_kemoterapis', 'apoteker')) {
                $table->string('apoteker')->nullable()->after('stok_dipotong_at');
            }
        });

        if (! Schema::hasTable('resep_kemoterapi_details')) {
            Schema::create('resep_kemoterapi_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('resep_kemoterapi_id')->index();
                $table->unsignedBigInteger('obat_id')->index();
                $table->string('nama');
                $table->string('satuan', 50)->nullable();
                $table->integer('jumlah')->default(1);
                $table->decimal('harga', 15, 2)->default(0);
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->string('depo', 50)->default('FARMASI UTAMA');
                $table->unsignedBigInteger('stok_obat_id')->nullable();
                $table->string('no_batch', 100)->nullable();
                $table->date('tgl_expire')->nullable();
                $table->string('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_kemoterapi_details');

        Schema::table('resep_kemoterapis', function (Blueprint $table) {
            foreach (['stok_dipotong_at', 'apoteker'] as $col) {
                if (Schema::hasColumn('resep_kemoterapis', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('layanans', function (Blueprint $table) {
            foreach (['obat_id', 'stok_obat_id', 'depo'] as $col) {
                if (Schema::hasColumn('layanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
