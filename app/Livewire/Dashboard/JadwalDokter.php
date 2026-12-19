<?php

namespace App\Livewire\Dashboard;

use App\Models\Antrian;
use App\Models\JadwalDokter as ModelsJadwalDokter;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy(bundle: true)]
class JadwalDokter extends Component
{
    public function render()
    {
        $jadwals = ModelsJadwalDokter::where('hari', now()->dayOfWeek)->get();
        $antrianCounts = Antrian::whereDate('tanggalperiksa', now()->format('Y-m-d'))
            ->where('taskid', '!=', 99)
            ->selectRaw('jadwal_id, COUNT(*) as total')
            ->groupBy('jadwal_id')
            ->pluck('total', 'jadwal_id');

        return view('livewire.dashboard.jadwal-dokter', compact('jadwals', 'antrianCounts'));
    }
}
