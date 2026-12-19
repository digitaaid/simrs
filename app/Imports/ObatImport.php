<?php

declare(strict_types=1);

namespace App\Imports;

use App\Models\Obat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ObatImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (!empty($row['nama'])) {
                Obat::updateOrCreate(
                    [
                        'nama' => $row['nama'],
                    ],
                    [
                        'nama' => strtoupper((string) $row['nama']),
                        'kemasan' => $row['kemasan'] ?? 'BOX',
                        'konversi_satuan' => $row['konversi_satuan'] ?? 1,
                        'satuan' => $row['satuan'] ?? 'BOX',
                        'stok_minimum' => $row['stok_minimum'] ?? 0,
                        'jenisobat' => $row['jenisobat'] ?? 'Obat',
                        'tipeobat' => $row['tipeobat'] ?? null,
                        'zat_aktif' => $row['zat_aktif'] ?? null,
                        'kode_kfa_zat_aktif' => $row['kode_kfa_zat_aktif'] ?? null,
                        'kekuatan' => $row['kekuatan'] ?? null,
                        'harga_beli' => $row['harga_beli'] ?? 0,
                        'diskon_beli' => $row['diskon_beli'] ?? 0,
                        'ppn' => $row['ppn'] ?? 11,
                        'is_double_ppn' => filter_var($row['is_double_ppn'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'margin' => $row['margin'] ?? 30,
                        'harga_jual' => $row['harga_jual'] ?? 0,
                        'harga_klinik' => $row['harga_klinik'] ?? 0,
                        'harga_bpjs' => $row['harga_bpjs'] ?? 0,
                        'merk' => $row['merk'] ?? null,
                        'distributor' => $row['distributor'] ?? null,
                        'bpom' => $row['bpom'] ?? null,
                        'barcode' => $row['barcode'] ?? null,
                        'kode_kfa' => $row['kode_kfa'] ?? null,
                        'nama_kfa' => $row['nama_kfa'] ?? null,
                        'bentuk_sediaan_kode' => $row['bentuk_sediaan_kode'] ?? null,
                        'bentuk_sediaan_nama' => $row['bentuk_sediaan_nama'] ?? null,
                        'rute_kode' => $row['rute_kode'] ?? null,
                        'rute_nama' => $row['rute_nama'] ?? null,
                        'dosis_numerator_nilai' => $row['dosis_numerator_nilai'] ?? null,
                        'dosis_numerator_satuan' => $row['dosis_numerator_satuan'] ?? null,
                        'dosis_denominator_nilai' => $row['dosis_denominator_nilai'] ?? null,
                        'dosis_denominator_satuan' => $row['dosis_denominator_satuan'] ?? null,
                        'user' => $row['user'] ?? auth()->id(),
                        'pic' => $row['pic'] ?? (auth()->user()?->name ?? 'System'),
                        'status' => $row['status'] ?? 1,
                        'updated_at' => $row['updated_at'] ?? now(),
                        'created_at' => $row['created_at'] ?? now(),
                    ]
                );
            }
        }
    }
}
