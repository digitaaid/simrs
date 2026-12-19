<?php

namespace App\Http\Controllers;

use App\Models\ResepKemoterapi;
use Barryvdh\DomPDF\Facade\Pdf;

class KemoterapiController extends Controller
{
    public function print(string $kode)
    {
        $resep = ResepKemoterapi::with(['pasien', 'kunjungan.units', 'kunjungan.dokters', 'details.obat'])
            ->where('kode', $kode)
            ->firstOrFail();

        $pdf = Pdf::loadView('print.pdf_resep_kemoterapi', [
            'resep' => $resep,
            'pasien' => $resep->pasien,
            'kunjungan' => $resep->kunjungan,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('resep_kemoterapi_' . $resep->kode . '.pdf');
    }
}
