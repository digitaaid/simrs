<?php

namespace App\Livewire\Dokter;

use App\Models\Antrian;
use App\Models\AsesmenRajal;
use App\Models\ResepObatDetail;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalResumeRajal extends Component
{
    public $antrian;

    protected function loadAntrianRelations(Antrian $antrian): Antrian
    {
        $antrian->load([
            'pasien',
            'kunjungan.units',
            'kunjungan.dokters',
            'units',
            'dokters',
            'resepfarmasidetails',
        ]);
        $antrian->setRelation('asesmenrajal', AsesmenRajal::where('antrian_id', (string) $antrian->id)->first());
        $antrian->setRelation('resepobatdetails', ResepObatDetail::where('antrian_id', (string) $antrian->id)->get());

        return $antrian;
    }

    public function mount(Antrian $antrian)
    {
        $this->antrian = $this->loadAntrianRelations($antrian);
    }

    #[On('refreshPage')]
    #[On('modalPemeriksaanPerawat')]
    #[On('modalPemeriksaanDokter')]
    public function refreshResume()
    {
        if ($this->antrian) {
            $fresh = Antrian::find($this->antrian->id) ?? $this->antrian;
            $this->antrian = $this->loadAntrianRelations($fresh);
        }
    }

    public function render()
    {
        return view('livewire.dokter.modal-resume-rajal');
    }
}
