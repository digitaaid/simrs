<?php

namespace App\Livewire\Ranap;

use App\Models\Kunjungan;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class KeperawatanRanapProses extends Component
{
    public $kunjungan;
    protected $listeners = ['refreshPage' => '$refresh'];

    public function mount($kodebooking)
    {
        $relations = [
            'pasien',
            'jaminans',
            'units',
            'dokters',
            'beds',
            'pic1',
            'pic2',
            'pic3',
            'asesmenranap',
            'perintah_lisan_ranap',
            'cppt_ranap',
            'implementasi_evaluasi_ranap',
            'resume_keperawatan_ranap',
            'resume_ranap',
            'penunjangOrders',
            'layanans',
            'resepfarmasidetails',
        ];
        if (Schema::hasTable('hand_over_ranaps')) {
            $relations[] = 'hand_over_ranap';
        }
        if (Schema::hasTable('discharge_planning_ranaps')) {
            $relations[] = 'discharge_planning_ranap';
        }
        if (Schema::hasTable('grafik_ranaps')) {
            $relations[] = 'grafik_ranap';
        }

        $this->kunjungan = Kunjungan::with($relations)->where('kode', $kodebooking)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.ranap.keperawatan-ranap-proses')->title('Keperawatan Rawat Inap Proses');
    }
}
