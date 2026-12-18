<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            if (!Schema::hasColumn('obats', 'stok_aktual')) {
                $table->integer('stok_aktual')->default(0)->index()->after('stok_minimum');
            }
        });

        Schema::table('stok_obats', function (Blueprint $table) {
            if (!Schema::hasColumn('stok_obats', 'sisa_stok')) {
                $table->integer('sisa_stok')->default(0)->index()->after('jumlah_satuan');
            }
        });

        if (!Schema::hasTable('kartu_stok_obats')) {
            Schema::create('kartu_stok_obats', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('obat_id')->index();
                $table->unsignedBigInteger('stok_obat_id')->nullable()->index();
                $table->string('depo')->default('FARMASI UTAMA')->index();
                $table->dateTime('tgl_transaksi')->index();
                $table->string('jenis_mutasi')->index(); // SALDO_AWAL, MASUK, KELUAR, RETUR_PASIEN, RETUR_SUPPLIER, OPNAME, KOREKSI
                $table->string('referensi_tipe')->nullable();
                $table->unsignedBigInteger('referensi_id')->nullable();
                $table->string('referensi_kode')->nullable()->index();
                $table->string('no_batch')->nullable();
                $table->date('tgl_expire')->nullable();
                $table->integer('stok_awal')->default(0);
                $table->integer('masuk')->default(0);
                $table->integer('keluar')->default(0);
                $table->integer('stok_akhir')->default(0);
                $table->text('keterangan')->nullable();
                $table->string('user')->nullable();
                $table->string('pic')->nullable();
                $table->timestamps();

                $table->index(['obat_id', 'tgl_transaksi']);
            });
        }

        // Backfill obats.stok_aktual dari histori stok_obats - resep_farmasi_details
        DB::statement("
            UPDATE obats o
            LEFT JOIN (
                SELECT obat_id, COALESCE(SUM(jumlah_satuan), 0) AS total_masuk
                FROM stok_obats
                GROUP BY obat_id
            ) s ON o.id = s.obat_id
            LEFT JOIN (
                SELECT obat_id, COALESCE(SUM(jumlah), 0) AS total_keluar
                FROM resep_farmasi_details
                WHERE deleted_at IS NULL
                GROUP BY obat_id
            ) r ON o.id = r.obat_id
            SET o.stok_aktual = COALESCE(s.total_masuk, 0) - COALESCE(r.total_keluar, 0)
        ");

        // Inisialisasi sisa_stok batch pada stok_obats
        DB::statement("
            UPDATE stok_obats
            SET sisa_stok = CASE WHEN jumlah_satuan > 0 THEN jumlah_satuan ELSE 0 END
            WHERE sisa_stok = 0
        ");

        // Catat saldo awal di kartu_stok_obats untuk setiap obat yang memiliki histori stok
        if (DB::table('kartu_stok_obats')->count() === 0) {
            $now = now();
            $obats = DB::table('obats')
                ->whereNull('deleted_at')
                ->where('stok_aktual', '!=', 0)
                ->get(['id', 'stok_aktual']);

            $chunks = [];
            foreach ($obats as $o) {
                $saldo = (int) $o->stok_aktual;
                $chunks[] = [
                    'obat_id' => $o->id,
                    'stok_obat_id' => null,
                    'depo' => 'FARMASI UTAMA',
                    'tgl_transaksi' => $now,
                    'jenis_mutasi' => 'SALDO_AWAL',
                    'referensi_tipe' => 'Migrasi',
                    'referensi_id' => null,
                    'referensi_kode' => 'INIT-' . $now->format('Ymd'),
                    'no_batch' => null,
                    'tgl_expire' => null,
                    'stok_awal' => 0,
                    'masuk' => $saldo > 0 ? $saldo : 0,
                    'keluar' => $saldo < 0 ? abs($saldo) : 0,
                    'stok_akhir' => $saldo,
                    'keterangan' => 'Inisialisasi Saldo Awal Kartu Stok dari histori transaksi',
                    'user' => '0',
                    'pic' => 'System',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($chunks, 500) as $batch) {
                DB::table('kartu_stok_obats')->insert($batch);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_stok_obats');

        Schema::table('stok_obats', function (Blueprint $table) {
            if (Schema::hasColumn('stok_obats', 'sisa_stok')) {
                $table->dropColumn('sisa_stok');
            }
        });

        Schema::table('obats', function (Blueprint $table) {
            if (Schema::hasColumn('obats', 'stok_aktual')) {
                $table->dropColumn('stok_aktual');
            }
        });
    }
};
