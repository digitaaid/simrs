<?php

namespace App\Livewire\Dashboard;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class KunjunganHarianChart extends Component
{
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Tren Kunjungan Pasien (30 Hari Terakhir)</h3>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="height: 300px;">
                <div class="text-muted text-center">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                    <div class="small">Memuat grafik kunjungan 30 hari terakhir...</div>
                </div>
            </div>
        </div>
        HTML;
    }

    public function render()
    {
        $endDate = Carbon::today();
        $startDate = $endDate->copy()->subDays(29);

        $rows = Kunjungan::query()
            ->whereBetween('tgl_masuk', [
                $startDate->copy()->startOfDay(),
                $endDate->copy()->endOfDay(),
            ])
            ->where('status', '!=', '99')
            ->selectRaw("DATE(tgl_masuk) as tanggal")
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '5' THEN 1 ELSE 0 END) as igd")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '6' THEN 1 ELSE 0 END) as ranap")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan NOT IN ('5', '6') OR jeniskunjungan IS NULL THEN 1 ELSE 0 END) as rajal")
            ->groupByRaw('DATE(tgl_masuk)')
            ->get()
            ->keyBy('tanggal');

        $labels = [];
        $totals = [];
        $rajal = [];
        $igd = [];
        $ranap = [];

        $peakCount = 0;
        $peakDate = '-';

        for ($i = 0; $i < 30; $i++) {
            $date = $startDate->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $row = $rows->get($key);

            $dayTotal = (int) ($row->total ?? 0);
            $labels[] = $date->locale('id')->translatedFormat('l d M');
            $totals[] = $dayTotal;
            $rajal[] = (int) ($row->rajal ?? 0);
            $igd[] = (int) ($row->igd ?? 0);
            $ranap[] = (int) ($row->ranap ?? 0);

            if ($dayTotal >= $peakCount && $dayTotal > 0) {
                $peakCount = $dayTotal;
                $peakDate = $date->locale('id')->translatedFormat('d M Y');
            }
        }

        $total30Hari = array_sum($totals);
        $summary = [
            'total_30_hari' => $total30Hari,
            'total_rajal' => array_sum($rajal),
            'total_ranap' => array_sum($ranap),
            'total_igd' => array_sum($igd),
            'rata_rata' => round($total30Hari / 30, 1),
            'hari_ini' => end($totals) ?: 0,
            'puncak' => $peakCount,
            'puncak_tanggal' => $peakDate,
        ];

        $chartPayload = [
            'labels' => $labels,
            'rajal' => $rajal,
            'igd' => $igd,
            'ranap' => $ranap,
            'totals' => $totals,
        ];

        return view('livewire.dashboard.kunjungan-harian-chart', compact('summary', 'chartPayload'));
    }
}
