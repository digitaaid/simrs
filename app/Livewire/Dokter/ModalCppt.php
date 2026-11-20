<?php

namespace App\Livewire\Dokter;

use App\Models\Antrian;
use App\Models\Kunjungan;
use App\Models\Pasien;
use Livewire\Attributes\Lazy;
use Livewire\Component;
use Livewire\WithPagination;

#[Lazy(bundle: true)]
class ModalCppt extends Component
{
    use WithPagination;
    public  $pasien;
    public function mount(Antrian $antrian)
    {
        $this->pasien = $antrian->pasien;
    }
    public function render()
    {
        $kunjungans = null;
        if ($this->pasien) {
            $kunjungans = Kunjungan::where('norm', $this->pasien->norm)
                ->with('asesmenrajal', 'antrian', 'resepobat', 'resepobatdetails', 'units', 'dokters')
                ->orderBy('tgl_masuk', 'desc')
                ->paginate(2);
        }
        return view('livewire.dokter.modal-cppt', compact('kunjungans'));
    }
}
