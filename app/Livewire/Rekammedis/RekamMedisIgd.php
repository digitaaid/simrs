<?php

namespace App\Livewire\Rekammedis;

use App\Models\Kunjungan;
use Livewire\Component;

class RekamMedisIgd extends Component
{
    public $tanggal;
    public $search = '';

    public function mount()
    {
        $this->tanggal = request('tanggal', now()->format('Y-m-d'));
    }

    public function render()
    {
        $this->tanggal = $this->tanggal ?? now()->format('Y-m-d');
        $query = Kunjungan::with([
            'pasien',
            'units',
            'dokters',
            'pic1',
            'pic2',
            'triaseigd',
            'asesmenigd',
            'asesmenkeperawatanigd',
            'dischargeplanningigd',
            'resumemedisigd',
            'layanans',
            'resepfarmasidetails',
        ])->where('jeniskunjungan', 5);

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('norm', 'like', $search)
                    ->orWhere('kode', 'like', $search)
                    ->orWhereHas('pasien', function ($pasienQuery) use ($search) {
                        $pasienQuery->where('nik', 'like', $search);
                    });
            })->limit(100);
        } elseif ($this->tanggal) {
            $query->where(function ($q) {
                $q->whereDate('tgl_masuk', '<=', $this->tanggal)
                    ->where(function ($sub) {
                        $sub->whereDate('tgl_pulang', '>=', $this->tanggal)
                            ->orWhereNull('tgl_pulang');
                    });
            });
        }

        $kunjungans = $query->orderByDesc('tgl_masuk')->get();

        return view('livewire.rekammedis.rekam-medis-igd', compact('kunjungans'))->title('RM IGD - Rekam Medis & Casemix');
    }
}
