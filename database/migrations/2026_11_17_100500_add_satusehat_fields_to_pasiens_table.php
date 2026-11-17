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
        Schema::table('pasiens', function (Blueprint $table) {
            if (!Schema::hasColumn('pasiens', 'jenis_identitas')) {
                $table->string('jenis_identitas')->default('NIK')->after('nik');
            }
            if (!Schema::hasColumn('pasiens', 'no_paspor')) {
                $table->string('no_paspor')->nullable()->after('jenis_identitas');
            }
            if (!Schema::hasColumn('pasiens', 'nik_ibu')) {
                $table->string('nik_ibu')->nullable()->after('no_paspor');
            }
            if (!Schema::hasColumn('pasiens', 'no_telp_rumah')) {
                $table->string('no_telp_rumah')->nullable()->after('nohp');
            }
            if (!Schema::hasColumn('pasiens', 'email')) {
                $table->string('email')->nullable()->after('no_telp_rumah');
            }
            if (!Schema::hasColumn('pasiens', 'bahasa')) {
                $table->string('bahasa')->default('id-ID')->after('gender');
            }
            if (!Schema::hasColumn('pasiens', 'status_pernikahan')) {
                $table->string('status_pernikahan')->nullable()->after('bahasa');
            }
            if (!Schema::hasColumn('pasiens', 'multiple_birth')) {
                $table->integer('multiple_birth')->default(0)->after('tgl_lahir');
            }
            if (!Schema::hasColumn('pasiens', 'rt')) {
                $table->string('rt', 10)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('pasiens', 'rw')) {
                $table->string('rw', 10)->nullable()->after('rt');
            }
            if (!Schema::hasColumn('pasiens', 'kode_pos')) {
                $table->string('kode_pos', 10)->nullable()->after('rw');
            }
            if (!Schema::hasColumn('pasiens', 'negara')) {
                $table->string('negara', 5)->default('ID')->after('kode_pos');
            }
            if (!Schema::hasColumn('pasiens', 'nama_ibu_kandung')) {
                $table->string('nama_ibu_kandung')->nullable()->after('negara');
            }
            if (!Schema::hasColumn('pasiens', 'nama_kontak')) {
                $table->string('nama_kontak')->nullable()->after('nama_ibu_kandung');
            }
            if (!Schema::hasColumn('pasiens', 'no_hp_kontak')) {
                $table->string('no_hp_kontak')->nullable()->after('nama_kontak');
            }
            if (!Schema::hasColumn('pasiens', 'hubungan_kontak')) {
                $table->string('hubungan_kontak')->nullable()->default('C')->after('no_hp_kontak');
            }
            if (!Schema::hasColumn('pasiens', 'is_meninggal')) {
                $table->boolean('is_meninggal')->default(false)->after('status');
            }
            if (!Schema::hasColumn('pasiens', 'tgl_meninggal')) {
                $table->dateTime('tgl_meninggal')->nullable()->after('is_meninggal');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'jenis_identitas',
            'no_paspor',
            'nik_ibu',
            'no_telp_rumah',
            'email',
            'bahasa',
            'status_pernikahan',
            'multiple_birth',
            'rt',
            'rw',
            'kode_pos',
            'negara',
            'nama_ibu_kandung',
            'nama_kontak',
            'no_hp_kontak',
            'hubungan_kontak',
            'is_meninggal',
            'tgl_meninggal',
        ];

        Schema::table('pasiens', function (Blueprint $table) use ($columns) {
            foreach ($columns as $col) {
                if (Schema::hasColumn('pasiens', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
