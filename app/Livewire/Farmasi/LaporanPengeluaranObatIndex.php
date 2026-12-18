<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Exports\LaporanPengeluaranObatExport;
use App\Services\LaporanPengeluaranObatService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPengeluaranObatIndex extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $bulan;
    public $depo = '';
    public $unitType = '';
    public $search = '';
    public $perPage = 25;

    public function mount(): void
    {
        $this->bulan = now()->format('Y-m');
    }

    public function updatingBulan(): void
    {
        $this->resetPage();
    }

    public function updatingDepo(): void
    {
        $this->resetPage();
    }

    public function updatingUnitType(): void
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

    public function exportExcel()
    {
        try {
            $bulanSafe = preg_match('/^\d{4}-\d{2}$/', (string) $this->bulan)
                ? (string) $this->bulan
                : now()->format('Y-m');

            return Excel::download(
                new LaporanPengeluaranObatExport($bulanSafe, (string) $this->depo, (string) $this->unitType, (string) $this->search),
                'laporan_pengeluaran_obat_' . $bulanSafe . '.xlsx'
            );
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal export Excel: ' . $th->getMessage());
        }
    }

    public function render(LaporanPengeluaranObatService $service)
    {
        $bulanSafe = preg_match('/^\d{4}-\d{2}$/', (string) $this->bulan)
            ? (string) $this->bulan
            : now()->format('Y-m');

        $summary = $service->getSummary($bulanSafe, (string) $this->depo, (string) $this->unitType, (string) $this->search);
        $items = $service->getGroupedQuery($bulanSafe, (string) $this->depo, (string) $this->unitType, (string) $this->search)
            ->paginate((int) $this->perPage);

        $periodeLabel = Carbon::createFromFormat('Y-m', $bulanSafe)->translatedFormat('F Y');

        return view('livewire.farmasi.laporan-pengeluaran-obat-index', [
            'items' => $items,
            'summary' => $summary,
            'periodeLabel' => $periodeLabel,
            'bulanSafe' => $bulanSafe,
        ])->title('Laporan Pengeluaran Obat Bulanan');
    }
}
