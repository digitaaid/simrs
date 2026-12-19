<?php

namespace App\Livewire\Dashboard;

use App\Models\Bed;
use App\Models\Kunjungan;
use Carbon\Carbon;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class KunjunganRingkasan extends Component
{
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="row">
            @for ($i = 0; $i < 4; $i++)
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light">
                        <div class="inner">
                            <h3>...</h3>
                            <p>Memuat ringkasan...</p>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
        HTML;
    }

    public function render()
    {
        $today = Carbon::today();
        $start30 = $today->copy()->subDays(29)->startOfDay();
        $endToday = $today->copy()->endOfDay();

        $todayRow = Kunjungan::query()
            ->whereBetween('tgl_masuk', [$today->copy()->startOfDay(), $endToday])
            ->where('status', '!=', '99')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '5' THEN 1 ELSE 0 END) as igd")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '6' THEN 1 ELSE 0 END) as ranap")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan NOT IN ('5', '6') OR jeniskunjungan IS NULL THEN 1 ELSE 0 END) as rajal")
            ->first();

        $thirtyDayRow = Kunjungan::query()
            ->whereBetween('tgl_masuk', [$start30, $endToday])
            ->where('status', '!=', '99')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '5' THEN 1 ELSE 0 END) as igd")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan = '6' THEN 1 ELSE 0 END) as ranap")
            ->selectRaw("SUM(CASE WHEN jeniskunjungan NOT IN ('5', '6') OR jeniskunjungan IS NULL THEN 1 ELSE 0 END) as rajal")
            ->first();

        $ranapAktif = Kunjungan::query()
            ->where('jeniskunjungan', '6')
            ->where('status', '1')
            ->count();

        $igdAktif = Kunjungan::query()
            ->where('jeniskunjungan', '5')
            ->where('status', '1')
            ->count();

        $bedTotal = Bed::count();
        $bedKosong = Bed::where('status', 0)->count();

        $summary = [
            'today_total' => (int) ($todayRow->total ?? 0),
            'today_rajal' => (int) ($todayRow->rajal ?? 0),
            'today_igd' => (int) ($todayRow->igd ?? 0),
            'today_ranap' => (int) ($todayRow->ranap ?? 0),
            '30_total' => (int) ($thirtyDayRow->total ?? 0),
            '30_rajal' => (int) ($thirtyDayRow->rajal ?? 0),
            '30_igd' => (int) ($thirtyDayRow->igd ?? 0),
            '30_ranap' => (int) ($thirtyDayRow->ranap ?? 0),
            'ranap_aktif' => $ranapAktif,
            'igd_aktif' => $igdAktif,
            'bed_total' => $bedTotal,
            'bed_kosong' => $bedKosong,
        ];

        return view('livewire.dashboard.kunjungan-ringkasan', compact('summary'));
    }
}
