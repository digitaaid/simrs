<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class RefDokter extends Component
{
    public $dokters = [];

    public function loadData($forceRefresh = false)
    {
        if ($forceRefresh) {
            Cache::forget('bpjs_antrian_ref_dokter');
        }

        $cached = Cache::get('bpjs_antrian_ref_dokter');
        if ($cached !== null) {
            $this->dokters = $cached;
            return;
        }

        $api = new AntrianController();
        $res = $api->ref_dokter();
        if (($res->metadata->code ?? null) == 200 && is_array($res->response ?? null)) {
            $this->dokters = $res->response;
            Cache::put('bpjs_antrian_ref_dokter', $this->dokters, now()->addMinutes(30));
        } else {
            $this->dokters = [];
            flash($res->metadata->message ?? 'Gagal memuat referensi dokter BPJS.', 'danger');
        }
    }

    public function mount()
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.ref-dokter')
            ->title('Referensi Dokter');
    }
}
