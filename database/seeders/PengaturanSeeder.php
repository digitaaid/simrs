<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        if (Pengaturan::query()->exists()) {
            return;
        }

        Pengaturan::create([
            'nama' => config('app.name', 'Klinik SIMRS'),
            'nama_panjang' => config('app.name', 'Klinik SIMRS'),
            'tagline' => 'Layanan Kesehatan Terpadu',
            'alamat' => 'Alamat Klinik Baris 1',
            'alamat_baris_2' => 'Kecamatan, Kabupaten/Kota, Provinsi, Kode Pos',
            'kota' => 'Kota',
            'telepon' => '-',
            'whatsapp' => '-',
            'email' => '-',
            'website' => '-',
            'anjungan_color' => 'green',
        ]);
    }
}
