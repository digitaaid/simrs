<?php

namespace App\Livewire\Dokter;

use App\Http\Controllers\IcareController;
use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(isolate: true, bundle: false)]
class ModalIcare extends Component
{
    public $nomorkartu, $kodedokter, $url;
    public $icare = false;
    public $message;
    public function mount(Antrian $antrian)
    {
        if (config('bpjs.icare_jkn') && $antrian->jenispasien == "JKN") {
            $this->icare = true;
            $cacheKey = 'icare_jkn:' . md5((string) $antrian->nomorkartu . '|' . (string) $antrian->kodedokter);
            $cached = Cache::get($cacheKey);

            if (is_array($cached) && !empty($cached['url'])) {
                $this->url = $cached['url'];
                return;
            }

            $api = new IcareController();
            $request = new Request([
                'nomorkartu' => $antrian->nomorkartu,
                'kodedokter' => $antrian->kodedokter,
            ]);
            $res = $api->icare($request);
            if (($res->metadata->code ?? null) == 200) {
                $this->url = $res->response->url;
                Cache::put($cacheKey, ['url' => $this->url], now()->addMinutes(5));
            } else {
                $this->message = $res->metadata->message ?? 'Gagal memuat I-Care JKN.';
            }
        } else {
            $this->icare = false;
        }
    }
    public function render()
    {
        return view('livewire.dokter.modal-icare');
    }
}
