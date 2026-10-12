<?php

namespace App\Livewire\Igd;

use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Pasien;
use App\Models\Unit;
use Illuminate\Http\Request;
use Livewire\Component;

class ModalTriaseIgd extends Component
{
    public $kunjungan;
    public $triase;
    public function mount($kunjungan)
    {
        $this->kunjungan = $kunjungan;
    }
    public function render()
    {
        return view('livewire.igd.modal-triase-igd');
    }
    public function simpanTriase()
    {
        $this->validate([
            'keluhan' => 'required',
        ]);

        return flash("Data triase berhasil disimpan", 'success');
    }
}
