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
    public $keluhan_utama, $tekanan_darah, $nadi, $pernafasan, $suhu, $spo2;
    public $gcs_e, $gcs_v, $gcs_m, $pupil_kanan, $pupil_kiri, $refleks_cahaya, $akral;
    public $tinggi_badan, $berat_badan, $alergi_obat, $alergi_makanan, $alergi_lainnya, $golongan_darah, $rhesus;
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
