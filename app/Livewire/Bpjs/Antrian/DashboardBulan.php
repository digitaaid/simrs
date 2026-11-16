<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class DashboardBulan extends Component
{
    public $tanggal, $waktu = 'rs', $antrians = [];

    public function mount()
    {
        $this->tanggal = now()->format('Y-m');
    }

    public function cari()
    {
        $this->validate([
            'tanggal' => 'required|date_format:Y-m',
            'waktu' => 'required|in:rs,server',
        ]);

        [$tahun, $bulan] = explode('-', $this->tanggal);
        $request = new Request([
            'waktu' => $this->waktu,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
        $this->antrians = [];
        $api = new AntrianController();
        $res = $api->dashboard_bulan($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->antrians = $res->response->list ?? [];
        } else {
            flash($res->metadata->message ?? 'Data dashboard bulanan tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.dashboard-bulan')->title(
            'Dashboard Antrian Bulan'
        );
    }
}
