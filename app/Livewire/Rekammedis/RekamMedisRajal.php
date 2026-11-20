<?php

namespace App\Livewire\Rekammedis;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;

class RekamMedisRajal extends Component
{
    public $tanggalperiksa;
    public $search = '';
    public function render()
    {
        $antrians = collect();
        if ($this->tanggalperiksa) {
            $search = '%' . $this->search . '%';
            $antrians = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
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
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
                ->select('antrians.*')
                ->where(function ($query) use ($search) {
                    $query->where('antrians.nama', 'like', $search)
                        ->orWhere('antrians.norm', 'like', $search);
                })
                ->limit(100)
                ->get();
        }
        return view('livewire.rekammedis.rekam-medis-rajal', compact('antrians'))->title('Rekam Medis Rajal');
    }
    public function mount(Request $request)
    {
        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
    }
    public function syncantrian($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        $api = new AntrianController();
        $request = new Request([
            "kodebooking" => $antrian->kodebooking,
            "taskid" =>  3,
            "waktu" => Carbon::parse($antrian->taskid3),
        ]);
        $res = $api->update_antrean($request);
        $request = new Request([
            "kodebooking" => $antrian->kodebooking,
            "taskid" =>  4,
            "waktu" => Carbon::parse($antrian->taskid4),
        ]);
        $res = $api->update_antrean($request);
        $request = new Request([
            "kodebooking" => $antrian->kodebooking,
            "taskid" =>  5,
            "waktu" => Carbon::parse($antrian->taskid5),
        ]);
        $res = $api->update_antrean($request);
        $request = new Request([
            "kodebooking" => $antrian->kodebooking,
            "taskid" =>  6,
            "waktu" => Carbon::parse($antrian->taskid6),
        ]);
        $res = $api->update_antrean($request);
        $request = new Request([
            "kodebooking" => $antrian->kodebooking,
            "taskid" =>  7,
            "waktu" => Carbon::parse($antrian->taskid7),
        ]);
        $res = $api->update_antrean($request);
        if ($res->metadata->code == 200) {
            $antrian->sync_antrian = 1;
            $antrian->user5 = auth()->user()->id;
            $antrian->save();
        } else {
            flash($res->metadata->message, 'danger');
        }
    }
    public function caritanggal()
    {
        $this->validate([
            'tanggalperiksa' => 'required|date',
        ]);
        $this->tanggalperiksa = $this->tanggalperiksa;
    }
}
