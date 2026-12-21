<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\KasirShift;
use App\Models\KeuanganPembayaran;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Services\KasirShiftService;
use App\Services\KeuanganService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class KasirRiltController extends Controller
{
    /**
     * Halaman Pelayanan Kasir Terpadu (Shift & Antrean Kunjungan).
     */
    public function index(Request $request, KasirShiftService $shiftService): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $unit = (string) $request->query('unit', '');
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $activeShift = $shiftService->getActiveShift();
        $activeShiftSummary = $activeShift ? $shiftService->hitungRingkasanShift($activeShift) : null;

        $baseQuery = Kunjungan::with(['units', 'dokters', 'jaminans', 'pic4', 'layanans', 'resepfarmasidetails'])
            ->where('status', '!=', 99);

        if ($unit === 'rajal') {
            $baseQuery->whereIn('jeniskunjungan', [1, 2, 3, 4]);
        } elseif ($unit === 'ranap') {
            $baseQuery->where('jeniskunjungan', 6);
        } elseif ($unit === 'igd') {
            $baseQuery->where('jeniskunjungan', 5);
        } else {
            $baseQuery->whereIn('jeniskunjungan', [1, 2, 3, 4, 5, 6]);
        }

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('norm', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('sep', 'like', "%{$search}%")
                    ->orWhere('nomorkartu', 'like', "%{$search}%");
            });
        } else {
            $baseQuery->where(function ($q) use ($tanggal) {
                $q->whereDate('tgl_masuk', $tanggal)
                    ->orWhere(function ($sub) use ($tanggal) {
                        $sub->whereIn('jeniskunjungan', [5, 6])
                            ->where(function ($ranap) use ($tanggal) {
                                $ranap->where(function ($s) use ($tanggal) {
                                    $s->whereDate('tgl_masuk', '<=', $tanggal)
                                        ->whereDate('tgl_pulang', '>=', $tanggal);
                                })->orWhere('status', 1);
                            });
                    });
            });
        }

        $kpiRows = (clone $baseQuery)->get(['id', 'user4']);
        $kpi = [
            'total' => $kpiRows->count(),
            'belum' => $kpiRows->whereNull('user4')->count(),
            'sudah' => $kpiRows->whereNotNull('user4')->count(),
        ];

        $kunjungans = $baseQuery
            ->when($status === 'belum', fn ($q) => $q->whereNull('user4'))
            ->when($status === 'sudah', fn ($q) => $q->whereNotNull('user4'))
            ->orderByDesc('tgl_masuk')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Kunjungan $k) => [
                'id' => $k->id,
                'kode' => $k->kode,
                'norm' => $k->norm,
                'nama' => $k->nama,
                'tgl_masuk' => $k->tgl_masuk?->format('Y-m-d H:i'),
                'unit' => $k->units?->nama ?? $k->unit,
                'dokter' => $k->dokters?->nama ?? $k->dokter,
                'jaminan' => $k->jaminans?->nama ?? $k->jaminan,
                'total_layanan' => (float) $k->layanans->sum('subtotal'),
                'total_farmasi' => (float) $k->resepfarmasidetails->sum('subtotal'),
                'verifikasi' => $k->user4 !== null,
                'kasir_pic' => $k->pic4?->name,
            ]);

        $shifts = KasirShift::with(['laporan', 'user', 'closedBy'])
            ->orderByDesc('waktu_buka')
            ->limit(15)
            ->get()
            ->map(fn (KasirShift $s) => [
                'id' => $s->id,
                'kode_shift' => $s->kode_shift,
                'status' => $s->status,
                'waktu_buka' => $s->waktu_buka?->format('Y-m-d H:i'),
                'waktu_tutup' => $s->waktu_tutup?->format('Y-m-d H:i'),
                'modal_awal' => (float) $s->modal_awal,
                'saldo_aktual' => (float) ($s->saldo_aktual ?? 0),
                'petugas' => $s->user?->name,
                'laporan_id' => $s->laporan?->id,
                'kode_laporan' => $s->laporan?->kode_laporan,
            ]);

        return Inertia::render('keuangan/PelayananKasir', [
            'activeShift' => $activeShift ? [
                'id' => $activeShift->id,
                'kode_shift' => $activeShift->kode_shift,
                'waktu_buka' => $activeShift->waktu_buka?->format('Y-m-d H:i'),
                'modal_awal' => (float) $activeShift->modal_awal,
                'summary' => $activeShiftSummary,
            ] : null,
            'kunjungans' => $kunjungans,
            'kpi' => $kpi,
            'shifts' => $shifts,
            'filters' => [
                'tanggal' => $tanggal,
                'unit' => $unit,
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Buka shift kasir baru.
     */
    public function openShift(Request $request, KasirShiftService $service): RedirectResponse
    {
        $data = $request->validate([
            'modal_awal' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $shift = $service->openShift((float) $data['modal_awal'], $data['catatan'] ?? '');

            return back()->with('success', "Shift Kasir {$shift->kode_shift} berhasil dibuka.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Tutup shift kasir aktif.
     */
    public function closeShift(Request $request, KasirShiftService $service): RedirectResponse
    {
        $data = $request->validate([
            'saldo_aktual' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $shift = $service->getActiveShift();
        if (! $shift) {
            return back()->with('error', 'Tidak ada shift kasir aktif.');
        }

        try {
            $laporan = $service->closeShift($shift, (float) $data['saldo_aktual'], $data['catatan'] ?? '');

            return back()->with('success', "Kasir ditutup. Laporan {$laporan->kode_laporan} dibuat.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menutup kasir: '.$e->getMessage());
        }
    }

    /**
     * Halaman rincian & verifikasi billing kasir per kunjungan.
     */
    public function proses(string $kodebooking, KasirShiftService $shiftService): Response
    {
        $kunjungan = Kunjungan::with(['pasien', 'jaminans', 'units', 'dokters', 'pic4'])
            ->where('kode', $kodebooking)
            ->firstOrFail();

        $layanans = $kunjungan->episodeLayanans()->get()->map(fn ($l) => [
            'id' => $l->id,
            'nama' => $l->nama,
            'jumlah' => (int) ($l->jumlah ?? 1),
            'harga' => (float) ($l->harga ?? 0),
            'subtotal' => (float) ($l->subtotal ?? 0),
            'verified' => $l->tgl_verifikasi !== null,
        ]);

        $reseps = $kunjungan->episodeResepDetails()->get()->map(fn ($r) => [
            'id' => $r->id,
            'nama' => $r->nama,
            'jumlah' => (float) ($r->jumlah ?? 1),
            'harga' => (float) ($r->harga ?? 0),
            'subtotal' => (float) ($r->subtotal ?? 0),
        ]);

        $pembayaran = KeuanganPembayaran::where('kunjungan_id', $kunjungan->id)
            ->where('status', '!=', 'BATAL')
            ->latest('id')
            ->first();

        return Inertia::render('keuangan/KasirProses', [
            'kunjungan' => [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'tgl_masuk' => $kunjungan->tgl_masuk?->format('Y-m-d H:i'),
                'unit' => $kunjungan->units?->nama ?? $kunjungan->unit,
                'dokter' => $kunjungan->dokters?->nama ?? $kunjungan->dokter,
                'jaminan' => $kunjungan->jaminans?->nama ?? $kunjungan->jaminan,
                'verifikasi' => $kunjungan->user4 !== null,
            ],
            'layanans' => $layanans,
            'reseps' => $reseps,
            'totalLayanan' => (float) $layanans->sum('subtotal'),
            'totalFarmasi' => (float) $reseps->sum('subtotal'),
            'activeShift' => $shiftService->getActiveShift() !== null,
            'pembayaran' => $pembayaran ? [
                'id' => $pembayaran->id,
                'no_kwitansi' => $pembayaran->no_kwitansi,
                'status' => $pembayaran->status,
                'total_tagihan' => (float) $pembayaran->total_tagihan,
                'jumlah_bayar' => (float) $pembayaran->jumlah_bayar,
            ] : null,
        ]);
    }

    /**
     * Verifikasi billing kasir & catat pembayaran otomatis ke jurnal.
     */
    public function verifikasi(Request $request, string $kodebooking, KasirShiftService $shiftService, KeuanganService $keuanganService): RedirectResponse
    {
        $kunjungan = Kunjungan::with(['jaminans', 'units', 'antrian'])->where('kode', $kodebooking)->firstOrFail();

        $activeShift = $shiftService->getActiveShift();
        if (! $activeShift) {
            return back()->with('error', 'Kasir masih CLOSED. Silakan lakukan Open Kasir terlebih dahulu.');
        }

        $now = now();
        $userId = $request->user()->id;
        $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();

        DB::transaction(function () use ($now, $userId, $episodeIds, $activeShift, $kunjungan, $keuanganService, $request): void {
            Kunjungan::whereIn('id', $episodeIds)->update([
                'user4' => $userId,
                'kasir_shift_id' => $activeShift->id,
            ]);

            if ($kunjungan->antrian) {
                $kunjungan->antrian->update(['user4' => $userId]);
            }

            Layanan::whereIn('kunjungan_id', $episodeIds)
                ->whereNull('tgl_verifikasi')
                ->update([
                    'tgl_verifikasi' => $now,
                    'tgl_transaksi' => $now,
                ]);

            $alreadyPaid = KeuanganPembayaran::where('kunjungan_id', $kunjungan->id)
                ->where('status', '!=', 'BATAL')
                ->exists();

            if (! $alreadyPaid) {
                $totalLayanan = (float) $kunjungan->episodeLayanans()->sum('subtotal');
                $totalFarmasi = (float) $kunjungan->episodeResepDetails()->sum('subtotal');
                $grandTotal = $totalLayanan + $totalFarmasi;
                $sumber = match ((string) $kunjungan->jeniskunjungan) {
                    '5' => 'igd',
                    '6' => 'ranap',
                    default => 'rajal',
                };
                $jaminanNama = strtoupper((string) ($kunjungan->jaminans?->nama ?? $kunjungan->jaminan ?? ''));
                $isBpjs = str_contains($jaminanNama, 'BPJS') || str_contains($jaminanNama, 'JKN');

                $pembayaran = KeuanganPembayaran::create([
                    'no_kwitansi' => KeuanganPembayaran::generateNoKwitansi($sumber),
                    'tanggal_bayar' => $now,
                    'sumber' => $sumber,
                    'kunjungan_id' => $kunjungan->id,
                    'kode_kunjungan' => $kunjungan->kode,
                    'norm' => $kunjungan->norm,
                    'nama_pasien' => $kunjungan->nama ?? '-',
                    'jaminan_kode' => $kunjungan->jaminan,
                    'nama_jaminan' => $kunjungan->jaminans?->nama ?? $kunjungan->jaminan ?? 'Umum',
                    'unit_nama' => $kunjungan->units?->nama ?? strtoupper($sumber),
                    'total_layanan' => $totalLayanan,
                    'total_farmasi' => $totalFarmasi,
                    'diskon' => 0,
                    'total_tagihan' => $grandTotal,
                    'jumlah_bayar' => $isBpjs ? 0 : $grandTotal,
                    'kembalian' => 0,
                    'sisa_piutang' => $isBpjs ? $grandTotal : 0,
                    'metode_bayar' => $isBpjs ? 'BPJS' : 'TUNAI',
                    'status' => $isBpjs && $grandTotal > 0 ? 'PIUTANG' : 'LUNAS',
                    'user_id' => $userId,
                    'kasir_shift_id' => $activeShift->id,
                    'pic' => $request->user()->name,
                ]);

                $keuanganService->postingPembayaranKeJurnal($pembayaran);
            }
        });

        return back()->with('success', "Billing kunjungan {$kunjungan->kode} berhasil diverifikasi.");
    }
}
