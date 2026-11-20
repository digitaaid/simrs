<?php

namespace App\Livewire\Kasir;

use App\Models\Antrian;
use Illuminate\Http\Request;
use Livewire\Component;

class KasirPembayaran extends Component
{
    public $tanggalperiksa;
    public $search = '';
    public function mount(Request $request)
    {
        $this->tanggalperiksa = $request->tanggalperiksa;
    }
    public function caritanggal()
    {
        $this->validate([
            'tanggalperiksa' => 'required|date',
        ]);
        $this->tanggalperiksa = $this->tanggalperiksa;
    }
    public function render()
    {
        $antrians = collect();
        if ($this->tanggalperiksa) {
            $search = '%' . $this->search . '%';
            $antrians = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->with(['kunjungan.units', 'kunjungan.dokters', 'layanans', 'pic1'])
                ->where(function ($query) use ($search) {
                    $query->where('nama', 'like', $search)
                        ->orWhere('norm', 'like', $search);
                })
                ->orderBy('taskid', 'asc')
                ->get();
        }
        if ($this->search && $this->tanggalperiksa == null) {
            $search = '%' . $this->search . '%';
            $antrians = Antrian::where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
                ->select('antrians.*')
                ->where(function ($query) use ($search) {
                    $query->where('antrians.nama', 'like', $search)
                        ->orWhere('antrians.norm', 'like', $search);
                })
                ->limit(100)
                ->get();
        }
        return view('livewire.kasir.kasir-pembayaran', compact('antrians'))->title('Kasir Pembayaran');
    }
}
