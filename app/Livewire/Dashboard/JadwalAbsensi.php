<?php

namespace App\Livewire\Dashboard;

use App\Models\ShiftPegawai;
use Carbon\Carbon;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class JadwalAbsensi extends Component
{
    public $tanggals, $user, $absensi;
    public function mount()
    {
        $bulan = now()->month;
        $tahun = now()->year;
        $this->user = auth()->user()->load([
            'shift_pegawai' => function ($query) use ($tahun, $bulan) {
                $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);
            },
        ]);
        $jumlahHari = Carbon::createFromDate($tahun, $bulan)->daysInMonth;
        $tanggalBulanIni = [];
        for ($i = 1; $i <= $jumlahHari; $i++) {
            $tanggal = Carbon::createFromDate($tahun, $bulan, $i)->format('Y-m-d');
            $tanggalBulanIni[] = $tanggal;
        }
        $this->tanggals = $tanggalBulanIni;

        $this->absensi = $this->user->shift_pegawai
            ->where('tanggal', now()->format('Y-m-d'))
            ->first();
    }
    public function render()
    {
        return view('livewire.dashboard.jadwal-absensi');
    }
}
