<?php

namespace App\Exports;

use App\Models\Pasien;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class PasienExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithCustomValueBinder
{
    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value) && $value !== '') {
            $isLongDigits = ctype_digit($value) && strlen($value) >= 12;
            $hasLeadingZero = strlen($value) > 1 && str_starts_with($value, '0') && ctype_digit($value);
            if ($isLongDigits || $hasLeadingZero) {
                $cell->setValueExplicit($value, DataType::TYPE_STRING);
                return true;
            }
        }

        return parent::bindValue($cell, $value);
    }

    public function collection()
    {
        return Pasien::orderBy('id')->get();
    }

    public function map($p): array
    {
        return [
            $p->id,
            $p->norm,
            $p->nama,
            $p->nomorkartu,
            $p->nik,
            $p->jenis_identitas,
            $p->no_paspor,
            $p->nik_ibu,
            $p->idpatient,
            $p->nohp,
            $p->no_telp_rumah,
            $p->email,
            $p->gender,
            $p->bahasa,
            $p->status_pernikahan,
            $p->tempat_lahir,
            $p->tgl_lahir?->format('Y-m-d'),
            $p->multiple_birth ?? 0,
            $p->hakkelas,
            $p->jenispeserta,
            $p->fktp,
            $p->desa_id,
            $p->kecamatan_id,
            $p->kabupaten_id,
            $p->provinsi_id,
            $p->alamat,
            $p->rt,
            $p->rw,
            $p->kode_pos,
            $p->negara,
            $p->nama_ibu_kandung,
            $p->nama_kontak,
            $p->no_hp_kontak,
            $p->hubungan_kontak,
            $p->status,
            $p->is_meninggal ? 1 : 0,
            $p->tgl_meninggal?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            $p->keterangan,
            $p->user,
            $p->pic,
            $p->created_at?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            $p->updated_at?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
        ];
    }

    public function headings(): array
    {
        return [
            'id',
            'norm',
            'nama',
            'nomorkartu',
            'nik',
            'jenis_identitas',
            'no_paspor',
            'nik_ibu',
            'idpatient',
            'nohp',
            'no_telp_rumah',
            'email',
            'gender',
            'bahasa',
            'status_pernikahan',
            'tempat_lahir',
            'tgl_lahir',
            'multiple_birth',
            'hakkelas',
            'jenispeserta',
            'fktp',
            'desa_id',
            'kecamatan_id',
            'kabupaten_id',
            'provinsi_id',
            'alamat',
            'rt',
            'rw',
            'kode_pos',
            'negara',
            'nama_ibu_kandung',
            'nama_kontak',
            'no_hp_kontak',
            'hubungan_kontak',
            'status',
            'is_meninggal',
            'tgl_meninggal',
            'keterangan',
            'user',
            'pic',
            'created_at',
            'updated_at',
        ];
    }
}
