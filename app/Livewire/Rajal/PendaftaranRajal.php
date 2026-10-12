<?php

namespace App\Livewire\Rajal;

use App\Exports\LaporanKunjungan;
use App\Models\Antrian;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class PendaftaranRajal extends Component
{
    public $tanggalperiksa;
    public $antrians;
    public $search = '';

    public function mount()
    {
        $this->tanggalperiksa = request('tanggalperiksa', now()->format('Y-m-d'));
    }

    public function caritanggal()
    {
        $this->validate([
            'tanggalperiksa' => 'required|date',
        ]);
    }

    public function laporanpendaftaran($tanggal)
    {
        try {
            // Pastikan tanggal terisi
            if (! $this->tanggalperiksa) {
                $this->dispatchBrowserEvent('swal', ['title' => 'Tanggal belum lengkap', 'text' => 'Pilih tanggal awal dan akhir dulu', 'icon' => 'warning']);
                return;
            }
            $filename = 'laporan-kunjungan-' . str_replace(['/', ' '], '-', $tanggal) . '.xlsx';
            return Excel::download(new LaporanKunjungan($tanggal), $filename);
        } catch (\Throwable $th) {
            flash('Mohon maaf ' . $th->getMessage(), 'danger');
        }
    }


    public function render()
    {
        if ($this->tanggalperiksa) {
            $search = '%' . $this->search . '%';
            $this->antrians = Antrian::where('tanggalperiksa', $this->tanggalperiksa)
                ->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('norm', 'like', "%{$search}%");
                })
                ->with(['kunjungan', 'layanans', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('taskid', 'asc')
                ->get();
        } elseif ($this->search) {
            $search = '%' . $this->search . '%';
            $this->antrians = Antrian::where('taskid', '>=', 3)
                ->where('taskid', '!=', 99)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->with(['kunjungan', 'layanans', 'kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal', 'pic1'])
                ->orderBy('taskid', 'asc')
                ->select('antrians.*')
                ->where(function ($query) use ($search) {
                    $query->where('antrians.nama', 'like', "%{$search}%")
                        ->orWhere('antrians.norm', 'like', "%{$search}%");
                })
                ->get();
        }

        return view('livewire.rajal.pendaftaran-rajal')->title('Pendaftaran Rawat Jalan');
    }
}
