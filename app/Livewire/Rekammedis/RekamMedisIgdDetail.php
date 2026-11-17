<?php

namespace App\Livewire\Rekammedis;

use App\Models\Kunjungan;
use Livewire\Component;

class RekamMedisIgdDetail extends Component
{
    public $kunjungan;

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
            'dischargeplanningigd',
            'resumemedisigd',
            'diagnosas',
            'lokasiHistories',
            'penunjangOrders',
            'layanans',
            'resepobat.resepobatdetails',
            'resepfarmasi.resepfarmasidetails',
            'resepfarmasidetails',
        ])->where('kode', $kodebooking)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.rekammedis.rekam-medis-igd-detail')
            ->title('Detail RM IGD - ' . ($this->kunjungan?->nama ?? ''));
    }
}
