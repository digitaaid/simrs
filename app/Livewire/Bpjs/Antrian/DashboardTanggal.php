<?php

namespace App\Livewire\Bpjs\Antrian;

use App\Http\Controllers\AntrianController;
use Illuminate\Http\Request;
use Livewire\Component;

class DashboardTanggal extends Component
{
    public $tanggal, $waktu = 'rs', $antrians = [];

    public function mount()
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function cari()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required|in:rs,server',
        ]);
        $request = new Request([
            'tanggal' => $this->tanggal,
            'waktu' => $this->waktu,
        ]);
        $this->antrians = [];
        $api = new AntrianController();
        $res = $api->dashboard_tanggal($request);
        if (($res->metadata->code ?? null) == 200) {
            $this->antrians = $res->response->list ?? [];
        } else {
            flash($res->metadata->message ?? 'Data dashboard tidak ditemukan.', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.bpjs.antrian.dashboard-tanggal')->title(
            'Dashboard Tanggal Antrian'
        );
    }
}
