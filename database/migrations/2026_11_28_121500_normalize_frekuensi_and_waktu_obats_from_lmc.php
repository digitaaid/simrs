<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Normalisasi data frekuensi (dosis) dan waktu (cara pakai) dari sistem kliniklmc lama
     * serta melengkapi master frekuensi_obats dan waktu_obats.
     */
    public function up(): void
    {
        $frekuensiMap = [
            'qod' => '1x1',
            'dod' => '1x2',
            'bid' => '2x1',
            'tid' => '3x1',
            'qid' => '4x1',
            '100' => '1-0-0',
            '101' => '1-0-1',
            '201' => '2-0-1',
            '202' => '2-0-2',
            '303' => '3-0-3',
            'prn' => 'Sesuai Kebutuhan',
            'q3h' => 'Setiap 3 Jam',
            'q4h' => 'Setiap 4 Jam',
            '1x1' => '1x1',
            '3x1' => '3x1',
        ];

        $waktuMap = [
            'pc' => 'Setelah Makan',
            'ac' => 'Sebelum Makan',
            'hs' => 'Sebelum Tidur',
            'int' => 'Diantara Waktu Makan',
            'sesudah makan' => 'Setelah Makan',
            'setelah makan' => 'Setelah Makan',
            'sebelum makan' => 'Sebelum Makan',
            'sebelum tidur' => 'Sebelum Tidur',
        ];

        $detailTables = [
            'resep_obat_details',
            'resep_farmasi_details',
            'riwayat_obat_details',
        ];

        DB::transaction(function () use ($frekuensiMap, $waktuMap, $detailTables): void {
            foreach ($detailTables as $table) {
                if (! Schema::hasTable($table)) {
                    continue;
                }

                if (Schema::hasColumn($table, 'frekuensi')) {
                    foreach ($frekuensiMap as $old => $new) {
                        DB::table($table)
                            ->whereRaw('LOWER(TRIM(frekuensi)) = ?', [(string) $old])
                            ->update(['frekuensi' => $new]);
                    }
                }

                if (Schema::hasColumn($table, 'waktu')) {
                    foreach ($waktuMap as $old => $new) {
                        DB::table($table)
                            ->whereRaw('LOWER(TRIM(waktu)) = ?', [$old])
                            ->update(['waktu' => $new]);
                    }

                    // Bersihkan nilai placeholder default dari select lama kliniklmc
                    DB::table($table)
                        ->whereRaw('LOWER(TRIM(waktu)) = ?', ['waktu obat'])
                        ->update(['waktu' => null]);
                }
            }

            if (Schema::hasTable('frekuensi_obats')) {
                DB::table('frekuensi_obats')
                    ->whereRaw('LOWER(TRIM(nama)) = ?', ['1x1'])
                    ->update(['nama' => '1x1']);

                DB::table('frekuensi_obats')
                    ->whereRaw('LOWER(TRIM(nama)) = ?', ['3x1'])
                    ->update(['nama' => '3x1']);

                $defaultFrekuensi = [
                    '1x1',
                    '1x2',
                    '2x1',
                    '3x1',
                    '4x1',
                    '1-0-0',
                    '1-0-1',
                    '2-0-1',
                    '2-0-2',
                    '3-0-3',
                ];

                foreach ($defaultFrekuensi as $nama) {
                    $exists = DB::table('frekuensi_obats')
                        ->whereRaw('LOWER(TRIM(nama)) = ?', [strtolower($nama)])
                        ->exists();

                    if (! $exists) {
                        DB::table('frekuensi_obats')->insert([
                            'nama' => $nama,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            if (Schema::hasTable('waktu_obats')) {
                DB::table('waktu_obats')
                    ->whereRaw('LOWER(TRIM(nama)) = ?', ['sesudah makan'])
                    ->update(['nama' => 'Setelah Makan']);

                $defaultWaktu = [
                    'Setelah Makan',
                    'Sebelum Makan',
                    'Sebelum Tidur',
                ];

                foreach ($defaultWaktu as $nama) {
                    $exists = DB::table('waktu_obats')
                        ->whereRaw('LOWER(TRIM(nama)) = ?', [strtolower($nama)])
                        ->exists();

                    if (! $exists) {
                        DB::table('waktu_obats')->insert([
                            'nama' => $nama,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        });

        Cache::forget('modal_dokter_rajal:frekuensi_obats');
        Cache::forget('modal_dokter_rajal:waktu_obats');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data normalisasi tidak dikembalikan ke kode singkatan lama.
    }
};
