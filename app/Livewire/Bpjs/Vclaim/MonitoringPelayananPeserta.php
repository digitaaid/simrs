<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring Pelayanan Peserta')]
class MonitoringPelayananPeserta extends Component
{
    use InteractsWithVclaim;

    public string $nomorkartu = '';
    public string $tanggalMulai = '';
    public string $tanggalAkhir = '';
    public array $kunjungans = [];

    public function mount(): void
    {
        $this->tanggalMulai = now()->subDays(90)->format('Y-m-d');
        $this->tanggalAkhir = now()->format('Y-m-d');
    }

    public function cari(): void
    {
        $this->validate([
            'nomorkartu' => 'required',
            'tanggalMulai' => 'required|date',
            'tanggalAkhir' => 'required|date|after_or_equal:tanggalMulai',
        ]);

        $this->kunjungans = [];
        $res = $this->callVclaim('monitoring_pelayanan_peserta', [
            'nomorkartu' => trim($this->nomorkartu),
            'tanggalMulai' => $this->tanggalMulai,
            'tanggalAkhir' => $this->tanggalAkhir,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->kunjungans = $this->toArrayList(data_get($res, 'response.histori', []));
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.monitoring-pelayanan-peserta');
    }
}
