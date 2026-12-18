<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring Klaim Jasa Raharja')]
class MonitoringKlaimJasaRaharja extends Component
{
    use InteractsWithVclaim;

    public string $tanggalmulai = '';
    public string $tanggalakhir = '';
    public string $jenispelayanan = '2';
    public array $kunjungans = [];

    public function mount(): void
    {
        $this->tanggalmulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalakhir = now()->format('Y-m-d');
    }

    public function cari(): void
    {
        $this->validate([
            'tanggalmulai' => 'required|date',
            'tanggalakhir' => 'required|date|after_or_equal:tanggalmulai',
            'jenispelayanan' => 'required|in:1,2',
        ]);

        $this->kunjungans = [];
        $res = $this->callVclaim('monitoring_klaim_jasaraharja', [
            'jenisPelayanan' => $this->jenispelayanan,
            'tanggalMulai' => $this->tanggalmulai,
            'tanggalAkhir' => $this->tanggalakhir,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $items = data_get($res, 'response.jaminan') ?? data_get($res, 'response.sep', []);
            $this->kunjungans = $this->toArrayList($items);
        }
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.monitoring-klaim-jasa-raharja');
    }
}
