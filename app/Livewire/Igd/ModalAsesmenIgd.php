<?php

namespace App\Livewire\Igd;

use Livewire\Component;

class ModalAsesmenIgd extends Component
{
    public $kunjungan;
    public $keluhan_utama, $riwayat_penyakit, $riwayat_alergi, $riwayat_pengobatan;
    public $skala_nyeri, $sarana_transportasi, $surat_rujukan, $kondisi_kedatangan;

    public function render()
    {
        return view('livewire.igd.modal-asesmen-igd');
    }
}
