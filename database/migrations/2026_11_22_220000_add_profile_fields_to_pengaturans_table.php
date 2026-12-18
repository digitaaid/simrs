<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaturans', 'badan_hukum')) {
                $table->string('badan_hukum')->nullable()->after('nama_panjang');
            }
            if (! Schema::hasColumn('pengaturans', 'kode_faskes')) {
                $table->string('kode_faskes', 50)->nullable()->after('badan_hukum');
            }
            if (! Schema::hasColumn('pengaturans', 'no_izin_sarana')) {
                $table->string('no_izin_sarana', 100)->nullable()->after('kode_faskes');
            }
            if (! Schema::hasColumn('pengaturans', 'tagline')) {
                $table->string('tagline')->nullable()->after('no_izin_sarana');
            }
            if (! Schema::hasColumn('pengaturans', 'alamat')) {
                $table->text('alamat')->nullable()->after('tagline');
            }
            if (! Schema::hasColumn('pengaturans', 'alamat_baris_2')) {
                $table->string('alamat_baris_2')->nullable()->after('alamat');
            }
            if (! Schema::hasColumn('pengaturans', 'kota')) {
                $table->string('kota', 100)->nullable()->after('alamat_baris_2');
            }
            if (! Schema::hasColumn('pengaturans', 'telepon')) {
                $table->string('telepon', 50)->nullable()->after('kota');
            }
            if (! Schema::hasColumn('pengaturans', 'whatsapp')) {
                $table->string('whatsapp', 50)->nullable()->after('telepon');
            }
            if (! Schema::hasColumn('pengaturans', 'email')) {
                $table->string('email')->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('pengaturans', 'website')) {
                $table->string('website')->nullable()->after('email');
            }
            if (! Schema::hasColumn('pengaturans', 'kop_baris_kontak')) {
                $table->string('kop_baris_kontak')->nullable()->after('website');
            }
            if (! Schema::hasColumn('pengaturans', 'logo_kop')) {
                $table->string('logo_kop')->nullable()->after('logo_karcis');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            $columns = [
                'badan_hukum',
                'kode_faskes',
                'no_izin_sarana',
                'tagline',
                'alamat',
                'alamat_baris_2',
                'kota',
                'telepon',
                'whatsapp',
                'email',
                'website',
                'kop_baris_kontak',
                'logo_kop',
            ];
            $existing = array_filter($columns, fn (string $col) => Schema::hasColumn('pengaturans', $col));
            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
