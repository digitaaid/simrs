<?php

namespace App\Livewire\Rekammedis;

use App\Models\Bed;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class RekamMedisRanap extends Component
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
        $beds = Bed::select(['id', 'status'])->get();

        $relations = [
            'pasien',
            'units',
            'dokters',
            'beds',
            'pic1',
            'pic2',
            'asesmenranap',
            'cppt_ranap',
            'resume_ranap',
            'resume_keperawatan_ranap',
            'layanans',
            'resepfarmasidetails',
        ];
        if (Schema::hasTable('discharge_planning_ranaps')) {
            $relations[] = 'discharge_planning_ranap';
        }

        $query = Kunjungan::with($relations)->where('jeniskunjungan', 6);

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
                $q->where(function ($sub) {
                    $sub->whereDate('tgl_masuk', '<=', $this->tanggal)
                        ->where(function ($p) {
                            $p->whereDate('tgl_pulang', '>=', $this->tanggal)
                                ->orWhereNull('tgl_pulang');
                        });
                })->orWhere('status', 1);
            });
        }

        $kunjungans = $query->orderByDesc('tgl_masuk')->get();

        return view('livewire.rekammedis.rekam-medis-ranap', compact('kunjungans', 'beds'))
            ->title('RM Rawat Inap - Rekam Medis & Casemix');
    }
}
