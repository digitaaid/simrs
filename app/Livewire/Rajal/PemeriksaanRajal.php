<?php

namespace App\Livewire\Rajal;

use App\Models\Antrian;
use App\Models\JadwalDokter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;

class PemeriksaanRajal extends Component
{
    public $tanggalperiksa, $jadwal;
    public $search = '';
    public function mount(Request $request)
    {
        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
        $this->jadwal = $request->jadwal;
    }
    public function cariantrian()
    {
        $this->validate([
            'tanggalperiksa' => 'required|date',
            'jadwal' => 'required',

        ]);
        $this->tanggalperiksa = $this->tanggalperiksa;
        $this->jadwal = $this->jadwal;
    }
    public function render()
    {
        $antrians = collect();
        $jadwals = collect();
        if ($this->tanggalperiksa) {
            $search = '%' . $this->search . '%';
            $jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();
            $antrians = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->where('jadwal_id', "like", "%" . $this->jadwal . "%")
                ->where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('taskid', 'asc')
                ->orderBy('asesmen_rajals.status_asesmen_dokter', 'asc')
                ->select('antrians.*')
                ->where(function ($query) use ($search) {
                    $query->where('antrians.nama', 'like', $search)
                        ->orWhere('antrians.norm', 'like', $search);
                })
                ->get();
        }
        if ($this->search && $this->tanggalperiksa == null) {
            $search = '%' . $this->search . '%';
            $antrians = Antrian::where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('taskid', 'asc')
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
                ->select('antrians.*')
                ->where(function ($query) use ($search) {
                    $query->where('antrians.nama', 'like', $search)
                        ->orWhere('antrians.norm', 'like', $search);
                })
                ->limit(100)
                ->get();
        }
        return view('livewire.rajal.pemeriksaan-rajal', compact('antrians', 'jadwals'))->title('Pemeriksaan Dokter Rajal');
    }
}

