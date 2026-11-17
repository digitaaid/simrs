<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring Data Klaim')]
class MonitoringDataKlaim extends Component
{
    use InteractsWithVclaim;

    public string $tanggal = '';
    public string $jenispelayanan = '2';
    public string $statusklaim = '1';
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
            'statusklaim' => 'required|in:1,2,3',
        ]);

        $this->kunjungans = [];
        $res = $this->callVclaim('monitoring_data_klaim', [
            'jenisPelayanan' => $this->jenispelayanan,
            'tanggalPulang' => $this->tanggal,
            'statusKlaim' => $this->statusklaim,
        ], flashSuccess: true);

        if (data_get($res, 'metadata.code') == 200) {
            $this->kunjungans = $this->toArrayList(data_get($res, 'response.klaim', []));
        }
    }

    #[Computed]
    public function filteredKlaims(): array
    {
        if (trim($this->search) === '') {
            return $this->kunjungans;
        }

        $q = mb_strtolower(trim($this->search));
        return array_values(array_filter($this->kunjungans, function ($item) use ($q) {
            return str_contains(mb_strtolower($item['noSEP'] ?? ''), $q)
                || str_contains(mb_strtolower($item['noFPK'] ?? ''), $q)
                || str_contains(mb_strtolower(data_get($item, 'peserta.noKartu', '')), $q)
                || str_contains(mb_strtolower(data_get($item, 'peserta.nama', '')), $q)
                || str_contains(mb_strtolower(data_get($item, 'Inacbg.kode', '')), $q);
        }));
    }

    #[Computed]
    public function summary(): array
    {
        $items = $this->filteredKlaims;
        $totalPengajuan = 0;
        $totalTarifRS = 0;
        $totalSetujui = 0;

        foreach ($items as $item) {
            $totalPengajuan += (float) data_get($item, 'biaya.byPengajuan', 0);
            $totalTarifRS += (float) data_get($item, 'biaya.byTarifRS', 0);
            $totalSetujui += (float) data_get($item, 'biaya.bySetujui', 0);
        }

        return [
            'count' => count($items),
            'byPengajuan' => $totalPengajuan,
            'byTarifRS' => $totalTarifRS,
            'bySetujui' => $totalSetujui,
        ];
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.monitoring-data-klaim');
    }
}
