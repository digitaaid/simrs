<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring Data Kunjungan')]
class MonitoringDataKunjungan extends Component
{
    use InteractsWithVclaim;

    public string $tanggal = '';
    public string $jenispelayanan = '2';
    public string $search = '';
    public array $kunjungans = [];

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function cari(): void
    {
        $this->validate([
            'tanggal' => 'required|date',
            'jenispelayanan' => 'required|in:1,2',
        ]);

        $this->kunjungans = [];
        $res = $this->callVclaim('monitoring_data_kunjungan', [
            'jenispelayanan' => $this->jenispelayanan,
            'tanggal' => $this->tanggal,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->kunjungans = $this->toArrayList(data_get($res, 'response.sep', []));
        }
    }

    #[Computed]
    public function filteredKunjungans(): array
    {
        if (trim($this->search) === '') {
            return $this->kunjungans;
        }

        $q = mb_strtolower(trim($this->search));
        return array_values(array_filter($this->kunjungans, function ($item) use ($q) {
            return str_contains(mb_strtolower($item['noSep'] ?? ''), $q)
                || str_contains(mb_strtolower($item['noKartu'] ?? ''), $q)
                || str_contains(mb_strtolower($item['nama'] ?? ''), $q)
                || str_contains(mb_strtolower($item['poli'] ?? ''), $q)
                || str_contains(mb_strtolower($item['diagnosa'] ?? ''), $q);
        }));
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.monitoring-data-kunjungan');
    }
}
