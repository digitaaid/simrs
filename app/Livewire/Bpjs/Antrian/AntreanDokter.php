<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class AntreanDokter extends Component
{
    public $antrians = [];
    public $kodepoli, $kodedokter, $hari, $jampraktek;

    public function mount()
    {
        $this->kodepoli = request('kodepoli');
        $this->kodedokter = request('kodedokter');
        $this->hari = request('hari');
        $this->jampraktek = request('jampraktek');

        if ($this->kodepoli && $this->kodedokter && $this->hari && $this->jampraktek) {
            $this->cari();
        }
    }

    public function cari()
    {
        $this->validate([
            'kodepoli' => 'required',
            'kodedokter' => 'required',
            'hari' => 'required',
            'jampraktek' => 'required',
        ]);

        $api = new AntrianController();
        $request = new Request([
            'kodepoli' => $this->kodepoli,
            'kodedokter' => $this->kodedokter,
            'hari' => $this->hari,
            'jampraktek' => $this->jampraktek,
        ]);
        $this->antrians = [];
        $res = $api->antrian_poliklinik($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->antrians = $res->response ?? [];
            flash($res->metadata->message ?? 'Data antrean ditemukan.', 'success');
        } else {
            flash($res->metadata->message ?? 'Antrean dokter tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.antrean-dokter')->title('Antrean Dokter Poliklinik');
    }
}
