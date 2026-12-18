<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Models\ResepFarmasi;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class LaporanResepIndex extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    #[Url]
    public string $tgl_awal = '';

    #[Url]
    public string $tgl_akhir = '';

    #[Url]
    public string $filterJenisPasien = '';

    #[Url]
    public string $search = '';

    public int $perPage = 25;

    public function mount(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyPermission(['farmasi', 'apotek'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman Laporan Resep.');
        }

        if ($this->tgl_awal === '') {
            $this->tgl_awal = now()->startOfMonth()->format('Y-m-d');
        }

        if ($this->tgl_akhir === '') {
            $this->tgl_akhir = now()->format('Y-m-d');
        }
    }

    public function updatingTglAwal(): void
    {
        $this->resetPage();
    }

    public function updatingTglAkhir(): void
    {
        $this->resetPage();
    }

    public function updatingFilterJenisPasien(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function setFilterJenisPasien(string $jenis): void
    {
        $this->filterJenisPasien = $this->filterJenisPasien === $jenis ? '' : $jenis;
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->tgl_awal = now()->startOfMonth()->format('Y-m-d');
        $this->tgl_akhir = now()->format('Y-m-d');
        $this->filterJenisPasien = '';
        $this->search = '';
        $this->perPage = 25;
        $this->resetPage();
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveDateRange(): array
    {
        $awal = preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tgl_awal)
            ? $this->tgl_awal
            : now()->startOfMonth()->format('Y-m-d');

        $akhir = preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->tgl_akhir)
            ? $this->tgl_akhir
            : now()->format('Y-m-d');

        if ($awal > $akhir) {
            [$awal, $akhir] = [$akhir, $awal];
        }

        return [$awal, $akhir];
    }

    private function baseQuery(string $tglAwal, string $tglAkhir, string $search): Builder
    {
        $start = Carbon::parse($tglAwal)->startOfDay()->format('Y-m-d H:i:s');
        $end = Carbon::parse($tglAkhir)->endOfDay()->format('Y-m-d H:i:s');

        return ResepFarmasi::query()
            ->leftJoin('kunjungans', 'resep_farmasis.kunjungan_id', '=', 'kunjungans.id')
            ->leftJoin('antrians', 'resep_farmasis.kodebooking', '=', 'antrians.kodebooking')
            ->whereBetween('resep_farmasis.waktu', [$start, $end])
            ->where(function ($q): void {
                $q->whereNull('resep_farmasis.status')
                    ->orWhere('resep_farmasis.status', '!=', '99');
            })
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%' . $search . '%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('resep_farmasis.nama', 'like', $like)
                        ->orWhere('resep_farmasis.norm', 'like', $like)
                        ->orWhere('resep_farmasis.kode', 'like', $like)
                        ->orWhere('resep_farmasis.kodebooking', 'like', $like)
                        ->orWhere('kunjungans.sep', 'like', $like)
                        ->orWhere('antrians.nomorkartu', 'like', $like);
                });
            });
    }

    public function render(): View
    {
        [$tglAwalSafe, $tglAkhirSafe] = $this->resolveDateRange();
        $search = trim($this->search);

        $baseQuery = $this->baseQuery($tglAwalSafe, $tglAkhirSafe, $search);

        $summaryRow = (clone $baseQuery)
            ->selectRaw('COUNT(*) as total_resep')
            ->selectRaw("SUM(CASE WHEN COALESCE(kunjungans.jaminan, '') = '00003' OR COALESCE(antrians.jenispasien, '') = 'JKN' THEN 1 ELSE 0 END) as total_bpjs")
            ->selectRaw("SUM(CASE WHEN NOT (COALESCE(kunjungans.jaminan, '') = '00003' OR COALESCE(antrians.jenispasien, '') = 'JKN') THEN 1 ELSE 0 END) as total_non_bpjs")
            ->selectRaw('COUNT(DISTINCT resep_farmasis.norm) as pasien_unik')
            ->first();

        $summary = [
            'total_resep' => (int) ($summaryRow->total_resep ?? 0),
            'total_bpjs' => (int) ($summaryRow->total_bpjs ?? 0),
            'total_non_bpjs' => (int) ($summaryRow->total_non_bpjs ?? 0),
            'pasien_unik' => (int) ($summaryRow->pasien_unik ?? 0),
        ];

        $listQuery = (clone $baseQuery)
            ->select('resep_farmasis.*')
            ->with([
                'kunjungan:id,kode,jaminan,nomorkartu,sep,unit,dokter',
                'kunjungan.jaminans:kode,nama,slug',
                'kunjungan.units:kode,nama',
                'kunjungan.dokters:kode,nama',
                'antrian:id,kodebooking,jenispasien,nomorkartu,method,user4',
                'antrian.pic4:id,name',
                'apoteker:id,nama',
            ])
            ->when($this->filterJenisPasien === 'JKN', function ($q): void {
                $q->where(function ($sub): void {
                    $sub->where('kunjungans.jaminan', '00003')
                        ->orWhere('antrians.jenispasien', 'JKN');
                });
            })
            ->when($this->filterJenisPasien === 'NON-JKN', function ($q): void {
                $q->where(function ($sub): void {
                    $sub->whereNull('kunjungans.jaminan')
                        ->orWhere('kunjungans.jaminan', '!=', '00003');
                })->where(function ($sub): void {
                    $sub->whereNull('antrians.jenispasien')
                        ->orWhere('antrians.jenispasien', '!=', 'JKN');
                });
            })
            ->orderByDesc('resep_farmasis.waktu')
            ->orderByDesc('resep_farmasis.id');

        $reseps = $listQuery->paginate($this->perPage);

        return view('livewire.farmasi.laporan-resep-index', [
            'reseps' => $reseps,
            'summary' => $summary,
            'tglAwalSafe' => $tglAwalSafe,
            'tglAkhirSafe' => $tglAkhirSafe,
        ])->title('Laporan Resep Farmasi');
    }
}
