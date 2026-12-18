<?php

namespace App\Imports;

use App\Models\JadwalDokter;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JadwalDokterImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            if (isset($row['hari']) && $row['hari'] !== '') {
                $kuotaJkn = isset($row['kuota_jkn']) && $row['kuota_jkn'] !== '' ? (int) $row['kuota_jkn'] : null;
                $kuotaNonJkn = isset($row['kuota_nonjkn']) && $row['kuota_nonjkn'] !== '' ? (int) $row['kuota_nonjkn'] : null;
                $kapasitas = ($kuotaJkn !== null && $kuotaNonJkn !== null)
                    ? ($kuotaJkn + $kuotaNonJkn)
                    : $row['kapasitas'];

                JadwalDokter::updateOrCreate(
                    [
                        'hari' => $row['hari'],
                        'kodedokter' => $row['kodedokter'],
                        'jampraktek' => $row['jampraktek'],
                    ],
                    [
                        'namahari' => $row['namahari'],
                        'kodepoli' => $row['kodepoli'],
                        'kodesubspesialis' => $row['kodesubspesialis'],
                        'namapoli' => $row['namapoli'],
                        'namasubspesialis' => $row['namasubspesialis'],
                        'namadokter' => $row['namadokter'],
                        'kapasitas' => $kapasitas,
                        'kuota_jkn' => $kuotaJkn,
                        'kuota_nonjkn' => $kuotaNonJkn,
                        'huruf' => $row['huruf'] ?? 'X',
                        'libur' => $row['libur'] ?? 0,
                        'user' => $row['user'] ?? auth()->id(),
                        'pic' => $row['pic'] ?? auth()->user()?->name,
                        'updated_at' => $row['updated_at'] ?? now(),
                        'created_at' => $row['created_at'] ?? now(),
                    ]
                );
            }
        }
    }
}
