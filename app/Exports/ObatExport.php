<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Obat::get([
            'id',
            'nama',
            'kemasan',
            'konversi_satuan',
            'satuan',
            'stok_minimum',
            'jenisobat',
            'zat_aktif',
            'kode_kfa_zat_aktif',
            'kekuatan',
            'tipeobat',
            'harga_beli',
            'diskon_beli',
            'ppn',
            'is_double_ppn',
            'margin',
            'harga_jual',
            'harga_klinik',
            'harga_bpjs',
            'merk',
            'distributor',
            'bpom',
            'barcode',
            'kode_kfa',
            'nama_kfa',
            'bentuk_sediaan_kode',
            'bentuk_sediaan_nama',
            'rute_kode',
            'rute_nama',
            'dosis_numerator_nilai',
            'dosis_numerator_satuan',
            'dosis_denominator_nilai',
            'dosis_denominator_satuan',
            'user',
            'pic',
            'status',
            'created_at',
            'updated_at',
        ]);
    }

    public function headings(): array
    {
        return [
            'id',
            'nama',
            'kemasan',
            'konversi_satuan',
            'satuan',
            'stok_minimum',
            'jenisobat',
            'zat_aktif',
            'kode_kfa_zat_aktif',
            'kekuatan',
            'tipeobat',
            'harga_beli',
            'diskon_beli',
            'ppn',
            'is_double_ppn',
            'margin',
            'harga_jual',
            'harga_klinik',
            'harga_bpjs',
            'merk',
            'distributor',
            'bpom',
            'barcode',
            'kode_kfa',
            'nama_kfa',
            'bentuk_sediaan_kode',
            'bentuk_sediaan_nama',
            'rute_kode',
            'rute_nama',
            'dosis_numerator_nilai',
            'dosis_numerator_satuan',
            'dosis_denominator_nilai',
            'dosis_denominator_satuan',
            'user',
            'pic',
            'status',
            'created_at',
            'updated_at',
        ];
    }
}
