<?php

namespace App\Imports;

use App\Exports\PengaturanAplikasiExport;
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
    /**
     * Susun payload kredensial integrasi tanpa menimpa secret lama bila nilai di file masih kosong/dimasking.
     *
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function buildIntegrationPayload(array $row, string $prefix): array
    {
        $payload = [
            'kode' => $row["{$prefix}_kode"] ?? null,
            'baseUrl' => $row["{$prefix}_baseurl"] ?? null,
            'authUrl' => $row["{$prefix}_authurl"] ?? null,
        ];

        $userKey = $row["{$prefix}_userkey"] ?? null;
        if ($userKey !== null && $userKey !== '' && $userKey !== PengaturanAplikasiExport::MASKED_VALUE) {
            $payload['userKey'] = $userKey;
        }

        $secretKey = $row["{$prefix}_secretkey"] ?? null;
        if ($secretKey !== null && $secretKey !== '' && $secretKey !== PengaturanAplikasiExport::MASKED_VALUE) {
            $payload['secretKey'] = $secretKey;
        }

        return $payload;
    }

    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            $rowArray = $row->toArray();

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
                    'landing_page_aktif' => array_key_exists('pengaturan_landing_page_aktif', $rowArray)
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
                ], $this->buildIntegrationPayload($rowArray, 'antrian'));
            }

            if (! empty($row['vclaim_nama'])) {
                PengaturanVclaim::updateOrCreate([
                    'nama' => $row['vclaim_nama'],
                ], $this->buildIntegrationPayload($rowArray, 'vclaim'));
            }

            if (! empty($row['satusehat_nama'])) {
                PengaturanSatuSehat::updateOrCreate([
                    'nama' => $row['satusehat_nama'],
                ], $this->buildIntegrationPayload($rowArray, 'satusehat'));
            }

            if (! empty($row['whatsapp_nama'])) {
                PengaturanWhatsapp::updateOrCreate([
                    'nama' => $row['whatsapp_nama'],
                ], $this->buildIntegrationPayload($rowArray, 'whatsapp'));
            }
        }
    }
}
