<?php

namespace App\Imports;

use App\Models\Pengaturan;
use App\Models\PengaturanAntrian;
use App\Models\PengaturanSatuSehat;
use App\Models\PengaturanVclaim;
use App\Models\PengaturanWhatsapp;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PengaturanAplikasiImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (! empty($row['pengaturan_nama'])) {
                $existing = Pengaturan::first();
                $payload = [
                    'nama' => $row['pengaturan_nama'],
                    'nama_panjang' => $row['pengaturan_nama_panjang'] ?? null,
                    'badan_hukum' => $row['pengaturan_badan_hukum'] ?? null,
                    'kode_faskes' => $row['pengaturan_kode_faskes'] ?? null,
                    'no_izin_sarana' => $row['pengaturan_no_izin_sarana'] ?? null,
                    'tagline' => $row['pengaturan_tagline'] ?? null,
                    'alamat' => $row['pengaturan_alamat'] ?? null,
                    'alamat_baris_2' => $row['pengaturan_alamat_baris_2'] ?? null,
                    'kota' => $row['pengaturan_kota'] ?? null,
                    'telepon' => $row['pengaturan_telepon'] ?? null,
                    'whatsapp' => $row['pengaturan_whatsapp'] ?? null,
                    'email' => $row['pengaturan_email'] ?? null,
                    'website' => $row['pengaturan_website'] ?? null,
                    'kop_baris_kontak' => $row['pengaturan_kop_baris_kontak'] ?? null,
                    'landing_page_aktif' => array_key_exists('pengaturan_landing_page_aktif', $row->toArray())
                        ? (bool) $row['pengaturan_landing_page_aktif']
                        : true,
                    'logo_icon' => $row['pengaturan_logo_icon'] ?? null,
                    'logo_kop' => $row['pengaturan_logo_kop'] ?? null,
                    'auth_img' => $row['pengaturan_auth_img'] ?? null,
                    'anjungan_color' => $row['pengaturan_anjungan_color'] ?? null,
                    'anjungan_qr' => $row['pengaturan_anjungan_qr'] ?? null,
                    'anjungan_img_info' => $row['pengaturan_anjungan_img_info'] ?? null,
                    'logo_karcis' => $row['pengaturan_logo_karcis'] ?? null,
                ];

                if ($existing) {
                    $existing->update($payload);
                } else {
                    Pengaturan::create($payload);
                }
            }

            if (! empty($row['antrian_nama'])) {
                PengaturanAntrian::updateOrCreate([
                    'nama' => $row['antrian_nama'],
                ], [
                    'kode' => $row['antrian_kode'] ?? null,
                    'baseUrl' => $row['antrian_baseurl'] ?? null,
                    'authUrl' => $row['antrian_authurl'] ?? null,
                    'userKey' => $row['antrian_userkey'] ?? null,
                    'secretKey' => $row['antrian_secretkey'] ?? null,
                ]);
            }

            if (! empty($row['vclaim_nama'])) {
                PengaturanVclaim::updateOrCreate([
                    'nama' => $row['vclaim_nama'],
                ], [
                    'kode' => $row['vclaim_kode'] ?? null,
                    'baseUrl' => $row['vclaim_baseurl'] ?? null,
                    'authUrl' => $row['vclaim_authurl'] ?? null,
                    'userKey' => $row['vclaim_userkey'] ?? null,
                    'secretKey' => $row['vclaim_secretkey'] ?? null,
                ]);
            }

            if (! empty($row['satusehat_nama'])) {
                PengaturanSatuSehat::updateOrCreate([
                    'nama' => $row['satusehat_nama'],
                ], [
                    'kode' => $row['satusehat_kode'] ?? null,
                    'baseUrl' => $row['satusehat_baseurl'] ?? null,
                    'authUrl' => $row['satusehat_authurl'] ?? null,
                    'userKey' => $row['satusehat_userkey'] ?? null,
                    'secretKey' => $row['satusehat_secretkey'] ?? null,
                ]);
            }

            if (! empty($row['whatsapp_nama'])) {
                PengaturanWhatsapp::updateOrCreate([
                    'nama' => $row['whatsapp_nama'],
                ], [
                    'kode' => $row['whatsapp_kode'] ?? null,
                    'baseUrl' => $row['whatsapp_baseurl'] ?? null,
                    'authUrl' => $row['whatsapp_authurl'] ?? null,
                    'userKey' => $row['whatsapp_userkey'] ?? null,
                    'secretKey' => $row['whatsapp_secretkey'] ?? null,
                ]);
            }
        }
    }
}
