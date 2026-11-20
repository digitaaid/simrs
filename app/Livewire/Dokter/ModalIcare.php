<?php

namespace App\Livewire\Dokter;

use App\Http\Controllers\IcareController;
use App\Models\Antrian;
use App\Models\Integration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalIcare extends Component
{
    public $nomorkartu, $kodedokter, $url;
    public $icare = false;
    public $message;
    public function mount(Antrian $antrian)
    {
        if (env('ICARE_JKN') && $antrian->jenispasien == "JKN") {
            $this->icare = true;
            // $this->nomorkartu = '0001007012981';
            // $this->kodedokter = '431997';
            $api = new IcareController();
            $request = new Request([
                'nomorkartu' => $antrian->nomorkartu,
                'kodedokter' => $antrian->kodedokter,
            ]);
            $res = $api->icare($request);
            if ($res->metadata->code == 200) {
                $this->url = $res->response->url;
                // flash($res->metadata->message, 'success');
            } else {
                $this->message = $res->metadata->message;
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
