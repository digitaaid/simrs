<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            if (!Schema::hasColumn('pasiens', 'jam_lahir')) {
                $table->time('jam_lahir')->nullable()->after('tgl_lahir');
            }
        });

        Schema::table('perawats', function (Blueprint $table) {
            if (!Schema::hasColumn('perawats', 'idpractitioner')) {
                $table->string('idpractitioner')->nullable()->after('user_id');
            }
        });

        Schema::table('units', function (Blueprint $table) {
            if (!Schema::hasColumn('units', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('units', 'satusehat_location_type')) {
                $table->string('satusehat_location_type')->nullable()->after('idlocation');
            }
        });

        Schema::table('obats', function (Blueprint $table) {
            if (!Schema::hasColumn('obats', 'kode_kfa')) {
                $table->string('kode_kfa')->nullable()->after('barcode');
            }
            if (!Schema::hasColumn('obats', 'nama_kfa')) {
                $table->string('nama_kfa')->nullable()->after('kode_kfa');
            }
            if (!Schema::hasColumn('obats', 'bentuk_sediaan_kode')) {
                $table->string('bentuk_sediaan_kode')->nullable()->after('nama_kfa');
            }
            if (!Schema::hasColumn('obats', 'bentuk_sediaan_nama')) {
                $table->string('bentuk_sediaan_nama')->nullable()->after('bentuk_sediaan_kode');
            }
            if (!Schema::hasColumn('obats', 'rute_kode')) {
                $table->string('rute_kode')->nullable()->after('bentuk_sediaan_nama');
            }
            if (!Schema::hasColumn('obats', 'rute_nama')) {
                $table->string('rute_nama')->nullable()->after('rute_kode');
            }
        });

        Schema::table('tindakans', function (Blueprint $table) {
            if (!Schema::hasColumn('tindakans', 'kode_icd9')) {
                $table->string('kode_icd9')->nullable()->after('klasifikasi');
            }
            if (!Schema::hasColumn('tindakans', 'nama_icd9')) {
                $table->string('nama_icd9')->nullable()->after('kode_icd9');
            }
            if (!Schema::hasColumn('tindakans', 'kode_snomed')) {
                $table->string('kode_snomed')->nullable()->after('nama_icd9');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            if (Schema::hasColumn('pasiens', 'jam_lahir')) {
                $table->dropColumn('jam_lahir');
            }
        });

        Schema::table('perawats', function (Blueprint $table) {
            if (Schema::hasColumn('perawats', 'idpractitioner')) {
                $table->dropColumn('idpractitioner');
            }
        });

        Schema::table('units', function (Blueprint $table) {
            foreach (['parent_id', 'satusehat_location_type'] as $col) {
                if (Schema::hasColumn('units', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('obats', function (Blueprint $table) {
            foreach (['kode_kfa', 'nama_kfa', 'bentuk_sediaan_kode', 'bentuk_sediaan_nama', 'rute_kode', 'rute_nama'] as $col) {
                if (Schema::hasColumn('obats', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('tindakans', function (Blueprint $table) {
            foreach (['kode_icd9', 'nama_icd9', 'kode_snomed'] as $col) {
                if (Schema::hasColumn('tindakans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
