<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class RefJadwalDokter extends Component
{
    public $searchingPoliklinik = false;
    public $kodepoli, $tanggal;
    public $polikliniks = [];
    public $jadwals = [];

    protected function getCachedPolikliniks(): array
    {
        $cached = Cache::get('bpjs_antrian_ref_poli');
        if ($cached !== null) {
            return $cached;
        }

        $api = new AntrianController();
        $res = $api->ref_poli();
        if (($res->metadata->code ?? null) == 200 && is_array($res->response ?? null)) {
            Cache::put('bpjs_antrian_ref_poli', $res->response, now()->addMinutes(30));
            return $res->response;
        }

        return [];
    }

    public function cari()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'kodepoli' => 'required',
        ]);
        $request = new Request([
            'kodepoli' => $this->kodepoli,
            'tanggal' => $this->tanggal,
        ]);
        $api = new AntrianController();
        $res = $api->ref_jadwal_dokter($request);
        $this->jadwals = [];
        if (($res->metadata->code ?? null) == 200) {
            $this->jadwals = $res->response ?? [];
        } else {
            flash($res->metadata->message ?? 'Jadwal dokter tidak ditemukan.', 'danger');
        }
    }

    public function updatedKodepoli($value)
    {
        if (strlen((string) $value) < 2) {
            $this->searchingPoliklinik = false;
            $this->polikliniks = [];
            return;
        }

        $this->searchingPoliklinik = true;
        try {
            $allPolis = $this->getCachedPolikliniks();
            $this->polikliniks = collect($allPolis)
                ->filter(function ($item) use ($value) {
                    return stripos($item->nmsubspesialis ?? '', $value) !== false
                        || stripos($item->kdpoli ?? '', $value) !== false;
                })
                ->map(function ($item) {
                    return [
                        'kode' => $item->kdpoli,
                        'nama' => $item->nmsubspesialis,
                    ];
                })
                ->values()
                ->toArray();
        } catch (\Throwable $th) {
            $this->polikliniks = [];
        }
    }

    public function selectPoliklinik($kodepoli)
    {
        $this->kodepoli = $kodepoli['kode'] ?? $kodepoli;
        $this->searchingPoliklinik = false;
    }

    public function mount()
    {
        $this->tanggal = now()->format('Y-m-d');
        $this->polikliniks = [];
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.ref-jadwal-dokter')->title('Referensi Jadwal Dokter');
    }
}
