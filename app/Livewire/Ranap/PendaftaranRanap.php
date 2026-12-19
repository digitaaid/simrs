<?php

namespace App\Livewire\Ranap;

use App\Models\Bed;
use App\Models\Kunjungan;
use Livewire\Component;

class PendaftaranRanap extends Component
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
        $query = Kunjungan::with(['units', 'dokters', 'pic1', 'suratKontrol'])
            ->where('jeniskunjungan', 6);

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
                        ->whereDate('tgl_pulang', '>=', $this->tanggal);
                })->orWhere('status', 1);
            });
        }

        $kunjungans = $query->orderByDesc('tgl_masuk')->get();
        return view('livewire.ranap.pendaftaran-ranap', compact('kunjungans', 'beds'))->title('Pasien Rawat Inap');
    }
}
