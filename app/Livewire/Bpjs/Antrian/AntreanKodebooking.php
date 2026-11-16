<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class AntreanKodebooking extends Component
{
    public $antrian = null;

    public function mount($kodebooking)
    {
        $request = new Request([
            'kodebooking' => $kodebooking,
        ]);
        $api = new AntrianController();
        $res = $api->antrian_kodebooking($request);
        if (($res->metadata->code ?? null) == 200 && !empty($res->response)) {
            $this->antrian = $res->response[0];
        } else {
            flash($res->metadata->message ?? 'Antrian tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.antrean-kodebooking')->title('Antrian Per Kodebooking');
    }
}
