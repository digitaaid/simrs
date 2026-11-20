<?php

namespace App\Imports;

use App\Models\Tindakan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TindakanImport implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (!empty($row['nama'])) {
                Tindakan::updateOrCreate(
                    [
                        'nama' => $row['nama'],
                        'jenispasien' => filled($row['jenispasien'] ?? null) ? $row['jenispasien'] : 'SEMUA',
                    ],
                    [
                        'klasifikasi' => filled($row['klasifikasi'] ?? null) ? $row['klasifikasi'] : 'Akomodasi',
                        'kode_icd9' => filled($row['kode_icd9'] ?? null) ? $row['kode_icd9'] : null,
                        'nama_icd9' => filled($row['nama_icd9'] ?? null) ? $row['nama_icd9'] : null,
                        'kode_snomed' => filled($row['kode_snomed'] ?? null) ? $row['kode_snomed'] : null,
                        'jasa_pelayanan' => $this->parseAmount($row['jasa_pelayanan'] ?? null),
                        'jasa_rs' => $this->parseAmount($row['jasa_rs'] ?? null),
                        'harga' => $this->parseAmount($row['harga'] ?? null),
                        'user' => filled($row['user'] ?? null) ? $row['user'] : auth()->id(),
                        'pic' => filled($row['pic'] ?? null) ? $row['pic'] : auth()->user()?->name,
                        'status' => filled($row['status'] ?? null) ? $row['status'] : 1,
                    ]
                );
            }
        }
    }

    private function parseAmount($value): int|float
    {
        return is_numeric($value) ? $value : 0;
    }

    private function parseDate($value): Carbon
    {
        if (blank($value)) {
            return now();
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable $th) {
            return now();
        }
    }
}
