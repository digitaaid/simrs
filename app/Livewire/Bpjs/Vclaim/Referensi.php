<?php

namespace App\Livewire\Bpjs\Vclaim;

use App\Livewire\Bpjs\Vclaim\Concerns\InteractsWithVclaim;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Referensi VClaim BPJS')]
class Referensi extends Component
{
    use InteractsWithVclaim;

    public bool $searchingDiagnosa = false;
    public bool $searchingProcedure = false;
    public bool $searchingFaskes = false;
    public bool $searchingPoliklinik = false;
    public bool $searchingDokter = false;
    public bool $searchingProvinsi = false;
    public bool $searchingKabupaten = false;
    public bool $searchingKecamatan = false;

    public string $diagnosa = '';
    public string $procedure = '';
    public string $poliklinik = '';
    public string $jenisfaskes = '2';
    public string $faskes = '';
    public string $dokter = '';
    public string $tanggal = '';
    public string $jenispelayanan = '2';
    public string $provinsi = '';
    public string $kabupaten = '';
    public string $kecamatan = '';

    public array $diagnosas = [];
    public array $procedures = [];
    public array $polikliniks = [];
    public array $faskess = [];
    public array $dokters = [];
    public array $provinsis = [];
    public array $kabupatens = [];
    public array $kecamatans = [];

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function updatedDiagnosa(): void
    {
        if (mb_strlen(trim($this->diagnosa)) < 3) {
            $this->searchingDiagnosa = false;
            $this->diagnosas = [];
            return;
        }
        $this->searchingDiagnosa = true;
        $this->diagnosas = $this->fetchRef('ref_diagnosa', ['diagnosa' => trim($this->diagnosa)], 'response.diagnosa');
    }

    public function updatedProcedure(): void
    {
        if (mb_strlen(trim($this->procedure)) < 3) {
            $this->searchingProcedure = false;
            $this->procedures = [];
            return;
        }
        $this->searchingProcedure = true;
        $this->procedures = $this->fetchRef('ref_procedure', ['procedure' => trim($this->procedure)], 'response.procedure');
    }

    public function updatedFaskes(): void
    {
        $this->validate(['jenisfaskes' => 'required|in:1,2']);
        if (mb_strlen(trim($this->faskes)) < 3) {
            $this->searchingFaskes = false;
            $this->faskess = [];
            return;
        }
        $this->searchingFaskes = true;
        $this->faskess = $this->fetchRef('ref_faskes', [
            'nama' => trim($this->faskes),
            'jenisfaskes' => $this->jenisfaskes,
        ], 'response.faskes');
    }

    public function updatedPoliklinik(): void
    {
        if (mb_strlen(trim($this->poliklinik)) < 3) {
            $this->searchingPoliklinik = false;
            $this->polikliniks = [];
            return;
        }
        $this->searchingPoliklinik = true;
        $this->polikliniks = $this->fetchRef('ref_poliklinik', ['poliklinik' => trim($this->poliklinik)], 'response.poli');
    }

    public function updatedDokter(): void
    {
        $this->validate([
            'poliklinik' => 'required|min:3',
            'jenispelayanan' => 'required|in:1,2',
            'tanggal' => 'required|date',
        ]);
        if (mb_strlen(trim($this->dokter)) < 2) {
            $this->searchingDokter = false;
            $this->dokters = [];
            return;
        }
        $this->searchingDokter = true;
        $list = $this->fetchRef('ref_dpjp', [
            'kodespesialis' => trim($this->poliklinik),
            'jenispelayanan' => $this->jenispelayanan,
            'tanggal' => $this->tanggal,
        ], 'response.list');

        $this->dokters = $this->filterByNama($list, $this->dokter);
    }

    public function updatedProvinsi(): void
    {
        if (trim($this->provinsi) === '') {
            $this->searchingProvinsi = false;
            $this->provinsis = [];
            return;
        }
        $this->searchingProvinsi = true;
        $list = Cache::remember('vclaim_ref_provinsi', now()->addDay(), function () {
            return $this->fetchRef('ref_provinsi', [], 'response.list');
        });
        $this->provinsis = $this->filterByNama($list, $this->provinsi);
    }

