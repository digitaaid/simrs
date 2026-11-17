<?php

namespace App\Livewire\Pasien;

use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Livewire\Component;

class PasienLabel extends Component
{
    public $nik, $nomorkartu, $norm, $pasien;
    public $identitas = 'norm', $noidentitas;


    public function print_label(Request $request)
    {
        $pasien = Pasien::where('norm', $request->norm)->firstOrFail();
        $pdf = Pdf::loadView('livewire.pasien.etiket-label-pasien', compact('pasien'));
        return $pdf->stream('labelpasien.pdf');
    }

    public function cari()
    {
        $this->validate([
            'noidentitas' => 'required',
        ], [
            'noidentitas.required' => 'Nomor identitas wajib diisi.',
        ]);

        $keyword = trim($this->noidentitas);
        $query = Pasien::query();

        if ($this->identitas === 'nik') {
            $query->where('nik', $keyword);
        } elseif ($this->identitas === 'noka') {
            $query->where('nomorkartu', $keyword);
        } else {
            $query->where('norm', $keyword);
        }

        $pasien = $query->first();
        if ($pasien) {
            $this->pasien = $pasien;
            flash('Data pasien ditemukan', 'success');
        } else {
            $this->pasien = null;
            flash('Data pasien tidak ditemukan', 'danger');
        }
    }
    public function render()
    {
        return view('livewire.pasien.pasien-label')->title('Label Pasien');
    }
}
