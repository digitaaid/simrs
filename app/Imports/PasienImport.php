<?php

namespace App\Imports;

use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PasienImport implements ToCollection, WithHeadingRow
{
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
        foreach ($rows as $row) {
            $nama = $this->cleanString($row['nama'] ?? null);
            if (!$nama) {
                continue;
            }

            $rawNorm = $this->cleanString($row['norm'] ?? null);
            if ($rawNorm !== null) {
                $norm = is_numeric($rawNorm) ? sprintf('%06d', (int) $rawNorm) : strtoupper($rawNorm);
            } else {
                $lastNorm = Pasien::withTrashed()->orderByDesc('id')->value('norm');
                $nextNumber = is_numeric($lastNorm) ? ((int) $lastNorm + 1) : (Pasien::withTrashed()->count() + 1);
                $norm = sprintf('%06d', $nextNumber);
            }

            $nomorkartu = $this->cleanString($row['nomorkartu'] ?? null);
            if ($nomorkartu !== null && ctype_digit($nomorkartu) && strlen($nomorkartu) < 13) {
                $nomorkartu = str_pad($nomorkartu, 13, '0', STR_PAD_LEFT);
            }

            $nik = $this->cleanString($row['nik'] ?? null);
            if ($nik !== null && ctype_digit($nik) && strlen($nik) < 16) {
                $nik = str_pad($nik, 16, '0', STR_PAD_LEFT);
            }

            $nikIbu = $this->cleanString($row['nik_ibu'] ?? null);
            if ($nikIbu !== null && ctype_digit($nikIbu) && strlen($nikIbu) < 16) {
                $nikIbu = str_pad($nikIbu, 16, '0', STR_PAD_LEFT);
            }

            $nohp = $this->cleanString($row['nohp'] ?? null);
            if ($nohp !== null && ctype_digit($nohp) && !str_starts_with($nohp, '0') && !str_starts_with($nohp, '62')) {
                $nohp = '0' . $nohp;
            }

            $isMeninggal = filter_var($row['is_meninggal'] ?? false, FILTER_VALIDATE_BOOLEAN);

            Pasien::withTrashed()->updateOrCreate(
                ['norm' => $norm],
                [
                    'nama' => $nama,
                    'nomorkartu' => $nomorkartu,
                    'nik' => $nik,
                    'jenis_identitas' => $this->cleanString($row['jenis_identitas'] ?? null) ?? 'NIK',
                    'no_paspor' => $this->cleanString($row['no_paspor'] ?? null),
                    'nik_ibu' => $nikIbu,
                    'idpatient' => $this->cleanString($row['idpatient'] ?? null),
                    'nohp' => $nohp,
                    'no_telp_rumah' => $this->cleanString($row['no_telp_rumah'] ?? null),
                    'email' => $this->cleanString($row['email'] ?? null),
                    'gender' => $this->cleanString($row['gender'] ?? null),
                    'bahasa' => $this->cleanString($row['bahasa'] ?? null) ?? 'id-ID',
                    'status_pernikahan' => $this->cleanString($row['status_pernikahan'] ?? null),
                    'tempat_lahir' => $this->cleanString($row['tempat_lahir'] ?? null),
                    'tgl_lahir' => $this->parseDate($row['tgl_lahir'] ?? null, 'Y-m-d'),
                    'multiple_birth' => (int) ($row['multiple_birth'] ?? 0),
                    'hakkelas' => $this->cleanString($row['hakkelas'] ?? null),
                    'jenispeserta' => $this->cleanString($row['jenispeserta'] ?? null),
                    'fktp' => $this->cleanString($row['fktp'] ?? null),
                    'desa_id' => $this->cleanString($row['desa_id'] ?? null),
                    'kecamatan_id' => $this->cleanString($row['kecamatan_id'] ?? null),
                    'kabupaten_id' => $this->cleanString($row['kabupaten_id'] ?? null),
                    'provinsi_id' => $this->cleanString($row['provinsi_id'] ?? null),
                    'alamat' => $this->cleanString($row['alamat'] ?? null),
                    'rt' => $this->cleanString($row['rt'] ?? null),
                    'rw' => $this->cleanString($row['rw'] ?? null),
                    'kode_pos' => $this->cleanString($row['kode_pos'] ?? null),
                    'negara' => $this->cleanString($row['negara'] ?? null) ?? 'ID',
                    'nama_ibu_kandung' => $this->cleanString($row['nama_ibu_kandung'] ?? null),
                    'nama_kontak' => $this->cleanString($row['nama_kontak'] ?? null),
                    'no_hp_kontak' => $this->cleanString($row['no_hp_kontak'] ?? null),
                    'hubungan_kontak' => $this->cleanString($row['hubungan_kontak'] ?? null) ?? 'C',
                    'status' => $this->cleanString($row['status'] ?? null) ?? '1',
                    'is_meninggal' => $isMeninggal,
                    'tgl_meninggal' => $isMeninggal ? $this->parseDate($row['tgl_meninggal'] ?? null, 'Y-m-d H:i:s') : null,
                    'keterangan' => $this->cleanString($row['keterangan'] ?? null),
                    'user' => $this->cleanString($row['user'] ?? null) ?? (string) Auth::id(),
                    'pic' => $this->cleanString($row['pic'] ?? null) ?? (Auth::user()?->name ?? 'System'),
                    'deleted_at' => null,
                ]
            );
        }
    }
}
