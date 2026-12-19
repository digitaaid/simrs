<?php

declare(strict_types=1);

namespace App\Livewire\Farmasi;

use App\Exports\RiwayatPengeluaranObatExport;
use App\Models\Obat;
use App\Models\StokObat;
use App\Services\LaporanPengeluaranObatService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatPengeluaranObatIndex extends Component
{
    use WithActionNotification;
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $searchObat = '';
    public $selectedObatId = null;

    public $tanggalMulai;
    public $tanggalSelesai;
    public $depo = '';
    public $unitType = '';
    public $searchDetail = '';
    public $perPage = 25;

    public function mount(Request $request): void
    {
        $bulanParam = (string) $request->query('bulan', '');
        if (preg_match('/^\d{4}-\d{2}$/', $bulanParam)) {
            $dt = Carbon::createFromFormat('Y-m', $bulanParam);
            $this->tanggalMulai = $dt->copy()->startOfMonth()->format('Y-m-d');
            $this->tanggalSelesai = $dt->copy()->endOfMonth()->format('Y-m-d');
        } else {
            $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
            $this->tanggalSelesai = now()->format('Y-m-d');
        }

        $depoParam = (string) $request->query('depo', '');
        if ($depoParam !== '') {
            $this->depo = strtoupper($depoParam);
        }

        $obatIdParam = (int) $request->query('obat_id', 0);
        if ($obatIdParam > 0 && Obat::whereKey($obatIdParam)->exists()) {
            $this->selectedObatId = $obatIdParam;
        }
    }

    public function updatingSearchObat(): void
    {
        $this->resetPage('obatPage');
    }

    public function updatingTanggalMulai(): void
    {
        $this->resetPage('detailPage');
    }

    public function updatingTanggalSelesai(): void
    {
        $this->resetPage('detailPage');
    }

    public function updatingDepo(): void
    {
        $this->resetPage('detailPage');
    }

    public function updatingUnitType(): void
    {
        $this->resetPage('detailPage');
    }

    public function updatingSearchDetail(): void
    {
        $this->resetPage('detailPage');
    }

    public function pilihObat(int $obatId): void
    {
        $this->selectedObatId = $obatId;
        $this->resetPage('detailPage');
    }

    public function exportExcel()
    {
        if (! $this->selectedObatId) {
            return $this->notifyWarning('Pilih obat terlebih dahulu sebelum export.');
        }

        try {
            $obat = Obat::findOrFail($this->selectedObatId);

            return Excel::download(
                new RiwayatPengeluaranObatExport(
                    $obat->id,
                    (string) $this->tanggalMulai,
                    (string) $this->tanggalSelesai,
                    (string) $this->depo,
                    (string) $this->unitType,
                    (string) $this->searchDetail
                ),
                'riwayat_pengeluaran_' . str()->slug($obat->nama) . '_' . $this->tanggalMulai . '.xlsx'
            );
        } catch (\Throwable $th) {
            return $this->notifyError('Gagal export Excel: ' . $th->getMessage());
        }
    }

    public function render(LaporanPengeluaranObatService $service)
    {
        $obatList = Obat::query()
            ->when(trim((string) $this->searchObat) !== '', function ($q) {
                $like = '%' . trim((string) $this->searchObat) . '%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('kode_kfa', 'like', $like);
                });
            })
            ->orderBy('nama')
            ->simplePaginate(15, ['id', 'nama', 'satuan', 'kemasan', 'kode_kfa'], 'obatPage');

        $selectedObat = $this->selectedObatId ? Obat::find($this->selectedObatId) : null;
        $detailRows = null;
        $summary = ['total_transaksi' => 0, 'total_qty' => 0, 'total_nilai' => 0.0];
        $stokSaatIni = 0;

        if ($selectedObat) {
            $summary = $service->getDetailByObatSummary(
                $selectedObat->id,
                (string) $this->tanggalMulai,
                (string) $this->tanggalSelesai,
                (string) $this->depo,
                (string) $this->unitType,
                (string) $this->searchDetail
            );

            $detailRows = $service->buildDetailByObatQuery(
                $selectedObat->id,
                (string) $this->tanggalMulai,
                (string) $this->tanggalSelesai,
                (string) $this->depo,
                (string) $this->unitType,
                (string) $this->searchDetail
            )->paginate((int) $this->perPage, ['*'], 'detailPage');

            $stokSaatIni = $this->depo !== ''
                ? $selectedObat->getStokByDepo((string) $this->depo)
                : (int) $selectedObat->real_stok;
        }

        return view('livewire.farmasi.riwayat-pengeluaran-obat-index', [
            'obatList' => $obatList,
            'selectedObat' => $selectedObat,
            'detailRows' => $detailRows,
            'summary' => $summary,
            'stokSaatIni' => $stokSaatIni,
        ])->title('Riwayat Pengeluaran Per Obat');
    }
}
