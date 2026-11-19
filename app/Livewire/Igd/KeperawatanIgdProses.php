<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use Livewire\Component;

class KeperawatanIgdProses extends Component
{
    public $kunjungan;
    protected $listeners = ['refreshPage' => '$refresh'];
    public function mount($kodebooking)
    {
        $this->kunjungan = Kunjungan::with([
            'pasien',
            'jaminans',
            'units',
            'dokters',
            'pic1',
            'pic2',
            'pic3',
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'observasiigd',
            'observasiigds',
            'dischargeplanningigd',
            'resumemedisigd',
            'riwayatobat',
            'riwayatobatdetails',
            'layanans',
            'resepfarmasidetails',
        ])->where('kode', $kodebooking)->first();
    }
    public function render()
    {
        return view('livewire.igd.keperawatan-igd-proses')->title('Keperawatan IGD Proses');
    }
}
