<?php

namespace App\Livewire\Igd;

use App\Models\AsesmenRajal;
use App\Models\ResepObatDetail;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class ModalIdentitasPasien extends Component
{
    public $kunjungan, $antrian, $pasien;
    public function mount($kunjungan = null, $antrian = null, $pasien = null)
    {
        if ($kunjungan) {
            $kunjungan->loadMissing(['pasien', 'jaminans', 'units', 'dokters']);
        }
        if ($antrian) {
            $antrian->loadMissing(['pasien', 'kunjungan.jaminans', 'kunjungan.units', 'kunjungan.dokters']);
            if (!$antrian->relationLoaded('asesmenrajal')) {
                $antrian->setRelation('asesmenrajal', AsesmenRajal::where('antrian_id', (string) $antrian->id)->first());
            }
            $antrian->loadCount(['resepfarmasidetails']);
            $antrian->setAttribute('resepobatdetails_count', ResepObatDetail::where('antrian_id', (string) $antrian->id)->count());
        }
        $this->kunjungan = $kunjungan;
        $this->antrian = $antrian;
        $this->pasien = $pasien ?? $kunjungan?->pasien ?? $antrian?->pasien;
    }
    public function render()
    {
        return view('livewire.igd.modal-identitas-pasien');
    }
}
