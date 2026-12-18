<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\StokObat;
use App\Services\LaporanPengeluaranObatService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanPengeluaranObatExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected string $bulan,
        protected string $depo = '',
        protected string $unitType = '',
        protected string $search = ''
    ) {}

    public function collection()
    {
        $service = app(LaporanPengeluaranObatService::class);
        $rows = $service->getGroupedQuery($this->bulan, $this->depo, $this->unitType, $this->search)->get();

        return $rows->values()->map(function ($row, int $idx) {
            return [
                $idx + 1,
                $row->nama_obat,
                $row->satuan,
                StokObat::depoLabel($row->depo),
                (int) $row->jumlah_resep,
                (int) $row->total_qty,
                round((float) $row->harga_rata, 2),
                round((float) $row->total_nilai, 2),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Satuan',
            'Depo',
            'Jumlah Resep',
            'Total Qty Keluar',
            'Harga Rata-Rata (Rp)',
            'Total Nilai (Rp)',
        ];
    }
}
