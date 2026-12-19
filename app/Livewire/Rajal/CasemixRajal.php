<?php

namespace App\Livewire\Rajal;

use App\Http\Controllers\AntrianController;
use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;

class CasemixRajal extends Component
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
        return view('livewire.rajal.casemix-rajal', compact('antrians'))->title('Rekam Medis Rajal');
    }
    public function mount(Request $request)
    {
        $this->tanggalperiksa = $request->tanggalperiksa ?? now()->format('Y-m-d');
    }
    public function syncantrian($kodebooking)
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        if (!$antrian) {
            return flash('Antrian tidak ditemukan.', 'danger');
        }

        $api = new AntrianController();
        $hasResep = $antrian->resepobat()->exists() || $antrian->resepobatdetails()->exists();
        $hasRacikan = $antrian->resepobatdetails()->where('is_racikan', true)->exists();
        $jenisResepBpjs = $antrian->jenisresep ?: (!$hasResep ? 'Tidak ada' : ($hasRacikan ? 'Racikan' : 'Non racikan'));

        $steps = [
            1 => $antrian->taskid1,
            2 => $antrian->taskid2,
            3 => $antrian->taskid3,
            4 => $antrian->taskid4,
            5 => $antrian->taskid5,
        ];

        // Hanya kirim Task 6 & 7 bila ada resep dan waktunya memang terisi
        if ($jenisResepBpjs !== 'Tidak ada') {
            $steps[6] = $antrian->taskid6;
            $steps[7] = $antrian->taskid7;
        }

        $lastRes = null;
        foreach ($steps as $taskId => $waktu) {
            if (empty($waktu)) {
                continue;
            }
            $payload = [
                'kodebooking' => $antrian->kodebooking,
                'taskid' => $taskId,
                'waktu' => Carbon::parse($waktu, 'Asia/Jakarta'),
            ];
            if ($taskId === 5) {
                $payload['jenisresep'] = $jenisResepBpjs;
            }
            $lastRes = $api->update_antrean(new Request($payload));
        }

        $code = $lastRes->metadata->code ?? null;
        $msg = (string) ($lastRes->metadata->message ?? '');
        if ($code == 200 || str_contains($msg, 'sudah ada')) {
            $antrian->sync_antrian = 1;
            $antrian->user5 = auth()->user()->id;
            $antrian->save();
            flash('Sinkronisasi Task ID antrian ' . $antrian->kodebooking . ' berhasil.', 'success');
        } else {
            flash($msg ?: 'Gagal sinkronisasi Task ID ke BPJS.', 'danger');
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
