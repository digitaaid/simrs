<?php

namespace App\Livewire\Pendaftaran;

use App\Models\Antrian;
use Carbon\Carbon;
use Livewire\Component;

class DashboardPendaftaran extends Component
{
    public $totalPasien = 0, $pasienJkn = 0, $pasienNonJkn = 0;
    public $arrayHariBulanIni, $jumlahAntrianPerTanggaljkn, $jumlahAntrianPerTanggalumum;
    public $antrianjkn = [];
    public $antrianumum = [];
    public function mount()
    {
        $baseQuery = Antrian::where('taskid', '>=', 3)
            ->where('taskid', '!=', 99)
            ->has('kunjungan');

        $totals = (clone $baseQuery)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN jenispasien = 'JKN' THEN 1 ELSE 0 END) as jkn, SUM(CASE WHEN jenispasien = 'NON-JKN' THEN 1 ELSE 0 END) as non_jkn")
            ->first();

        $this->totalPasien = (int) ($totals->total ?? 0);
        $this->pasienJkn = (int) ($totals->jkn ?? 0);
        $this->pasienNonJkn = (int) ($totals->non_jkn ?? 0);

        $tahunSaatIni = now()->year;
        $bulanSaatIni = now()->month;
        $jumlahHari = now()->daysInMonth;
        $this->arrayHariBulanIni = range(1, $jumlahHari);

        $bulanan = (clone $baseQuery)
            ->whereYear('created_at', $tahunSaatIni)
            ->selectRaw('MONTH(created_at) as bulan, jenispasien, COUNT(*) as jumlah')
            ->groupByRaw('MONTH(created_at), jenispasien')
            ->get();

        $antrianUmumBulan = array_fill(0, 12, 0);
        $antrianJknBulan = array_fill(0, 12, 0);
        foreach ($bulanan as $row) {
            $indexBulan = (int) $row->bulan - 1;
            if ($indexBulan >= 0 && $indexBulan < 12) {
                if ($row->jenispasien === 'NON-JKN') {
                    $antrianUmumBulan[$indexBulan] = (int) $row->jumlah;
                } elseif ($row->jenispasien === 'JKN') {
                    $antrianJknBulan[$indexBulan] = (int) $row->jumlah;
                }
            }
        }
        $this->antrianumum = $antrianUmumBulan;
        $this->antrianjkn = $antrianJknBulan;

        $harian = (clone $baseQuery)
            ->whereYear('created_at', $tahunSaatIni)
            ->whereMonth('created_at', $bulanSaatIni)
            ->selectRaw('DAY(created_at) as hari, jenispasien, COUNT(*) as jumlah')
            ->groupByRaw('DAY(created_at), jenispasien')
            ->get();

        $antrianUmumHari = array_fill(0, $jumlahHari, 0);
        $antrianJknHari = array_fill(0, $jumlahHari, 0);
        foreach ($harian as $row) {
            $indexTanggal = (int) $row->hari - 1;
            if ($indexTanggal >= 0 && $indexTanggal < $jumlahHari) {
                if ($row->jenispasien === 'NON-JKN') {
                    $antrianUmumHari[$indexTanggal] = (int) $row->jumlah;
                } elseif ($row->jenispasien === 'JKN') {
                    $antrianJknHari[$indexTanggal] = (int) $row->jumlah;
                }
            }
        }
        $this->jumlahAntrianPerTanggalumum = $antrianUmumHari;
        $this->jumlahAntrianPerTanggaljkn = $antrianJknHari;
    }
    public function render()
    {
        // $antrianjkn =  [65, 59, 80, 81, 56, 55, 40];
        return view('livewire.pendaftaran.dashboard-pendaftaran')->title('Dashboard');
    }
}
