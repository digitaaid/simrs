<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class RefPoliklinik extends Component
{
    public $polikliniks = [];

    public function loadData($forceRefresh = false)
    {
        if ($forceRefresh) {
            Cache::forget('bpjs_antrian_ref_poli');
        }

        $cached = Cache::get('bpjs_antrian_ref_poli');
        if ($cached !== null) {
            $this->polikliniks = $cached;
            return;
        }

        $api = new AntrianController();
        $res = $api->ref_poli();
        if (($res->metadata->code ?? null) == 200 && is_array($res->response ?? null)) {
            $this->polikliniks = $res->response;
            Cache::put('bpjs_antrian_ref_poli', $this->polikliniks, now()->addMinutes(30));
        } else {
            $this->polikliniks = [];
            flash($res->metadata->message ?? 'Gagal memuat referensi poliklinik BPJS.', 'danger');
        }
    }

    public function mount()
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.ref-poliklinik')->title('Referensi Poliklinik');
    }
}
