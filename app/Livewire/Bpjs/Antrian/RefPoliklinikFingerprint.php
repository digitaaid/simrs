<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class RefPoliklinikFingerprint extends Component
{
    public $polikliniks = [];

    public function mount()
    {
        $cached = Cache::get('bpjs_antrian_ref_poli_fp');
        if ($cached !== null) {
            $this->polikliniks = $cached;
            return;
        }

        $api = new AntrianController();
        $res = $api->ref_poli_fingerprint();
        if (($res->metadata->code ?? null) == 200 && is_array($res->response ?? null)) {
            $this->polikliniks = $res->response;
            Cache::put('bpjs_antrian_ref_poli_fp', $this->polikliniks, now()->addMinutes(30));
        } else {
            $this->polikliniks = [];
            flash($res->metadata->message ?? 'Gagal memuat referensi poliklinik fingerprint.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.ref-poliklinik-fingerprint')
            ->title('Referensi Poliklinik Fingerprint');
    }
}
