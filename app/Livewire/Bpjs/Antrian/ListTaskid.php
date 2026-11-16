<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class ListTaskid extends Component
{
    public $kodebooking, $taskid = [];

    public function cari()
    {
        $this->validate([
            'kodebooking' => 'required',
        ]);
        $request = new Request([
            'kodebooking' => $this->kodebooking,
        ]);
        $this->taskid = [];
        $api = new AntrianController();
        $res = $api->taskid_antrean($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->taskid = $res->response ?? [];
        } else {
            flash($res->metadata->message ?? 'Data Task ID tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.list-taskid')->title('List Taskid');
    }
}
