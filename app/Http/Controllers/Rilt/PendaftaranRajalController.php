<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Exports\LaporanPendaftaranExport;
use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Services\Rilt\PendaftaranRajalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PendaftaranRajalController extends Controller
{
    public function __construct(
        protected PendaftaranRajalService $service
    ) {}

    /**
     * Tampilkan halaman daftar antrian Pendaftaran Rawat Jalan (RILT).
     */
    public function index(Request $request): Response
    {
        $data = $this->service->getIndexData([
            'tanggalperiksa' => $request->query('tanggalperiksa'),
            'jadwal' => $request->query('jadwal'),
            'search' => $request->query('search'),
            'filterJenis' => $request->query('filterJenis'),
            'filterStatus' => $request->query('filterStatus'),
            'sortBy' => $request->query('sortBy', 'taskid'),
            'sortDirection' => $request->query('sortDirection', 'asc'),
        ]);

        return Inertia::render('rajal/PendaftaranRajalIndex', $data);
    }

    /**
     * Toggle flag Frista / Fingerprint / KESSAN pada kunjungan.
     */
    public function toggleFlag(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'field' => ['required', 'string', 'in:frista,fingerprint,kessan'],
        ]);

        $result = $this->service->toggleKunjunganFlag($kunjungan, $validated['field']);

        return back()->with('success', $result['message']);
    }

    /**
     * Ambil data rekap Laporan WA Poli Rajal (JSON).
     */
    public function laporanWa(Request $request): JsonResponse
    {
        $tanggal = $request->query('tanggalperiksa') ? (string) $request->query('tanggalperiksa') : null;
        $jadwal = $request->query('jadwal') ? (string) $request->query('jadwal') : null;

        return response()->json(
            $this->service->getLaporanWaData($tanggal, $jadwal)
        );
    }

    /**
     * Unduh laporan pendaftaran Excel.
     */
    public function export(Request $request): BinaryFileResponse|RedirectResponse
    {
        $tanggalperiksa = $request->query('tanggalperiksa') ? (string) $request->query('tanggalperiksa') : null;
        $jadwal = $request->query('jadwal') ? (string) $request->query('jadwal') : null;
        $search = (string) $request->query('search', '');
        $filterJenis = (string) $request->query('filterJenis', '');
        $filterStatus = (string) $request->query('filterStatus', '');

        if (! $tanggalperiksa && trim($search) === '') {
            return back()->with('error', 'Pilih tanggal periksa terlebih dahulu sebelum mengunduh laporan.');
        }

        $tglLabel = $tanggalperiksa ?: now()->format('Y-m-d');
        $filename = 'laporan-pendaftaran-'.str_replace(['/', ' '], '-', $tglLabel).'.xlsx';

        return Excel::download(
            new LaporanPendaftaranExport(
                $tanggalperiksa,
                $jadwal,
                $search,
                $filterJenis,
                $filterStatus
            ),
            $filename
        );
    }
}
