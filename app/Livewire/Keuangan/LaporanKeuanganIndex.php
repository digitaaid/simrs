<?php

namespace App\Livewire\Keuangan;

use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Services\KeuanganService;
use Livewire\Component;

class LaporanKeuanganIndex extends Component
{
    public string $activeTab = 'laba_rugi'; // laba_rugi | arus_kas | unit_penjamin | piutang
    public string $tgl_awal;
    public string $tgl_akhir;

    public function mount(): void
    {
        $this->tgl_awal = now()->startOfMonth()->toDateString();
        $this->tgl_akhir = now()->toDateString();
    }

    public function render(KeuanganService $service)
    {
        $summary = $service->ringkasanPeriode($this->tgl_awal, $this->tgl_akhir);

        $bebanPerAkun = KeuanganTransaksi::with('akun')
            ->whereBetween('tanggal', [$this->tgl_awal, $this->tgl_akhir])
            ->where('status', 'POSTED')
            ->where('jenis', 'PENGELUARAN')
            ->selectRaw('akun_id, COALESCE(SUM(nominal), 0) as total, COUNT(*) as jml')
            ->groupBy('akun_id')
            ->orderByDesc('total')
            ->get();

        $arusKasPerMetode = KeuanganTransaksi::whereBetween('tanggal', [$this->tgl_awal, $this->tgl_akhir])
            ->where('status', 'POSTED')
            ->selectRaw("metode_bayar,
                COALESCE(SUM(CASE WHEN jenis = 'PEMASUKAN' THEN nominal ELSE 0 END), 0) as kas_masuk,
                COALESCE(SUM(CASE WHEN jenis = 'PENGELUARAN' THEN nominal ELSE 0 END), 0) as kas_keluar")
            ->groupBy('metode_bayar')
            ->get();

        $piutangList = KeuanganPembayaran::whereIn('status', ['PIUTANG', 'SEBAGIAN'])
            ->orderBy('tanggal_bayar')
            ->get();

        $aging = [
            '0_30' => 0.0,
            '31_60' => 0.0,
            'gt_60' => 0.0,
        ];
        foreach ($piutangList as $p) {
            $days = $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0;
            if ($days <= 30) {
                $aging['0_30'] += (float) $p->sisa_piutang;
            } elseif ($days <= 60) {
                $aging['31_60'] += (float) $p->sisa_piutang;
            } else {
                $aging['gt_60'] += (float) $p->sisa_piutang;
            }
        }

        return view('livewire.keuangan.laporan-keuangan-index', [
            'summary' => $summary,
            'bebanPerAkun' => $bebanPerAkun,
            'arusKasPerMetode' => $arusKasPerMetode,
            'piutangList' => $piutangList,
            'aging' => $aging,
        ])->title('Laporan Keuangan Lengkap');
    }
}
