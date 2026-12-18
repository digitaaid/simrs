<?php

declare(strict_types=1);

namespace App\Livewire\Kasir;

use App\Models\KasirLaporan;
use App\Models\KasirShift;
use App\Models\KeuanganPembayaran;
use App\Models\Kunjungan;
use App\Services\KasirShiftService;
use App\Traits\WithActionNotification;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class PelayananKasir extends Component
{
    use WithActionNotification, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $activeTab = 'pelayanan'; // pelayanan | laporan
    public string $tanggal = '';
    public string $filterUnit = ''; // '' | rajal | ranap | igd
    public string $filterStatus = ''; // '' | belum | sudah
    public string $search = '';

    // Modal Open Kasir
    public bool $showModalOpen = false;
    public float $modalAwal = 0;
    public string $catatanBuka = '';

    // Modal Closed Kasir
    public bool $showModalClose = false;
    public float $saldoAktualKas = 0;
    public string $catatanTutup = '';

    // Modal Detail Laporan Kasir
    public bool $showModalDetailLaporan = false;
    public ?int $detailLaporanId = null;

    protected function authorizeKasir(): void
    {
        abort_unless(
            auth()->user()?->hasAnyPermission(['kasir', 'rajal-kasir', 'ranap-kasir', 'igd-kasir', 'keuangan']),
            403
        );
    }

    public function mount(): void
    {
        $this->authorizeKasir();

        $this->tanggal = (string) request('tanggal', now()->format('Y-m-d'));
        $tab = (string) request('tab', '');
        if (in_array($tab, ['pelayanan', 'laporan'], true)) {
            $this->activeTab = $tab;
        }
        $unit = (string) request('unit', '');
        if (in_array($unit, ['rajal', 'ranap', 'igd'], true)) {
            $this->filterUnit = $unit;
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage('kunjungan_page');
    }

    public function updatedFilterUnit(): void
    {
        $this->resetPage('kunjungan_page');
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage('kunjungan_page');
    }

    public function updatedTanggal(): void
    {
        $this->resetPage('kunjungan_page');
    }

    public function resetFilter(): void
    {
        $this->tanggal = now()->format('Y-m-d');
        $this->filterUnit = '';
        $this->filterStatus = '';
        $this->search = '';
        $this->resetPage('kunjungan_page');
    }

    public function bukaModalOpenKasir(): void
    {
        $this->authorizeKasir();
        $this->modalAwal = 0;
        $this->catatanBuka = '';
        $this->showModalOpen = true;
    }

    public function submitOpenKasir(KasirShiftService $service): void
    {
        $this->authorizeKasir();
        $this->validateWithNotify([
            'modalAwal' => 'required|numeric|min:0',
            'catatanBuka' => 'nullable|string|max:500',
        ]);

        try {
            $shift = $service->openShift((float) $this->modalAwal, $this->catatanBuka);
            $this->showModalOpen = false;
            $this->notifySuccess("Shift Kasir {$shift->kode_shift} berhasil dibuka (KASIR OPEN).");
        } catch (\Throwable $e) {
            $this->notifyError($e->getMessage());
        }
    }

    public function bukaModalCloseKasir(KasirShiftService $service): void
    {
        $this->authorizeKasir();
        $shift = $service->getActiveShift();
        if (! $shift) {
            $this->notifyWarning('Tidak ada shift kasir yang sedang OPEN.');
            return;
        }

        $summary = $service->hitungRingkasanShift($shift);
        $this->saldoAktualKas = (float) $summary['saldo_sistem'];
        $this->catatanTutup = '';
        $this->showModalClose = true;
    }

    public function submitCloseKasir(KasirShiftService $service): void
    {
        $this->authorizeKasir();
        $this->validateWithNotify([
            'saldoAktualKas' => 'required|numeric|min:0',
            'catatanTutup' => 'nullable|string|max:500',
        ]);

        $shift = $service->getActiveShift();
        if (! $shift) {
            $this->showModalClose = false;
            $this->notifyError('Shift kasir aktif tidak ditemukan atau sudah ditutup.');
            return;
        }

        try {
            $laporan = $service->closeShift($shift, (float) $this->saldoAktualKas, $this->catatanTutup);
            $this->showModalClose = false;
            $this->activeTab = 'laporan';
            $this->detailLaporanId = $laporan->id;
            $this->showModalDetailLaporan = true;
            $this->notifySuccess("Kasir berhasil ditutup. Laporan Kasir {$laporan->kode_laporan} telah dibuat.");
        } catch (\Throwable $e) {
            $this->notifyError('Gagal menutup kasir: ' . $e->getMessage());
        }
    }

    public function bukaDetailLaporan(int $laporanId): void
    {
        $this->authorizeKasir();
        $this->detailLaporanId = $laporanId;
        $this->showModalDetailLaporan = true;
    }

    public function render(KasirShiftService $shiftService)
    {
        $activeShift = $shiftService->getActiveShift();
        $activeShiftSummary = $activeShift ? $shiftService->hitungRingkasanShift($activeShift) : null;

        $tanggal = $this->tanggal ?: now()->format('Y-m-d');

        $baseQuery = Kunjungan::with(['units', 'dokters', 'jaminans', 'pic1', 'pic4', 'layanans', 'resepfarmasidetails'])
            ->where('status', '!=', 99);

        if ($this->filterUnit === 'rajal') {
            $baseQuery->whereIn('jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($this->filterUnit === 'ranap') {
            $baseQuery->where('jeniskunjungan', 6);
        } elseif ($this->filterUnit === 'igd') {
            $baseQuery->where('jeniskunjungan', 5);
        } else {
            $baseQuery->whereIn('jeniskunjungan', [1, 2, 3, 4, 5, 6]);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $baseQuery->where(function ($q) use ($term) {
                $q->where('nama', 'like', $term)
                    ->orWhere('norm', 'like', $term)
                    ->orWhere('kode', 'like', $term)
                    ->orWhere('sep', 'like', $term)
                    ->orWhere('nomorkartu', 'like', $term);
            });
        } else {
            $baseQuery->where(function ($q) use ($tanggal) {
                $q->whereDate('tgl_masuk', $tanggal)
                    ->orWhere(function ($sub) use ($tanggal) {
                        $sub->whereIn('jeniskunjungan', [5, 6])
                            ->where(function ($ranap) use ($tanggal) {
                                $ranap->where(function ($s) use ($tanggal) {
                                    $s->whereDate('tgl_masuk', '<=', $tanggal)
                                        ->whereDate('tgl_pulang', '>=', $tanggal);
                                })->orWhere('status', 1);
                            });
                    });
            });
        }

        // Statistik KPI sebelum filterStatus diterapkan
        $kpiRows = (clone $baseQuery)->get(['id', 'user4', 'jeniskunjungan']);
        $kpiTotal = $kpiRows->count();
        $kpiBelum = $kpiRows->whereNull('user4')->count();
        $kpiSudah = $kpiRows->whereNotNull('user4')->count();

        if ($this->filterStatus === 'belum') {
            $baseQuery->whereNull('user4');
        } elseif ($this->filterStatus === 'sudah') {
            $baseQuery->whereNotNull('user4');
        }

        $kunjungans = $baseQuery->orderByDesc('tgl_masuk')->paginate(20, ['*'], 'kunjungan_page');

        $shifts = KasirShift::with(['laporan', 'user', 'closedBy'])
            ->orderByDesc('waktu_buka')
            ->paginate(15, ['*'], 'shift_page');

        $detailLaporan = $this->detailLaporanId
            ? KasirLaporan::with(['shift', 'user'])->find($this->detailLaporanId)
            : null;
        $detailPembayarans = $detailLaporan
            ? KeuanganPembayaran::where('kasir_shift_id', $detailLaporan->kasir_shift_id)
                ->where('status', '!=', 'BATAL')
                ->orderBy('tanggal_bayar')
                ->get()
            : collect();

        $tanggalFormatted = Carbon::parse($tanggal)->translatedFormat('d F Y');

        return view('livewire.kasir.pelayanan-kasir', [
            'activeShift' => $activeShift,
            'activeShiftSummary' => $activeShiftSummary,
            'kunjungans' => $kunjungans,
            'kpiTotal' => $kpiTotal,
            'kpiBelum' => $kpiBelum,
            'kpiSudah' => $kpiSudah,
            'shifts' => $shifts,
            'detailLaporan' => $detailLaporan,
            'detailPembayarans' => $detailPembayarans,
            'tanggalFormatted' => $tanggalFormatted,
        ])->title('Pelayanan Kasir');
    }
}