    public function updatedKabupaten(): void
    {
        $this->validate(['provinsi' => 'required']);
        if (trim($this->kabupaten) === '') {
            $this->searchingKabupaten = false;
            $this->kabupatens = [];
            return;
        }
        $this->searchingKabupaten = true;
        $kodeProv = trim($this->provinsi);
        $list = Cache::remember("vclaim_ref_kabupaten_{$kodeProv}", now()->addDay(), function () use ($kodeProv) {
            return $this->fetchRef('ref_kabupaten', ['kodeprovinsi' => $kodeProv], 'response.list');
        });
        $this->kabupatens = $this->filterByNama($list, $this->kabupaten);
    }

    public function updatedKecamatan(): void
    {
        $this->validate(['kabupaten' => 'required']);
        if (trim($this->kecamatan) === '') {
            $this->searchingKecamatan = false;
            $this->kecamatans = [];
            return;
        }
        $this->searchingKecamatan = true;
        $kodeKab = trim($this->kabupaten);
        $list = Cache::remember("vclaim_ref_kecamatan_{$kodeKab}", now()->addDay(), function () use ($kodeKab) {
            return $this->fetchRef('ref_kecamatan', ['kodekabupaten' => $kodeKab], 'response.list');
        });
        $this->kecamatans = $this->filterByNama($list, $this->kecamatan);
    }

    public function selectDiagnosa(array $item): void
    {
        $this->diagnosa = $item['kode'];
        $this->searchingDiagnosa = false;
        $this->diagnosas = [];
    }

    public function selectProcedure(array $item): void
    {
        $this->procedure = $item['kode'];
        $this->searchingProcedure = false;
        $this->procedures = [];
    }

    public function selectFaskes(array $item): void
    {
        $this->faskes = $item['kode'];
        $this->searchingFaskes = false;
        $this->faskess = [];
    }

    public function selectPoliklinik(array $item): void
    {
        $this->poliklinik = $item['kode'];
        $this->searchingPoliklinik = false;
        $this->polikliniks = [];
    }

    public function selectDokter(array $item): void
    {
        $this->dokter = $item['kode'];
        $this->searchingDokter = false;
        $this->dokters = [];
    }

    public function selectProvinsi(array $item): void
    {
        $this->provinsi = $item['kode'];
        $this->searchingProvinsi = false;
        $this->provinsis = [];
        $this->reset(['kabupaten', 'kabupatens', 'kecamatan', 'kecamatans']);
        $this->searchingKabupaten = false;
        $this->searchingKecamatan = false;
    }

    public function selectKabupaten(array $item): void
    {
        $this->kabupaten = $item['kode'];
        $this->searchingKabupaten = false;
        $this->kabupatens = [];
        $this->reset(['kecamatan', 'kecamatans']);
        $this->searchingKecamatan = false;
    }

    public function selectKecamatan(array $item): void
    {
        $this->kecamatan = $item['kode'];
        $this->searchingKecamatan = false;
        $this->kecamatans = [];
    }

    private function fetchRef(string $endpoint, array $params, string $responsePath): array
    {
        $res = $this->callVclaim($endpoint, $params, flashSuccess: false, flashError: false);
        if (data_get($res, 'metadata.code') != 200) {
            return [];
        }

        $items = data_get($res, $responsePath, []);
        return collect($items)->map(fn ($item) => [
            'kode' => data_get($item, 'kode', ''),
            'nama' => data_get($item, 'nama', ''),
        ])->values()->toArray();
    }

    private function filterByNama(array $list, string $keyword): array
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return $list;
        }
        return array_values(array_filter($list, fn ($item) => stripos($item['nama'] ?? '', $keyword) !== false));
    }

    public function render()
    {
        return view('livewire.bpjs.vclaim.referensi');
    }
}
