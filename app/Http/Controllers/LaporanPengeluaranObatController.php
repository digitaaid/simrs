<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\LaporanPengeluaranObatService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanPengeluaranObatController extends Controller
{
    public function print(Request $request, LaporanPengeluaranObatService $service)
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $depo = (string) $request->query('depo', '');
        $unitType = (string) $request->query('unitType', '');
        $search = (string) $request->query('search', '');

        $rows = $service->getGroupedQuery($bulan, $depo, $unitType, $search)->get();
        $summary = $service->getSummary($bulan, $depo, $unitType, $search);
        $periodeLabel = Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y');

        $pdf = Pdf::loadView('print.pdf_laporan_pengeluaran_obat', [
            'rows' => $rows,
            'summary' => $summary,
            'bulan' => $bulan,
            'periodeLabel' => $periodeLabel,
            'depo' => $depo,
            'unitType' => $unitType,
            'search' => $search,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_pengeluaran_obat_' . $bulan . '.pdf');
    }

    public function printRiwayat(Request $request, LaporanPengeluaranObatService $service)
    {
        $obatId = (int) $request->query('obat_id', 0);
        $obat = \App\Models\Obat::findOrFail($obatId);

        $tanggalMulai = (string) $request->query('tanggalMulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = (string) $request->query('tanggalSelesai', now()->format('Y-m-d'));
        $depo = (string) $request->query('depo', '');
        $unitType = (string) $request->query('unitType', '');
        $search = (string) $request->query('search', '');

        $rows = $service->buildDetailByObatQuery($obat->id, $tanggalMulai, $tanggalSelesai, $depo, $unitType, $search)->get();
        $summary = $service->getDetailByObatSummary($obat->id, $tanggalMulai, $tanggalSelesai, $depo, $unitType, $search);

        $pdf = Pdf::loadView('print.pdf_riwayat_pengeluaran_obat', [
            'obat' => $obat,
            'rows' => $rows,
            'summary' => $summary,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'depo' => $depo,
            'unitType' => $unitType,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('riwayat_pengeluaran_' . str()->slug($obat->nama) . '.pdf');
    }
}
