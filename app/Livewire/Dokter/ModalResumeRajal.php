<?php

namespace App\Livewire\Dokter;

use App\Models\Antrian;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalResumeRajal extends Component
{
    public $antrian;

    public function mount(Antrian $antrian)
    {
        $this->antrian = $antrian->load([
            'pasien',
            'kunjungan.units',
            'kunjungan.dokters',
            'units',
            'dokters',
            'asesmenrajal',
            'resepobatdetails',
            'resepfarmasidetails',
        ]);
    }

    #[On('refreshPage')]
    #[On('modalPemeriksaanPerawat')]
    #[On('modalPemeriksaanDokter')]
    public function refreshResume()
    {
        if ($this->antrian) {
            $this->antrian = Antrian::with([
                'pasien',
                'kunjungan.units',
                'kunjungan.dokters',
                'units',
                'dokters',
                'asesmenrajal',
                'resepobatdetails',
                'resepfarmasidetails',
            ])->find($this->antrian->id) ?? $this->antrian;
        }
    }

    public function render()
    {
        return view('livewire.dokter.modal-resume-rajal');
    }
}
