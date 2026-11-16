<?php

namespace App\Livewire\Igd;

use App\Models\Kunjungan;
use Livewire\Component;

class KeperawatanIgd extends Component
{
    public $tanggal;
    public $kunjungans = [];
    public $search = '';
    public function mount()
    {
        $this->tanggal = request('tanggal', now()->format('Y-m-d'));
    }
    public function render()
    {
        $this->tanggal = $this->tanggal ?? now()->format('Y-m-d');
        $query = Kunjungan::with(['units', 'dokters', 'pic1'])
            ->where('jeniskunjungan', 5);

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', $search)
                    ->orWhere('norm', 'like', $search)
                    ->orWhere('kode', 'like', $search)
                    ->orWhere('nik', 'like', $search);
            });
        } elseif ($this->tanggal) {
            $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereDate('tgl_masuk', '<=', $this->tanggal)
                        ->whereDate('tgl_pulang', '>=', $this->tanggal);
                })->orWhere('status', 1);
            });
        }

        $this->kunjungans = $query->orderByDesc('tgl_masuk')->get();
        return view('livewire.igd.keperawatan-igd')->title('Keperawatan IGD');
    }
}
