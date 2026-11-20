<?php

namespace App\Livewire\Igd;

use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalGeneralConsent extends Component
{
    public $kunjungan;
    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
    }
    public function render()
    {
        return view('livewire.igd.modal-general-consent');
    }
}
