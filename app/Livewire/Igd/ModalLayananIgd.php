<?php

namespace App\Livewire\Igd;

use App\Livewire\Perawat\ModalLayananTindakan;
use Livewire\Attributes\Lazy;

#[Lazy(bundle: true)]
class ModalLayananIgd extends ModalLayananTindakan
{
    public function render()
    {
        return view('livewire.rajal.modal-layanan-tindakan', [
            'klasifikasiOptions' => array_keys(self::EKLAIM_TARIF_RS_MAP),
        ]);
    }
}
