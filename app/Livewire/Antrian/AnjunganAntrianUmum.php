<?php

namespace App\Livewire\Antrian;

use Livewire\Attributes\Url;
use Livewire\Component;

class AnjunganAntrianUmum extends Component
{
    #[Url]
    public $pasienbaru;

    public function render()
    {
        return view('livewire.antrian.anjungan-antrian-umum')->layout('components.layouts.layout_anjungan');
    }
}
