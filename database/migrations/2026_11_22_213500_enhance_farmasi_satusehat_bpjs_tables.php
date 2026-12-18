<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_obats', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_obats', 'jenis_resep')) {
                $table->string('jenis_resep')->default('Non Racikan')->after('status');
            }
            if (!Schema::hasColumn('resep_obats', 'iterasi')) {
                $table->integer('iterasi')->default(0)->after('jenis_resep');
            }
            if (!Schema::hasColumn('resep_obats', 'catatan_resep')) {
                $table->text('catatan_resep')->nullable()->after('iterasi');
            }
        });

        Schema::table('resep_obat_details', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_obat_details', 'kode_kfa')) {
                $table->string('kode_kfa')->nullable()->after('obat_id');
            }
            if (!Schema::hasColumn('resep_obat_details', 'rute_kode')) {
                $table->string('rute_kode')->nullable()->after('waktu');
            }
            if (!Schema::hasColumn('resep_obat_details', 'dosis_nilai')) {
                $table->string('dosis_nilai')->nullable()->after('rute_kode');
            }
            if (!Schema::hasColumn('resep_obat_details', 'dosis_unit')) {
                $table->string('dosis_unit')->nullable()->after('dosis_nilai');
            }
            if (!Schema::hasColumn('resep_obat_details', 'is_racikan')) {
                $table->boolean('is_racikan')->default(false)->after('klasifikasi');
            }
            if (!Schema::hasColumn('resep_obat_details', 'kelompok_racikan')) {
                $table->string('kelompok_racikan')->nullable()->after('is_racikan');
            }
            if (!Schema::hasColumn('resep_obat_details', 'nama_racikan')) {
                $table->string('nama_racikan')->nullable()->after('kelompok_racikan');
            }
            if (!Schema::hasColumn('resep_obat_details', 'bentuk_racikan')) {
                $table->string('bentuk_racikan')->nullable()->after('nama_racikan');
            }
            if (!Schema::hasColumn('resep_obat_details', 'jumlah_racikan')) {
                $table->integer('jumlah_racikan')->nullable()->after('bentuk_racikan');
            }
        });

        Schema::table('resep_farmasis', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasis', 'jenis_resep')) {
                $table->string('jenis_resep')->default('Non Racikan')->after('status');
            }
            if (!Schema::hasColumn('resep_farmasis', 'iterasi')) {
                $table->integer('iterasi')->default(0)->after('jenis_resep');
            }
            if (!Schema::hasColumn('resep_farmasis', 'apoteker_id')) {
                $table->unsignedBigInteger('apoteker_id')->nullable()->after('pic');
            }
            if (!Schema::hasColumn('resep_farmasis', 'nama_apoteker')) {
                $table->string('nama_apoteker')->nullable()->after('apoteker_id');
            }
            if (!Schema::hasColumn('resep_farmasis', 'id_practitioner_apoteker')) {
                $table->string('id_practitioner_apoteker')->nullable()->after('nama_apoteker');
            }
            if (!Schema::hasColumn('resep_farmasis', 'waktu_terima')) {
                $table->dateTime('waktu_terima')->nullable()->after('waktu');
            }
            if (!Schema::hasColumn('resep_farmasis', 'waktu_serah')) {
                $table->dateTime('waktu_serah')->nullable()->after('waktu_terima');
            }
            if (!Schema::hasColumn('resep_farmasis', 'penerima_obat')) {
                $table->string('penerima_obat')->nullable()->after('waktu_serah');
            }
            if (!Schema::hasColumn('resep_farmasis', 'catatan_pio')) {
                $table->text('catatan_pio')->nullable()->after('penerima_obat');
            }
        });

        Schema::table('resep_farmasi_details', function (Blueprint $table) {
            if (!Schema::hasColumn('resep_farmasi_details', 'is_racikan')) {
                $table->boolean('is_racikan')->default(false)->after('klasifikasi');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'kelompok_racikan')) {
                $table->string('kelompok_racikan')->nullable()->after('is_racikan');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'nama_racikan')) {
                $table->string('nama_racikan')->nullable()->after('kelompok_racikan');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'bentuk_racikan')) {
                $table->string('bentuk_racikan')->nullable()->after('nama_racikan');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'jumlah_racikan')) {
                $table->integer('jumlah_racikan')->nullable()->after('bentuk_racikan');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'stok_obat_id')) {
                $table->unsignedBigInteger('stok_obat_id')->nullable()->after('obat_id');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'no_batch')) {
                $table->string('no_batch')->nullable()->after('stok_obat_id');
            }
            if (!Schema::hasColumn('resep_farmasi_details', 'tgl_expire')) {
                $table->date('tgl_expire')->nullable()->after('no_batch');
            }
        });

        Schema::table('stok_obats', function (Blueprint $table) {
            if (!Schema::hasColumn('stok_obats', 'no_batch')) {
                $table->string('no_batch')->nullable()->after('kode');
            }
            if (!Schema::hasColumn('stok_obats', 'depo')) {
                $table->string('depo')->default('FARMASI UTAMA')->after('nama');
            }
            if (!Schema::hasColumn('stok_obats', 'jenis_transaksi')) {
                $table->string('jenis_transaksi')->default('MASUK')->after('depo'); // MASUK, OPNAME, RETUR
            }
            if (!Schema::hasColumn('stok_obats', 'pemesanan_obat_id')) {
                $table->unsignedBigInteger('pemesanan_obat_id')->nullable()->after('obat_id');
            }
        });

        if (!Schema::hasTable('stok_opname_obats')) {
            Schema::create('stok_opname_obats', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->unsignedBigInteger('obat_id')->index();
                $table->string('nama_obat');
                $table->string('satuan')->nullable();
                $table->string('depo')->default('FARMASI UTAMA');
                $table->date('tgl_opname')->index();
                $table->string('no_batch')->nullable();
                $table->date('tgl_expire')->nullable();
                $table->integer('stok_sistem')->default(0);
                $table->integer('stok_fisik')->default(0);
                $table->integer('selisih')->default(0);
                $table->double('harga_satuan')->default(0);
                $table->double('nilai_selisih')->default(0);
                $table->string('alasan')->nullable();
                $table->text('keterangan')->nullable();
                $table->unsignedBigInteger('stok_obat_id')->nullable();
                $table->string('status')->default('FINAL');
                $table->string('user')->nullable();
                $table->string('pic')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_opname_obats');

        $drops = [
            'resep_obats' => ['jenis_resep', 'iterasi', 'catatan_resep'],
            'resep_obat_details' => [
                'kode_kfa', 'rute_kode', 'dosis_nilai', 'dosis_unit',
                'is_racikan', 'kelompok_racikan', 'nama_racikan', 'bentuk_racikan', 'jumlah_racikan',
            ],
            'resep_farmasis' => [
                'jenis_resep', 'iterasi', 'apoteker_id', 'nama_apoteker', 'id_practitioner_apoteker',
                'waktu_terima', 'waktu_serah', 'penerima_obat', 'catatan_pio',
            ],
            'resep_farmasi_details' => [
                'is_racikan', 'kelompok_racikan', 'nama_racikan', 'bentuk_racikan', 'jumlah_racikan',
                'stok_obat_id', 'no_batch', 'tgl_expire',
            ],
            'stok_obats' => ['no_batch', 'depo', 'jenis_transaksi', 'pemesanan_obat_id'],
        ];

        foreach ($drops as $tableName => $cols) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $cols) {
                foreach ($cols as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
