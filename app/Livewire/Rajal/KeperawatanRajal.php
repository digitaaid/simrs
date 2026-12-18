<?php

namespace App\Livewire\Rajal;

use App\Models\Antrian;
use App\Models\JadwalDokter;
use Carbon\Carbon;
use Livewire\Component;

class KeperawatanRajal extends Component
{
    public $tanggalperiksa, $jadwal;
    public $search = '';

    public function mount()
    {
        $this->tanggalperiksa = request('tanggalperiksa', now()->format('Y-m-d'));
        $this->jadwal = request('jadwal');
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
        $hasTanggal = (bool) $this->tanggalperiksa;
        $searchTerm = trim((string) $this->search);
        $hasSearch = $searchTerm !== '';

        if ($hasTanggal) {
            $jadwals = JadwalDokter::where('hari', Carbon::parse($this->tanggalperiksa)->dayOfWeek)
                ->with(['dokter', 'unit'])
                ->get();
        }

        if ($hasTanggal || $hasSearch) {
            $query = Antrian::query()
                ->whereBetween('antrians.taskid', [0, 7])
                ->when($hasTanggal, fn ($q) => $q->where('antrians.tanggalperiksa', $this->tanggalperiksa))
                ->when($hasTanggal && $this->jadwal, fn ($q) => $q->where('antrians.jadwal_id', $this->jadwal))
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->leftJoin('kunjungans', function ($join) {
                    $join->on('antrians.kodebooking', '=', 'kunjungans.kode')
                        ->whereNull('kunjungans.deleted_at');
                })
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'kunjungan.suratKontrol', 'layanans', 'asesmenrajal', 'pic1', 'pic2'])
                ->select('antrians.*')
                ->filterSearchKeyword($searchTerm);

            if ($hasTanggal) {
                // Antrian yang sudah memiliki kunjungan & taskid >= 3 di atas; lainnya (taskid 0-2 / belum kunjungan) di paling bawah
                $query->orderByRaw('CASE WHEN antrians.kunjungan_id IS NOT NULL AND kunjungans.id IS NOT NULL AND antrians.taskid >= 3 THEN 0 ELSE 1 END ASC')
                    ->orderByRaw('COALESCE(asesmen_rajals.status_asesmen_perawat, 0) ASC')
                    ->orderBy('antrians.taskid', 'desc')
                    ->orderBy('antrians.angkaantrean', 'asc');
            } else {
                $query->orderBy('antrians.tanggalperiksa', 'desc')
                    ->orderBy('antrians.id', 'desc')
                    ->limit(100);
            }

            $antrians = $query->get();
        }

        return view('livewire.rajal.keperawatan-rajal', compact('antrians', 'jadwals'))->title('Pemeriksaan Perawat Rajal');
    }
}
