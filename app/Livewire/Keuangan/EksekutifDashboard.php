<?php

namespace App\Livewire\Keuangan;

use App\Services\KeuanganService;
use Livewire\Component;

class EksekutifDashboard extends Component
{
    public string $preset = 'bulan_ini';
    public string $tgl_awal;
    public string $tgl_akhir;

    public function mount(): void
    {
        $this->applyPreset('bulan_ini');
    }

    public function applyPreset(string $preset): void
    {
        $this->preset = $preset;
        [$this->tgl_awal, $this->tgl_akhir] = match ($preset) {
            'hari_ini' => [now()->toDateString(), now()->toDateString()],
            '7_hari' => [now()->subDays(6)->toDateString(), now()->toDateString()],
            'triwulan' => [now()->startOfQuarter()->toDateString(), now()->toDateString()],
            'tahun_ini' => [now()->startOfYear()->toDateString(), now()->toDateString()],
            default => [now()->startOfMonth()->toDateString(), now()->toDateString()],
        };
    }

    public function updatedTglAwal(): void
    {
        $this->preset = 'custom';
    }

    public function updatedTglAkhir(): void
    {
        $this->preset = 'custom';
    }

    public function render(KeuanganService $service)
    {
        $summary = $service->ringkasanPeriode($this->tgl_awal, $this->tgl_akhir);
        $tren = $service->trenHarian($this->tgl_awal, $this->tgl_akhir);

        return view('livewire.keuangan.eksekutif-dashboard', [
            'summary' => $summary,
            'tren' => $tren,
        ])->title('Eksekutif Dashboard Keuangan');
    }
}
