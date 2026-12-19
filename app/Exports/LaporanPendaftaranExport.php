<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPendaftaranExport implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle, WithStyles, WithColumnFormatting
{
    public function __construct(
        protected ?string $tanggalperiksa = null,
        protected mixed $jadwal = null,
        protected string $search = '',
        protected string $filterJenis = '',
        protected string $filterStatus = '',
    ) {}

    public function title(): string
    {
        return 'Laporan Pendaftaran';
    }

    public function collection(): Collection
    {
        $antrians = $this->queryAntrians();

        return $antrians->values()->map(function (Antrian $item, int $index): array {
            $estimasi = is_numeric($item->estimasidilayani)
                ? Carbon::createFromTimestampMs((int) $item->estimasidilayani, 'Asia/Jakarta')->format('Y-m-d H:i:s')
                : ($item->estimasidilayani ?? '-');

            $sk = $item->kunjungan?->suratKontrol;
            if ($sk && $sk->isDibuat()) {
                $statusSk = 'Sudah';
                $noSk = (string) ($sk->noSuratKontrol ?? '-');
            } elseif ($sk && $sk->isTidakKontrol()) {
                $statusSk = 'Tidak Kontrol (' . ($sk->alasan_tidak_kontrol ?? '-') . ')';
                $noSk = '-';
            } elseif ($item->kunjungan && $item->jenispasien === 'JKN') {
                $statusSk = 'Belum';
                $noSk = '-';
            } else {
                $statusSk = '-';
                $noSk = '-';
            }

            return [
                $index + 1,
                $item->tanggalperiksa ? Carbon::parse($item->tanggalperiksa)->format('Y-m-d') : '-',
                (string) ($item->nomorantrean ?? '-'),
                (string) ($item->kodebooking ?? '-'),
                (string) ($item->method ?? '-'),
                $estimasi,
                (string) ($item->norm ?? '-'),
                (string) ($item->nama ?? '-'),
                (string) ($item->nik ?? '-'),
                (string) ($item->nomorkartu ?? '-'),
                (string) ($item->jenispasien ?? '-'),
                $item->jenispasien === 'JKN' && $item->nomorkartu ? (string) ($item->sep ?: 'Belum Input') : '-',
                (string) ($item->kunjungan->units->nama ?? $item->namapoli ?? '-'),
                (string) ($item->kunjungan->dokters->namadokter ?? $item->namadokter ?? '-'),
                $statusSk,
                $noSk,
                $this->taskIdLabel($item->taskid),
                $this->kunjunganStatusLabel($item->kunjungan?->status),
                (string) ($item->pic1->name ?? 'Belum Didaftarkan'),
                (float) $item->layanans->sum('harga'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Periksa',
            'No Antrian',
            'Kodebooking',
            'Method',
            'Estimasi Dilayani',
            'No RM',
            'Nama Pasien',
            'NIK',
            'No Kartu BPJS',
            'Jenis Pasien',
            'No SEP',
            'Poliklinik',
            'Dokter',
            'Status Surat Kontrol',
            'No Surat Kontrol',
            'Status Antrian',
            'Status Kunjungan',
            'PIC Pendaftaran',
            'Total Layanan (Rp)',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
            'J' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'P' => NumberFormat::FORMAT_TEXT,
            'T' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '343A40'],
                ],
            ],
        ];
    }

    protected function queryAntrians(): Collection
    {
        $trimmedSearch = trim($this->search);
        $baseAntrians = collect();

        if ($this->tanggalperiksa) {
            $search = '%' . $trimmedSearch . '%';
            $baseAntrians = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->when($this->jadwal, fn ($query) => $query->where('jadwal_id', $this->jadwal))
                ->when($trimmedSearch !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nama', 'like', $search)
                            ->orWhere('norm', 'like', $search)
                            ->orWhere('kodebooking', 'like', $search)
                            ->orWhere('nik', 'like', $search)
                            ->orWhere('nomorkartu', 'like', $search)
                            ->orWhere('sep', 'like', $search);
                    });
                })
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'pic1'])
                ->orderByRaw('CASE WHEN taskid = 0 THEN 98 WHEN taskid = 99 THEN 99 ELSE taskid END ASC')
                ->get();
        } elseif ($trimmedSearch !== '') {
            $search = '%' . $trimmedSearch . '%';
            $baseAntrians = Antrian::where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'pic1'])
                ->orderByRaw('CASE WHEN taskid = 0 THEN 98 WHEN taskid = 99 THEN 99 ELSE taskid END ASC')
                ->where(function ($query) use ($search) {
                    $query->where('nama', 'like', $search)
                        ->orWhere('norm', 'like', $search)
                        ->orWhere('kodebooking', 'like', $search)
                        ->orWhere('nik', 'like', $search)
                        ->orWhere('nomorkartu', 'like', $search)
                        ->orWhere('sep', 'like', $search);
                })
                ->limit(100)
                ->get();
        }

        $antrians = $baseAntrians;

        if ($this->filterJenis === 'JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'JKN');
        } elseif ($this->filterJenis === 'NON-JKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('jenispasien', 'NON-JKN');
        } elseif ($this->filterJenis === 'MJKN') {
            $antrians = $antrians->where('taskid', '!=', 99)->where('method', 'Mobile JKN');
        }

        if ($this->filterStatus === 'belum_proses') {
            $antrians = $antrians->whereIn('taskid', [1, 2]);
        } elseif ($this->filterStatus === 'poli') {
            $antrians = $antrians->whereIn('taskid', [3, 4]);
        } elseif ($this->filterStatus === 'farmasi') {
            $antrians = $antrians->whereIn('taskid', [5, 6]);
        } elseif ($this->filterStatus === 'selesai') {
            $antrians = $antrians->where('taskid', 7);
        } elseif ($this->filterStatus === 'batal') {
            $antrians = $antrians->where('taskid', 99);
        } elseif ($this->filterStatus === 'belum_sep') {
            $antrians = $antrians->whereNotIn('taskid', [0, 99])
                ->where('jenispasien', 'JKN')
                ->filter(fn (Antrian $item) => $item->nomorkartu && empty($item->sep));
        }

        return $antrians;
    }

    protected function taskIdLabel(mixed $taskid): string
    {
        return match ((int) $taskid) {
            0 => '98. Belum Checkin',
            1 => '1. Menunggu Pendaftaran',
            2 => '2. Proses Pendaftaran',
            3 => '3. Menunggu Poliklinik',
            4 => '4. Pelayanan Poliklinik',
            5 => '5. Tunggu Farmasi',
            6 => '6. Racik Obat',
            7 => '7. Selesai',
            99 => '99. Batal',
            default => (string) $taskid,
        };
    }

    protected function kunjunganStatusLabel(mixed $status): string
    {
        return match ((int) $status) {
            1 => 'Aktif',
            2 => 'Selesai',
            99 => 'Batal',
            default => $status ? (string) $status : '-',
        };
    }
}
