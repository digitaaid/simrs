<?php

namespace App\Livewire\Rekammedis;

use App\Models\Kunjungan;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class RekamMedisRanapEdit extends Component
{
    public $kunjungan;
    protected $listeners = ['modalCppt', 'modalSEP', 'modalSK', 'modalLayanan', 'formKunjungan', 'formPasien', 'refreshPage' => '$refresh'];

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

    public function batal()
    {
        if ($this->kunjungan) {
            $this->kunjungan->update([
                'status' => 99,
                'user1' => auth()->user()->id,
            ]);
            flash('Kunjungan Pasien ' . $this->kunjungan->nama . ' telah dibatalkan.', 'success');
            return redirect()->to(route('rekammedis.ranap') . '?tanggal=' . ($this->kunjungan->tgl_masuk ? \Carbon\Carbon::parse($this->kunjungan->tgl_masuk)->format('Y-m-d') : now()->format('Y-m-d')));
        }
    }

    public function render()
    {
        return view('livewire.rekammedis.rekam-medis-ranap-edit')
            ->title('Rekam Medis Rawat Inap - ' . ($this->kunjungan?->nama ?? ''));
    }
}
