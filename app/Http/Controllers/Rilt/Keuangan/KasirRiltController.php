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
    private function authorizeKasir(Request $request): void
    {
        abort_unless(
            $request->user()?->hasAnyPermission(['kasir', 'rajal-kasir', 'ranap-kasir', 'igd-kasir', 'keuangan']),
            403,
            'Anda tidak memiliki akses ke halaman Pelayanan Kasir.'
        );
    }

    /**
     * Halaman Pelayanan Kasir Terpadu (Shift & Antrean Kunjungan).
     */
    public function index(Request $request, KasirShiftService $shiftService): Response
    {
        $this->authorizeKasir($request);

        $tab = (string) $request->query('tab', 'pelayanan');
        $tab = in_array($tab, ['pelayanan', 'laporan'], true) ? $tab : 'pelayanan';
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $unit = (string) $request->query('unit', '');
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $activeShift = $shiftService->getActiveShift();
        $activeShiftSummary = $activeShift ? $shiftService->hitungRingkasanShift($activeShift) : null;

        $baseQuery = Kunjungan::query()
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

        $kpiRow = (clone $baseQuery)
            ->toBase()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN user4 IS NULL THEN 1 ELSE 0 END) as belum, SUM(CASE WHEN user4 IS NOT NULL THEN 1 ELSE 0 END) as sudah')
            ->first();
        $kpi = [
            'total' => (int) ($kpiRow->total ?? 0),
            'belum' => (int) ($kpiRow->belum ?? 0),
            'sudah' => (int) ($kpiRow->sudah ?? 0),
        ];

        $kunjungans = $baseQuery
            ->with(['units', 'dokters', 'jaminans', 'pic4'])
            ->withSum('layanans', 'subtotal')
            ->withSum('resepfarmasidetails', 'subtotal')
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
                'tgl_masuk' => $this->formatDateTime($k->tgl_masuk),
                'jeniskunjungan' => (string) $k->jeniskunjungan,
                'status_kunjungan' => (string) $k->status,
                'unit' => $k->units?->nama ?? $k->unit,
                'dokter' => $k->dokters?->nama ?? $k->dokter,
                'jaminan' => $k->jaminans?->nama ?? $k->penjamin ?? $k->jaminan ?? '-',
                'total_layanan' => (float) ($k->layanans_sum_subtotal ?? 0),
                'total_farmasi' => (float) ($k->resepfarmasidetails_sum_subtotal ?? 0),
                'verifikasi' => $k->user4 !== null,
                'kasir_pic' => $k->pic4?->name,
            ]);

        $shifts = KasirShift::with(['laporan', 'user', 'closedBy', 'pembayarans' => fn ($q) => $q->where('status', '!=', 'BATAL')->orderByDesc('tanggal_bayar')])
            ->orderByDesc('waktu_buka')
            ->paginate(15, ['*'], 'shift_page')
            ->withQueryString()
            ->through(fn (KasirShift $s) => [
                'id' => $s->id,
                'user_id' => $s->user_id,
                'kode_shift' => $s->kode_shift,
                'status' => $s->status,
                'waktu_buka' => $s->waktu_buka?->format('Y-m-d H:i'),
                'waktu_tutup' => $s->waktu_tutup?->format('Y-m-d H:i'),
                'modal_awal' => (float) $s->modal_awal,
                'saldo_aktual' => (float) ($s->saldo_aktual ?? 0),
                'saldo_sistem' => (float) ($s->laporan?->saldo_sistem ?? ($s->status === 'OPEN' ? ($shiftService->hitungRingkasanShift($s)['saldo_sistem'] ?? 0) : 0)),
                'selisih_kas' => (float) ($s->laporan?->selisih_kas ?? 0),
                'jumlah_transaksi' => (int) ($s->laporan?->jumlah_transaksi ?? $s->pembayarans->count()),
                'total_penerimaan' => (float) ($s->laporan?->total_penerimaan ?? $s->pembayarans->sum('jumlah_bayar')),
                'total_tagihan' => (float) ($s->laporan?->total_tagihan ?? $s->pembayarans->sum('total_tagihan')),
                'total_tunai' => (float) ($s->laporan?->total_tunai ?? 0),
                'total_non_tunai' => (float) ($s->laporan?->total_non_tunai ?? 0),
                'total_bpjs' => (float) ($s->laporan?->total_bpjs ?? 0),
                'petugas' => $s->user?->name,
                'closed_by_name' => $s->closedBy?->name,
                'laporan_id' => $s->laporan?->id,
                'kode_laporan' => $s->laporan?->kode_laporan,
                'pembayarans' => $s->pembayarans->map(fn (KeuanganPembayaran $p) => [
                    'id' => $p->id,
                    'no_kwitansi' => $p->no_kwitansi,
                    'tanggal_bayar' => $p->tanggal_bayar?->format('Y-m-d H:i'),
                    'sumber' => $p->sumber,
                    'kode_kunjungan' => $p->kode_kunjungan,
                    'nama_pasien' => $p->nama_pasien,
                    'metode_bayar' => $p->metode_bayar,
                    'total_tagihan' => (float) $p->total_tagihan,
                    'jumlah_bayar' => (float) $p->jumlah_bayar,
                ])->values(),
            ]);

        return Inertia::render('keuangan/PelayananKasir', [
            'tab' => $tab,
            'currentUserId' => (int) $request->user()?->id,
            'activeShift' => $activeShift ? [
                'id' => $activeShift->id,
                'kode_shift' => $activeShift->kode_shift,
                'nama_kasir' => $activeShift->user?->name ?? $request->user()?->name,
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
        $this->authorizeKasir($request);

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
        $this->authorizeKasir($request);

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
    public function proses(Request $request, string $kodebooking, KasirShiftService $shiftService): Response
    {
        $this->authorizeKasir($request);

        $tanggal = (string) $request->query('tanggal', '');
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
            'klasifikasi' => $r->klasifikasi ?? null,
            'jumlah' => (float) ($r->jumlah ?? 1),
            'harga' => (float) ($r->harga ?? 0),
            'diskon' => (float) ($r->diskon ?? 0),
            'subtotal' => (float) ($r->subtotal ?? 0),
        ]);

        $pembayaran = KeuanganPembayaran::where('kunjungan_id', $kunjungan->id)
            ->where('status', '!=', 'BATAL')
            ->latest('id')
            ->first();

        return Inertia::render('keuangan/KasirProses', [
            'tanggalBack' => $tanggal,
            'kunjungan' => [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'gender' => $kunjungan->gender,
                'tgl_lahir' => $this->formatDateOnly($kunjungan->tgl_lahir),
                'tgl_masuk' => $this->formatDateTime($kunjungan->tgl_masuk),
                'tgl_pulang' => $this->formatDateTime($kunjungan->tgl_pulang),
                'sep' => $kunjungan->sep,
                'status' => (string) $kunjungan->status,
                'unit' => $kunjungan->units?->nama ?? $kunjungan->unit,
                'dokter' => $kunjungan->dokters?->nama ?? $kunjungan->dokter,
                'jaminan' => $kunjungan->jaminans?->nama ?? $kunjungan->penjamin ?? $kunjungan->jaminan ?? '-',
                'verifikasi' => $kunjungan->user4 !== null,
                'verifikator' => $kunjungan->pic4?->name,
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
        $this->authorizeKasir($request);

        $kunjungan = Kunjungan::with(['jaminans', 'units', 'antrian'])->where('kode', $kodebooking)->firstOrFail();

        $activeShift = $shiftService->getActiveShift();
        if (! $activeShift) {
            return back()->with('error', 'Kasir masih CLOSED. Silakan lakukan Open Kasir terlebih dahulu.');
        }

        $now = now();
        $userId = $request->user()->id;
        $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();

        DB::transaction(function () use ($now, $userId, $episodeIds, $activeShift, $kunjungan, $keuanganService, $request): void {
            Kunjungan::whereKey($kunjungan->id)->lockForUpdate()->first();

            $updatedKunjungan = Kunjungan::whereIn('id', $episodeIds)->update([
                'user4' => $userId,
                'kasir_shift_id' => $activeShift->id,
            ]);

            if ($kunjungan->antrian) {
                $kunjungan->antrian->update(['user4' => $userId]);
            }

            $updatedLayanan = Layanan::whereIn('kunjungan_id', $episodeIds)
                ->whereNull('tgl_verifikasi')
                ->update([
                    'tgl_verifikasi' => $now,
                    'tgl_transaksi' => $now,
                ]);

            activity('DB - Kunjungan')
                ->causedBy($request->user())
                ->performedOn($kunjungan)
                ->withProperties([
                    'action' => 'verifikasi_kasir_shift_bulk',
                    'episode_count' => $updatedKunjungan,
                    'layanan_verified_count' => $updatedLayanan,
                    'kasir_shift_id' => $activeShift->id,
                    'kode_shift' => $activeShift->kode_shift,
                ])
                ->log("Berhasil verifikasi billing kasir kunjungan (id: {$kunjungan->id}, shift: {$activeShift->kode_shift})");

            $alreadyPaid = KeuanganPembayaran::whereIn('kunjungan_id', $episodeIds)
                ->where('status', '!=', 'BATAL')
                ->lockForUpdate()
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
                    'no_referensi' => $isBpjs ? $kunjungan->sep : null,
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

    private function formatDateOnly(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return substr((string) $value, 0, 10);
    }

    private function formatDateTime(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i');
        }

        return substr(str_replace('T', ' ', (string) $value), 0, 16);
    }
}
