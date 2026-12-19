<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\StokObat;
use App\Services\LaporanPengeluaranObatService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RiwayatPengeluaranObatExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected int $obatId,
        protected string $tanggalMulai,
        protected string $tanggalSelesai,
        protected string $depo = '',
        protected string $unitType = '',
        protected string $search = ''
    ) {}

    public function collection()
    {
        $service = app(LaporanPengeluaranObatService::class);
        $rows = $service->buildDetailByObatQuery(
            $this->obatId,
            $this->tanggalMulai,
            $this->tanggalSelesai,
            $this->depo,
            $this->unitType,
            $this->search
        )->get();

        return $rows->values()->map(function ($row, int $idx) {
            return [
                $idx + 1,
                $row->waktu,
                $row->kode_resep,
                StokObat::depoLabel($row->depo ?: 'FARMASI'),
                $row->norm,
                $row->nama_pasien,
                $row->unit_kunjungan ?: ($row->namaunit ?: '-'),
                $row->namadokter ?: '-',
                trim(($row->frekuensi ?: '') . ' ' . ($row->cara_pakai ?: '')),
                $row->no_batch ?: '-',
                $row->tgl_expire ?: '-',
                (int) $row->jumlah,
                round((float) $row->harga, 2),
                round((float) $row->subtotal, 2),
                $row->nama_apoteker ?: ($row->pic ?: '-'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu Keluar',
            'No Resep',
            'Depo',
            'No RM',
            'Nama Pasien',
            'Unit / Poli',
            'Dokter',
            'Aturan Pakai',
            'No Batch',
            'Tgl Expire',
            'Qty',
            'Harga (Rp)',
            'Subtotal (Rp)',
            'Apoteker / PIC',
        ];
    }
}
