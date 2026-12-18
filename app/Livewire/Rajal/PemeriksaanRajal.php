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
        ]);
    }

    public function caritanggal()
    {
        if (trim((string) $this->search) !== '') {
            $this->tanggalperiksa = null;
            $this->jadwal = null;
        } elseif (!$this->tanggalperiksa) {
            $this->tanggalperiksa = now()->format('Y-m-d');
        }
    }

    public function resetFilter()
    {
        $this->tanggalperiksa = now()->format('Y-m-d');
        $this->jadwal = null;
        $this->search = '';
    }

    public function render()
    {
        $antrians = collect();
        $jadwals = collect();
        $hasTanggal = !empty($this->tanggalperiksa);
        $searchTerm = trim((string) $this->search);
        $hasSearch = $searchTerm !== '';

        if ($hasTanggal) {
            $jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();
        }

        if ($hasTanggal || $hasSearch) {
            $query = Antrian::query()
                ->where('antrians.taskid', '>=', 3)
                ->where('antrians.taskid', '!=', 99)
                ->whereNotNull('antrians.kunjungan_id')
                ->whereHas('kunjungan')
                ->when($hasTanggal, function ($q) {
                    $q->where('antrians.tanggalperiksa', $this->tanggalperiksa);
                })
                ->when($hasTanggal && $this->jadwal, function ($q) {
                    $q->where('antrians.jadwal_id', $this->jadwal);
                })
                ->filterSearchKeyword($searchTerm)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'asesmenrajal', 'pic1'])
                ->select('antrians.*');

            if ($hasTanggal) {
                $query->orderBy('antrians.taskid', 'asc')
                    ->orderBy('asesmen_rajals.status_asesmen_dokter', 'asc');
            } else {
                $query->orderBy('antrians.tanggalperiksa', 'desc')
                    ->orderBy('antrians.id', 'desc')
                    ->limit(100);
            }

            $antrians = $query->get();
        }

        return view('livewire.rajal.pemeriksaan-rajal', compact('antrians', 'jadwals'))->title('Pemeriksaan Dokter Rajal');
    }
}

