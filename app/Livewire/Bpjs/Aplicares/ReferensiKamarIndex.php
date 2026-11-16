<?php

namespace App\Livewire\Bpjs\Aplicares;

use App\Http\Controllers\AplicaresController;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Referensi Kelas Aplicares')]
class ReferensiKamarIndex extends Component
{
    public array $kelas = [];
    public int $totalItems = 0;

    public function loadData(bool $forceRefresh = false): void
    {
        if ($forceRefresh) {
            Cache::forget('bpjs_aplicares_ref_kelas');
        }

        $cached = Cache::get('bpjs_aplicares_ref_kelas');
        if (is_array($cached)) {
            $this->kelas = $cached['list'] ?? [];
            $this->totalItems = (int) ($cached['totalitems'] ?? count($this->kelas));
            return;
        }

        $api = new AplicaresController();
        $res = $api->referensi_kamar();
        $code = data_get($res, 'metadata.code');

        if (in_array($code, [1, 200])) {
            $list = data_get($res, 'response.list', []);
            $this->kelas = json_decode(json_encode($list), true) ?? [];
            $this->totalItems = (int) (data_get($res, 'metadata.totalitems') ?? count($this->kelas));

            Cache::put('bpjs_aplicares_ref_kelas', [
                'list' => $this->kelas,
                'totalitems' => $this->totalItems,
            ], now()->addMinutes(30));

            if ($forceRefresh) {
                flash('Referensi kelas berhasil diperbarui dari server BPJS Aplicares.', 'success');
            }
        } else {
            $this->kelas = [];
            $this->totalItems = 0;
            flash(data_get($res, 'metadata.message', 'Gagal memuat referensi kelas dari Aplicares.'), 'danger');
        }
    }

    public function mount(): void
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.bpjs.aplicares.referensi-kamar-index');
    }
}
