<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalIdentitasPasien extends Component
{
    public $kunjungan, $antrian;
    public function mount($kunjungan = null, $antrian = null)
    {
        $this->kunjungan = $kunjungan;
        $this->antrian = $antrian;
    }
    public function render()
    {
        return view('livewire.igd.modal-identitas-pasien');
    }
}
