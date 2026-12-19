<?php

namespace App\Exports;

use App\Models\Tindakan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TindakanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Tindakan::all();
    }

    public function headings(): array
    {
        return [
            'id',
            'nama',
            'klasifikasi',
            'kode_icd9',
            'nama_icd9',
            'kode_snomed',
            'jenispasien',
            'jasa_pelayanan',
            'jasa_dokter',
            'jasa_rs',
            'harga',
            'user',
            'pic',
            'status',
            'created_at',
            'updated_at',
        ];
    }

    public function map($tindakan): array
    {
        return [
            $tindakan->id,
            $tindakan->nama,
            $tindakan->klasifikasi,
            $tindakan->kode_icd9,
            $tindakan->nama_icd9,
            $tindakan->kode_snomed,
            $tindakan->jenispasien,
            $tindakan->jasa_pelayanan,
            $tindakan->jasa_dokter,
            $tindakan->jasa_rs,
            $tindakan->harga,
            $tindakan->user,
            $tindakan->pic,
            $tindakan->status,
            $tindakan->created_at?->toISOString(),
            $tindakan->updated_at?->toISOString(),
        ];
    }
}
