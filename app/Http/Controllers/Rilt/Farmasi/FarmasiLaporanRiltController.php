<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Farmasi;

use App\Exports\LaporanPengeluaranObatExport;
use App\Exports\RiwayatPengeluaranObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\ResepFarmasi;
use App\Services\LaporanPengeluaranObatService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FarmasiLaporanRiltController extends Controller
{
    public function pengeluaranObat(Request $request, LaporanPengeluaranObatService $service): Response
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $depo = (string) $request->query('depo', '');
        $unitType = (string) $request->query('unitType', '');
        $search = trim((string) $request->query('search', ''));

        $summary = $service->getSummary($bulan, $depo, $unitType, $search);
        $items = $service->getGroupedQuery($bulan, $depo, $unitType, $search)->paginate(25)->withQueryString();

        return Inertia::render('farmasi/LaporanPengeluaranObatIndex', [
            'items' => $items,
            'summary' => $summary,
            'filters' => ['bulan' => $bulan, 'depo' => $depo, 'unitType' => $unitType, 'search' => $search],
        ]);
    }

    public function exportPengeluaranObat(Request $request): BinaryFileResponse
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        return Excel::download(
            new LaporanPengeluaranObatExport($bulan, (string) $request->query('depo', ''), (string) $request->query('unitType', ''), (string) $request->query('search', '')),
            "laporan_pengeluaran_obat_{$bulan}.xlsx"
        );
    }

    public function riwayatPengeluaranObat(Request $request, LaporanPengeluaranObatService $service): Response
    {
        $searchObat = trim((string) $request->query('search_obat', ''));
        $obatId = $request->query('obat_id') ? (int) $request->query('obat_id') : null;
        $tglMulai = (string) $request->query('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tglSelesai = (string) $request->query('tanggal_selesai', now()->format('Y-m-d'));
        $depo = (string) $request->query('depo', '');

        $obats = Obat::when($searchObat !== '', fn ($q) => $q->where('nama', 'like', "%{$searchObat}%"))
            ->orderBy('nama')
            ->limit(30)
            ->get(['id', 'nama', 'satuan', 'stok_aktual']);

        $details = null;
        if ($obatId) {
            $details = $service->getRiwayatPerObatQuery($obatId, $tglMulai, $tglSelesai, $depo, '', '')
                ->paginate(25)
                ->withQueryString();
        }

        return Inertia::render('farmasi/RiwayatPengeluaranObatIndex', [
            'obats' => $obats,
            'details' => $details,
            'filters' => [
                'search_obat' => $searchObat,
                'obat_id' => $obatId,
                'tanggal_mulai' => $tglMulai,
                'tanggal_selesai' => $tglSelesai,
                'depo' => $depo,
            ],
        ]);
    }

    public function exportRiwayatPengeluaranObat(Request $request): BinaryFileResponse
    {
        $obatId = (int) $request->query('obat_id');

        return Excel::download(
            new RiwayatPengeluaranObatExport(
                $obatId,
                (string) $request->query('tanggal_mulai', now()->startOfMonth()->format('Y-m-d')),
                (string) $request->query('tanggal_selesai', now()->format('Y-m-d')),
                (string) $request->query('depo', ''),
                '',
                ''
            ),
            "riwayat_pengeluaran_obat_{$obatId}.xlsx"
        );
    }

    public function laporanObatPasien(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $pencarian = trim((string) $request->query('pencarian', ''));

        $rows = DB::table('resep_obats')
            ->select(['id', 'kode', 'kodebooking', 'norm', 'nama', 'waktu', 'namadokter', 'namaunit', 'status'])
            ->whereNull('deleted_at')
            ->when($pencarian !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$pencarian}%")->orWhere('norm', 'like', "%{$pencarian}%")->orWhere('kode', 'like', "%{$pencarian}%")))
            ->when($pencarian === '', fn ($q) => $q->whereDate('waktu', $tanggal))
            ->orderByDesc('waktu')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('farmasi/LaporanObatPasienIndex', [
            'rows' => $rows,
            'filters' => ['tanggal' => $tanggal, 'pencarian' => $pencarian],
        ]);
    }

    public function laporanResep(Request $request): Response
    {
        $tglAwal = (string) $request->query('tgl_awal', now()->startOfMonth()->format('Y-m-d'));
        $tglAkhir = (string) $request->query('tgl_akhir', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));

        $rows = ResepFarmasi::with('resepfarmasidetails')
            ->whereBetween('waktu', [Carbon::parse($tglAwal)->startOfDay(), Carbon::parse($tglAkhir)->endOfDay()])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")))
            ->orderByDesc('waktu')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (ResepFarmasi $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu?->format('Y-m-d H:i'),
                'norm' => $r->norm,
                'nama' => $r->nama,
                'namadokter' => $r->namadokter,
                'status' => (string) $r->status,
                'total' => (float) $r->resepfarmasidetails->sum('subtotal'),
            ]);

        return Inertia::render('farmasi/LaporanResepIndex', [
            'rows' => $rows,
            'filters' => ['tgl_awal' => $tglAwal, 'tgl_akhir' => $tglAkhir, 'search' => $search],
        ]);
    }
}
