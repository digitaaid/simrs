<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class HasilImport implements ToCollection, WithHeadingRow
{
    /** @var array<int, string> */
    protected array $columns = [];

    public function __construct(protected string $modelClass)
    {
        $table = (new $this->modelClass)->getTable();
        $this->columns = Schema::getColumnListing($table);
    }

    private function parseDate($value, string $format = 'Y-m-d'): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject($value))->format($format);
            }
            return Carbon::parse($value)->format($format);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cleanString($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }

    public function collection(Collection $rows)
    {
        $model = $this->modelClass;
        $skipColumns = ['id', 'created_at', 'updated_at', 'deleted_at'];

        foreach ($rows as $row) {
            $nama = $this->cleanString($row['nama'] ?? null);
            $pemeriksaan = $this->cleanString($row['pemeriksaan'] ?? null);
            if (!$nama || !$pemeriksaan) {
                continue;
            }

            $payload = [];
            foreach ($this->columns as $column) {
                if (in_array($column, $skipColumns, true)) {
                    continue;
                }
                if ($row->has($column)) {
                    $payload[$column] = $this->cleanString($row[$column]);
                }
            }

            $rawNorm = $this->cleanString($row['norm'] ?? null);
            $payload['norm'] = $rawNorm !== null
                ? (is_numeric($rawNorm) ? sprintf('%06d', (int) $rawNorm) : strtoupper($rawNorm))
                : '-';
            $payload['nama'] = $nama;
            $payload['pemeriksaan'] = $pemeriksaan;
            $payload['hasil'] = $this->cleanString($row['hasil'] ?? null) ?? '-';
            $payload['filename'] = $this->cleanString($row['filename'] ?? null) ?? '';
            $payload['fileurl'] = $this->cleanString($row['fileurl'] ?? null) ?? '';

            $nomorkartu = $this->cleanString($row['nomorkartu'] ?? null);
            if ($nomorkartu !== null && ctype_digit($nomorkartu) && strlen($nomorkartu) < 13) {
                $nomorkartu = str_pad($nomorkartu, 13, '0', STR_PAD_LEFT);
            }
            $payload['nomorkartu'] = $nomorkartu;

            $nik = $this->cleanString($row['nik'] ?? null);
            if ($nik !== null && ctype_digit($nik) && strlen($nik) < 16) {
                $nik = str_pad($nik, 16, '0', STR_PAD_LEFT);
            }
            $payload['nik'] = $nik;

            $payload['tanggal'] = $this->parseDate($row['tanggal'] ?? null, 'Y-m-d') ?? now()->format('Y-m-d');
            $payload['user'] = $this->cleanString($row['user'] ?? null) ?? Auth::id();
            $payload['pic'] = $this->cleanString($row['pic'] ?? null) ?? Auth::user()?->name ?? 'System';

            $id = $this->cleanString($row['id'] ?? null);
            if ($id !== null && is_numeric($id)) {
                $existing = $model::find((int) $id);
                if ($existing) {
                    $existing->update($payload);
                    continue;
                }
            }

            $model::create($payload);
        }
    }
}
