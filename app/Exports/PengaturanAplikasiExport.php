<?php

namespace App\Exports;

use App\Models\Pengaturan;
use App\Models\PengaturanAntrian;
use App\Models\PengaturanSatuSehat;
use App\Models\PengaturanVclaim;
use App\Models\PengaturanWhatsapp;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PengaturanAplikasiExport implements FromCollection, WithHeadings
{
    public const MASKED_VALUE = '[REDACTED]';

    public function collection()
    {
        $pengaturan = Pengaturan::first();
        $antrian = PengaturanAntrian::first();
        $vclaim = PengaturanVclaim::first();
        $satusehat = PengaturanSatuSehat::first();
        $whatsapp = PengaturanWhatsapp::first();

        return collect([
            [
                $pengaturan->nama ?? null,
                $pengaturan->nama_panjang ?? null,
                $pengaturan->badan_hukum ?? null,
                $pengaturan->kode_faskes ?? null,
                $pengaturan->no_izin_sarana ?? null,
                $pengaturan->tagline ?? null,
                $pengaturan->alamat ?? null,
                $pengaturan->alamat_baris_2 ?? null,
                $pengaturan->kota ?? null,
                $pengaturan->telepon ?? null,
                $pengaturan->whatsapp ?? null,
                $pengaturan->email ?? null,
                $pengaturan->website ?? null,
                $pengaturan->kop_baris_kontak ?? null,
                (int) ($pengaturan->landing_page_aktif ?? true),
                $pengaturan->logo_icon ?? null,
                $pengaturan->logo_kop ?? null,
                $pengaturan->auth_img ?? null,
                $pengaturan->anjungan_color ?? null,
                $pengaturan->anjungan_qr ?? null,
                $pengaturan->anjungan_img_info ?? null,
                $pengaturan->logo_karcis ?? null,

                $antrian->nama ?? null,
                $antrian->kode ?? null,
                $antrian->baseUrl ?? null,
                $antrian->authUrl ?? null,
                $antrian?->userKey ? self::MASKED_VALUE : null,
                $antrian?->secretKey ? self::MASKED_VALUE : null,

                $vclaim->nama ?? null,
                $vclaim->kode ?? null,
                $vclaim->baseUrl ?? null,
                $vclaim->authUrl ?? null,
                $vclaim?->userKey ? self::MASKED_VALUE : null,
                $vclaim?->secretKey ? self::MASKED_VALUE : null,

                $satusehat->nama ?? null,
                $satusehat->kode ?? null,
                $satusehat->baseUrl ?? null,
                $satusehat->authUrl ?? null,
                $satusehat?->userKey ? self::MASKED_VALUE : null,
                $satusehat?->secretKey ? self::MASKED_VALUE : null,

                $whatsapp->nama ?? null,
                $whatsapp->kode ?? null,
                $whatsapp->baseUrl ?? null,
                $whatsapp->authUrl ?? null,
                $whatsapp?->userKey ? self::MASKED_VALUE : null,
                $whatsapp?->secretKey ? self::MASKED_VALUE : null,
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'pengaturan-nama',
            'pengaturan-nama_panjang',
            'pengaturan-badan_hukum',
            'pengaturan-kode_faskes',
            'pengaturan-no_izin_sarana',
            'pengaturan-tagline',
            'pengaturan-alamat',
            'pengaturan-alamat_baris_2',
            'pengaturan-kota',
            'pengaturan-telepon',
            'pengaturan-whatsapp',
            'pengaturan-email',
            'pengaturan-website',
            'pengaturan-kop_baris_kontak',
            'pengaturan-landing_page_aktif',
            'pengaturan-logo_icon',
            'pengaturan-logo_kop',
            'pengaturan-auth_img',
            'pengaturan-anjungan_color',
            'pengaturan-anjungan_qr',
            'pengaturan-anjungan_img_info',
            'pengaturan-logo_karcis',

            'antrian-nama',
            'antrian-kode',
            'antrian-baseUrl',
            'antrian-authUrl',
            'antrian-userKey',
            'antrian-secretKey',

            'vclaim-nama',
            'vclaim-kode',
            'vclaim-baseUrl',
            'vclaim-authUrl',
            'vclaim-userKey',
            'vclaim-secretKey',

            'satusehat-nama',
            'satusehat-kode',
            'satusehat-baseUrl',
            'satusehat-authUrl',
            'satusehat-userKey',
            'satusehat-secretKey',

            'whatsapp-nama',
            'whatsapp-kode',
            'whatsapp-baseUrl',
            'whatsapp-authUrl',
            'whatsapp-userKey',
            'whatsapp-secretKey',
        ];
    }
}
