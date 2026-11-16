<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class AntreanTanggal extends Component
{
    public $tanggal, $antrians = [], $taskid = [], $antrian = null;
    public $formAntrian = false;

    public function mount()
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function lihat($kodebooking)
    {
        $request = new Request([
            'kodebooking' => $kodebooking,
        ]);
        $this->antrian = null;
        $this->taskid = [];
        $this->formAntrian = true;
        $api = new AntrianController();

        $res = $api->antrian_kodebooking($request);
        if (($res->metadata->code ?? null) == 200 && !empty($res->response)) {
            $this->antrian = $res->response[0];
        } else {
            flash($res->metadata->message ?? 'Detail antrian tidak ditemukan.', 'danger');
            return;
        }

        $resTask = $api->taskid_antrean($request);
        if (($resTask->metadata->code ?? null) == 200) {
            $this->taskid = $resTask->response ?? [];
        } else {
            flash($resTask->metadata->message ?? 'Task ID tidak ditemukan.', 'danger');
        }
    }

    public function form()
    {
        $this->formAntrian = !$this->formAntrian;
    }

    public function cari()
    {
        $this->validate([
            'tanggal' => 'required|date',
        ]);
        $request = new Request([
            'tanggal' => $this->tanggal,
        ]);
        $this->antrians = [];
        $api = new AntrianController();
        $res = $api->antrian_tanggal($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->antrians = $res->response ?? [];
        } else {
            flash($res->metadata->message ?? 'Data antrian tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.antrean-tanggal')->title(
            'Antrian Per Tanggal'
        );
    }
}
