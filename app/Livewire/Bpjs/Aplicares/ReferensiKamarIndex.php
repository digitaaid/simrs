<?php

namespace App\Livewire\Bpjs\Aplicares;

use App\Http\Controllers\AplicaresController;
use Livewire\Component;

class ReferensiKamarIndex extends Component
{
    public $kelas = [];
    public function mount()
    {
        $api = new AplicaresController();
        $res  = $api->referensi_kamar();
        if ($res->metadata->code) {
            $this->kelas = $res->response->list;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }
    public function render()
    {
        return view('livewire.bpjs.aplicares.referensi-kamar-index')->title('Referensi Kelas');
    }
}
