<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\KasirShift;
use App\Models\KeuanganAkun;
use App\Models\KeuanganPayroll;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganPembayaranDetail;
use App\Models\KeuanganTransaksi;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pegawai;
use App\Models\Perawat;
use App\Models\ResepFarmasiDetail;
use App\Models\ShiftPegawai;
use App\Models\User;
use App\Services\JurnalAkuntansiService;
use App\Services\KasirShiftService;
use App\Services\KeuanganService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class KeuanganRiltController extends Controller
{
    /**
     * Eksekutif Dashboard Keuangan.
     */
    public function dashboard(Request $request, KeuanganService $service): Response
    {
        $preset = (string) $request->query('preset', 'bulan_ini');
        [$defaultAwal, $defaultAkhir] = match ($preset) {
            'hari_ini' => [now()->toDateString(), now()->toDateString()],
            '7_hari' => [now()->subDays(6)->toDateString(), now()->toDateString()],
            'triwulan' => [now()->startOfQuarter()->toDateString(), now()->toDateString()],
            'tahun_ini' => [now()->startOfYear()->toDateString(), now()->toDateString()],
            default => [now()->startOfMonth()->toDateString(), now()->toDateString()],
        };

        $tglAwal = (string) $request->query('tgl_awal', $defaultAwal);
        $tglAkhir = (string) $request->query('tgl_akhir', $defaultAkhir);

        return Inertia::render('keuangan/EksekutifDashboard', [
            'preset' => $preset,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'summary' => $service->ringkasanPeriode($tglAwal, $tglAkhir),
            'tren' => $service->trenHarian($tglAwal, $tglAkhir),
        ]);
    }

    /**
     * Halaman Transaksi Penjualan & Kasir Terpadu.
     */
    public function transaksiKasir(Request $request): Response
    {
        $tglAwal = (string) $request->query('tgl_awal', now()->startOfMonth()->toDateString());
        $tglAkhir = (string) $request->query('tgl_akhir', now()->toDateString());
        $sumber = (string) $request->query('sumber', '');
        $metode = (string) $request->query('metode', '');
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $start = Carbon::parse($tglAwal)->startOfDay();
        $end = Carbon::parse($tglAkhir)->endOfDay();

        $antrean = Kunjungan::with(['units', 'jaminans'])
            ->withSum('layanans', 'subtotal')
            ->withSum('resepfarmasidetails', 'subtotal')
            ->whereBetween('tgl_masuk', [$start, $end])
            ->where('status', '!=', 99)
            ->whereNotExists(function ($sub): void {
                $sub->select(DB::raw(1))
                    ->from('keuangan_pembayarans')
                    ->whereColumn('keuangan_pembayarans.kunjungan_id', 'kunjungans.id')
                    ->where('keuangan_pembayarans.status', '!=', 'BATAL')
                    ->whereNull('keuangan_pembayarans.deleted_at');
            })
            ->when($sumber === 'rajal', fn ($q) => $q->whereNotIn('jeniskunjungan', [5, 6]))
            ->when($sumber === 'igd', fn ($q) => $q->where('jeniskunjungan', 5))
            ->when($sumber === 'ranap', fn ($q) => $q->where('jeniskunjungan', 6))
            ->when($sumber === 'apotek', fn ($q) => $q->whereHas('resepfarmasidetails'))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")->orWhere('sep', 'like', "%{$search}%")))
            ->orderByDesc('tgl_masuk')
            ->paginate(15, ['*'], 'antrean_page')
            ->withQueryString()
            ->through(function (Kunjungan $k): array {
                $isEpisode = (string) $k->jeniskunjungan === '6' || ! empty($k->kode_transfer);
                if ($isEpisode) {
                    $stringIds = $k->resolveEpisodeKunjunganIds()->map(fn ($id) => (string) $id)->all();
                    $totalLayanan = $stringIds !== []
                        ? (float) Layanan::whereIn('kunjungan_id', $stringIds)->sum('subtotal')
                        : 0.0;
                    $totalFarmasi = $stringIds !== []
                        ? (float) ResepFarmasiDetail::whereIn('kunjungan_id', $stringIds)->sum('subtotal')
                        : 0.0;
                } else {
                    $totalLayanan = (float) ($k->layanans_sum_subtotal ?? 0);
                    $totalFarmasi = (float) ($k->resepfarmasidetails_sum_subtotal ?? 0);
                }

                return [
                    'id' => $k->id,
                    'kode' => $k->kode,
                    'norm' => $k->norm,
                    'nama' => $k->nama,
                    'tgl_masuk' => $k->tgl_masuk instanceof \DateTimeInterface
                        ? $k->tgl_masuk->format('Y-m-d H:i')
                        : ($k->tgl_masuk ? substr(str_replace('T', ' ', (string) $k->tgl_masuk), 0, 16) : null),
                    'sumber' => match ((string) $k->jeniskunjungan) {
                        '5' => 'igd',
                        '6' => 'ranap',
                        default => 'rajal',
                    },
                    'unit_nama' => $k->units?->nama ?? '-',
                    'jaminan_kode' => $k->jaminan,
                    'jaminan_nama' => $k->jaminans?->nama ?? $k->jaminan ?? 'Umum',
                    'sep' => $k->sep,
                    'total_layanan' => $totalLayanan,
                    'total_farmasi' => $totalFarmasi,
                ];
            });

        $riwayatQuery = KeuanganPembayaran::whereBetween('tanggal_bayar', [$start, $end])
            ->when($sumber !== '', fn ($q) => $q->where('sumber', $sumber))
            ->when($metode !== '', fn ($q) => $q->where('metode_bayar', $metode))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama_pasien', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('no_kwitansi', 'like', "%{$search}%")->orWhere('kode_kunjungan', 'like', "%{$search}%")));

        $summary = [
            'total_tagihan' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum('total_tagihan'),
            'total_bayar' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum(DB::raw('LEAST(jumlah_bayar, total_tagihan)')),
            'total_piutang' => (float) (clone $riwayatQuery)->where('status', '!=', 'BATAL')->sum('sisa_piutang'),
            'jumlah_lunas' => (int) (clone $riwayatQuery)->where('status', 'LUNAS')->count(),
        ];

        $hasSplitTable = Schema::hasTable('keuangan_pembayaran_details');
        if ($hasSplitTable) {
            $riwayatQuery->with('details');
        }

        $riwayats = $riwayatQuery->orderByDesc('tanggal_bayar')
            ->paginate(15, ['*'], 'riwayat_page')
            ->withQueryString()
            ->through(fn (KeuanganPembayaran $p) => [
                'id' => $p->id,
                'no_kwitansi' => $p->no_kwitansi,
                'tanggal_bayar' => $p->tanggal_bayar?->format('Y-m-d H:i'),
                'sumber' => $p->sumber,
                'kode_kunjungan' => $p->kode_kunjungan,
                'norm' => $p->norm,
                'nama_pasien' => $p->nama_pasien,
                'nama_jaminan' => $p->nama_jaminan,
                'unit_nama' => $p->unit_nama,
                'total_tagihan' => (float) $p->total_tagihan,
                'jumlah_bayar' => (float) $p->jumlah_bayar,
                'sisa_piutang' => (float) $p->sisa_piutang,
                'metode_bayar' => $p->metode_bayar,
                'no_referensi' => $p->no_referensi,
                'catatan' => $p->catatan,
                'status' => $p->status,
                'details' => $hasSplitTable
                    ? $p->details->map(fn (KeuanganPembayaranDetail $d): array => [
                        'metode_bayar' => $d->metode_bayar,
                        'nominal' => (float) $d->nominal,
                        'no_referensi' => $d->no_referensi,
                    ])->values()->all()
                    : [],
            ]);

        return Inertia::render('keuangan/TransaksiKasirIndex', [
            'antrean' => $antrean,
            'riwayats' => $riwayats,
            'summary' => $summary,
            'metodeOptions' => KeuanganPembayaran::metodeOptions(),
            'filters' => [
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir,
                'sumber' => $sumber,
                'metode' => $metode,
                'status' => $status,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Catat pembayaran tagihan kasir.
     */
    public function simpanPembayaran(Request $request, KeuanganService $service): RedirectResponse
    {
        $data = $request->validate([
            'kunjungan_id' => ['nullable', 'integer', 'exists:kunjungans,id'],
            'sumber' => ['required', 'string', 'max:30'],
            'kode_kunjungan' => ['nullable', 'string', 'max:100'],
            'norm' => ['nullable', 'string', 'max:50'],
            'nama_pasien' => ['required', 'string', 'max:255'],
            'jaminan_kode' => ['nullable', 'string', 'max:50'],
            'nama_jaminan' => ['nullable', 'string', 'max:100'],
            'unit_nama' => ['nullable', 'string', 'max:100'],
            'total_layanan' => ['required', 'numeric', 'min:0'],
            'total_farmasi' => ['required', 'numeric', 'min:0'],
            'diskon' => ['required', 'numeric', 'min:0'],
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],
            'metode_bayar' => ['required', 'string', 'max:50'],
            'no_referensi' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'split_payments' => ['nullable', 'array'],
            'split_payments.*.metode_bayar' => ['required_with:split_payments', 'string', 'max:50'],
            'split_payments.*.nominal' => ['required_with:split_payments', 'numeric', 'min:0'],
            'split_payments.*.no_referensi' => ['nullable', 'string', 'max:100'],
        ]);

        $activeShiftId = app(KasirShiftService::class)->getActiveShift()?->id;

        try {
            DB::transaction(function () use ($data, $activeShiftId, $request, $service): void {
                $totalLayanan = (float) $data['total_layanan'];
                $totalFarmasi = (float) $data['total_farmasi'];
                $sumber = $data['sumber'];
                $kodeKunjungan = $data['kode_kunjungan'] ?? null;
                $norm = $data['norm'] ?? null;
                $namaPasien = $data['nama_pasien'];
                $jaminanKode = $data['jaminan_kode'] ?? null;
                $namaJaminan = $data['nama_jaminan'] ?? 'Umum';
                $unitNama = $data['unit_nama'] ?? strtoupper($data['sumber']);
                $kunjungan = null;
                $episodeIds = collect();

                if (! empty($data['kunjungan_id'])) {
                    $kunjungan = Kunjungan::with(['jaminans', 'units'])
                        ->whereKey($data['kunjungan_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();
                    $alreadyPaid = KeuanganPembayaran::whereIn('kunjungan_id', $episodeIds)
                        ->where('status', '!=', 'BATAL')
                        ->lockForUpdate()
                        ->exists();

                    if ($alreadyPaid) {
                        throw new RuntimeException('Kunjungan ini sudah memiliki pembayaran aktif. Batalkan kwitansi lama terlebih dahulu jika ingin mencatat ulang.');
                    }

                    $stringIds = $episodeIds->map(fn ($id) => (string) $id)->all();
                    $totalLayanan = $stringIds !== []
                        ? (float) Layanan::whereIn('kunjungan_id', $stringIds)->sum('subtotal')
                        : 0.0;
                    $totalFarmasi = $stringIds !== []
                        ? (float) ResepFarmasiDetail::whereIn('kunjungan_id', $stringIds)->sum('subtotal')
                        : 0.0;

                    $sumber = match ((string) $kunjungan->jeniskunjungan) {
                        '5' => 'igd',
                        '6' => 'ranap',
                        default => 'rajal',
                    };
                    $kodeKunjungan = $kunjungan->kode;
                    $norm = $kunjungan->norm;
                    $namaPasien = $kunjungan->nama ?? $namaPasien;
                    $jaminanKode = $kunjungan->jaminan;
                    $namaJaminan = $kunjungan->jaminans?->nama ?? $kunjungan->jaminan ?? 'Umum';
                    $unitNama = $kunjungan->units?->nama ?? strtoupper($sumber);
                }

                $bruto = $totalLayanan + $totalFarmasi;
                $diskon = min((float) $data['diskon'], $bruto);
                $tagihan = max(0, $bruto - $diskon);

                $splitRows = collect($data['split_payments'] ?? [])
                    ->filter(fn (array $row): bool => (float) ($row['nominal'] ?? 0) > 0)
                    ->map(fn (array $row): array => [
                        'metode_bayar' => strtoupper(trim((string) $row['metode_bayar'])),
                        'nominal' => round((float) $row['nominal'], 2),
                        'no_referensi' => trim((string) ($row['no_referensi'] ?? '')) ?: null,
                    ])
                    ->values()
                    ->all();

                if ($splitRows !== []) {
                    $bayar = (float) array_sum(array_column($splitRows, 'nominal'));
                    $distinctMetode = array_values(array_unique(array_column($splitRows, 'metode_bayar')));
                    $metodeHeader = count($distinctMetode) > 1 ? 'SPLIT' : $distinctMetode[0];
                    $noReferensiHeader = $data['no_referensi']
                        ?: implode(', ', array_filter(array_column($splitRows, 'no_referensi'))) ?: null;
                } else {
                    $bayar = (float) $data['jumlah_bayar'];
                    $metodeHeader = $data['metode_bayar'];
                    $noReferensiHeader = $data['no_referensi'] ?? null;
                }

                $kembalian = max(0, $bayar - $tagihan);
                $sisaPiutang = max(0, $tagihan - $bayar);
                $status = $sisaPiutang <= 0 ? 'LUNAS' : ($bayar > 0 ? 'SEBAGIAN' : 'PIUTANG');

                $record = KeuanganPembayaran::create([
                    'no_kwitansi' => KeuanganPembayaran::generateNoKwitansi($sumber),
                    'tanggal_bayar' => now(),
                    'sumber' => $sumber,
                    'kunjungan_id' => $kunjungan?->id,
                    'kode_kunjungan' => $kodeKunjungan,
                    'norm' => $norm,
                    'nama_pasien' => $namaPasien,
                    'jaminan_kode' => $jaminanKode,
                    'nama_jaminan' => $namaJaminan,
                    'unit_nama' => $unitNama,
                    'total_layanan' => $totalLayanan,
                    'total_farmasi' => $totalFarmasi,
                    'diskon' => $diskon,
                    'total_tagihan' => $tagihan,
                    'jumlah_bayar' => $bayar,
                    'kembalian' => $kembalian,
                    'sisa_piutang' => $sisaPiutang,
                    'metode_bayar' => $metodeHeader,
                    'status' => $status,
                    'no_referensi' => $noReferensiHeader,
                    'catatan' => $data['catatan'] ?? null,
                    'user_id' => $request->user()->id,
                    'kasir_shift_id' => $activeShiftId,
                    'pic' => $request->user()->name,
                ]);

                if ($splitRows !== [] && Schema::hasTable('keuangan_pembayaran_details')) {
                    foreach ($splitRows as $row) {
                        KeuanganPembayaranDetail::create([
                            'pembayaran_id' => $record->id,
                            'metode_bayar' => $row['metode_bayar'],
                            'nominal' => $row['nominal'],
                            'no_referensi' => $row['no_referensi'],
                        ]);
                    }
                }

                if ($kunjungan && $episodeIds->isNotEmpty()) {
                    $update = ['user4' => $request->user()->id];
                    if ($activeShiftId) {
                        $update['kasir_shift_id'] = $activeShiftId;
                    }
                    $updatedKunjungan = Kunjungan::whereIn('id', $episodeIds)->update($update);
                    $updatedLayanan = Layanan::whereIn('kunjungan_id', $episodeIds)
                        ->whereNull('tgl_verifikasi')
                        ->update(['tgl_verifikasi' => now(), 'tgl_transaksi' => now()]);

                    activity('DB - Kunjungan')
                        ->causedBy($request->user())
                        ->performedOn($kunjungan)
                        ->withProperties([
                            'action' => 'verifikasi_kasir_bulk',
                            'episode_count' => $updatedKunjungan,
                            'layanan_verified_count' => $updatedLayanan,
                            'kasir_shift_id' => $activeShiftId,
                            'no_kwitansi' => $record->no_kwitansi,
                        ])
                        ->log("Berhasil verifikasi kasir episode kunjungan (id: {$kunjungan->id}, kwitansi: {$record->no_kwitansi})");
                }

                $service->postingPembayaranKeJurnal($record, $splitRows);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pembayaran berhasil dicatat ke kasir & jurnal.');
    }

    /**
     * Catat pelunasan piutang (dipakai bersama oleh Transaksi Kasir & Manajemen Keuangan).
     */
    public function simpanPelunasan(Request $request, KeuanganPembayaran $pembayaran, KeuanganService $service): RedirectResponse
    {
        $data = $request->validate([
            'nominal' => ['required', 'numeric', 'min:1'],
            'metode' => ['required', 'string', 'max:50'],
            'referensi' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $updated = $service->catatPelunasanPiutang(
                $pembayaran,
                (float) $data['nominal'],
                $data['metode'],
                $data['referensi'] ?? null,
                $data['catatan'] ?? null
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pelunasan {$updated->no_kwitansi} dicatat ({$updated->status}).");
    }

    /**
     * Batalkan kwitansi pembayaran & jurnal terkait.
     */
    public function batalPembayaran(Request $request, KeuanganPembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate([
            'alasan_batal' => ['nullable', 'string', 'max:255'],
        ]);
        $alasan = trim((string) ($data['alasan_batal'] ?? ''));

        try {
            DB::transaction(function () use ($pembayaran, $request, $alasan): void {
                $locked = KeuanganPembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === 'BATAL') {
                    throw new RuntimeException("Kwitansi {$locked->no_kwitansi} sudah dibatalkan.");
                }

                $jurnalService = app(JurnalAkuntansiService::class);
                $jurnalService->assertPeriodeOpen($locked->tanggal_bayar?->toDateString() ?? now()->toDateString());

                if ($locked->kasir_shift_id !== null) {
                    $shift = KasirShift::whereKey($locked->kasir_shift_id)->lockForUpdate()->first();
                    if ($shift && $shift->status === 'CLOSED') {
                        throw new RuntimeException("Kwitansi {$locked->no_kwitansi} berada pada shift {$shift->kode_shift} yang sudah CLOSED. Tidak dapat dibatalkan agar laporan kasir tetap sinkron.");
                    }
                }

                $infoBatal = 'BATAL oleh '.$request->user()->name.' ('.now()->format('Y-m-d H:i').')'
                    .($alasan !== '' ? ': '.$alasan : '');
                $catatanBaru = trim(implode(' | ', array_filter([$locked->catatan, $infoBatal])));

                $locked->update([
                    'status' => 'BATAL',
                    'catatan' => $catatanBaru,
                ]);

                $cancelledTxCount = KeuanganTransaksi::whereIn('referensi_type', ['pembayaran', 'pelunasan_piutang'])
                    ->where('referensi_id', $locked->id)
                    ->where('status', '!=', 'BATAL')
                    ->update(['status' => 'BATAL']);

                $reversedJurnalCount = $jurnalService->reverseByReference(
                    ['pembayaran', 'pelunasan_piutang'],
                    (int) $locked->id,
                    $alasan !== '' ? $alasan : 'Pembatalan kwitansi '.$locked->no_kwitansi
                );

                activity('DB - Transaksi Keuangan')
                    ->causedBy($request->user())
                    ->performedOn($locked)
                    ->withProperties([
                        'action' => 'batal_pembayaran_bulk_jurnal',
                        'no_kwitansi' => $locked->no_kwitansi,
                        'cancelled_tx_count' => $cancelledTxCount,
                        'reversed_jurnal_count' => $reversedJurnalCount,
                        'alasan_batal' => $alasan !== '' ? $alasan : null,
                    ])
                    ->log("Berhasil membatalkan kwitansi {$locked->no_kwitansi} beserta {$cancelledTxCount} jurnal terkait");
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Kwitansi {$pembayaran->no_kwitansi} dibatalkan.");
    }

    /**
     * Halaman Manajemen Keuangan (Jurnal, Piutang, COA).
     */
    public function manajemen(Request $request): Response
    {
        $tab = (string) $request->query('tab', 'jurnal');
        $tab = in_array($tab, ['jurnal', 'piutang', 'coa'], true) ? $tab : 'jurnal';
        $tglAwal = (string) $request->query('tgl_awal', now()->startOfMonth()->toDateString());
        $tglAkhir = (string) $request->query('tgl_akhir', now()->toDateString());
        $jenis = (string) $request->query('jenis', '');
        $search = trim((string) $request->query('search', ''));

        $txQuery = KeuanganTransaksi::with(['akun', 'akunLawan'])
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('deskripsi', 'like', "%{$search}%")->orWhere('no_bukti', 'like', "%{$search}%")->orWhere('pihak_terkait', 'like', "%{$search}%")));

        $totalMasuk = (float) (clone $txQuery)->where('status', 'POSTED')->where('jenis', 'PEMASUKAN')->sum('nominal');
        $totalKeluar = (float) (clone $txQuery)->where('status', 'POSTED')->where('jenis', 'PENGELUARAN')->sum('nominal');

        $transaksis = $txQuery->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15, ['*'], 'tx_page')
            ->withQueryString()
            ->through(fn (KeuanganTransaksi $t) => [
                'id' => $t->id,
                'no_bukti' => $t->no_bukti,
                'tanggal' => $t->tanggal instanceof Carbon ? $t->tanggal->format('Y-m-d') : (string) $t->tanggal,
                'jenis' => $t->jenis,
                'akun_id' => $t->akun_id,
                'akun_lawan_id' => $t->akun_lawan_id,
                'akun_nama' => $t->akun ? "{$t->akun->kode} - {$t->akun->nama}" : '-',
                'akun_lawan_nama' => $t->akunLawan ? "{$t->akunLawan->kode} - {$t->akunLawan->nama}" : null,
                'kategori' => $t->kategori,
                'deskripsi' => $t->deskripsi,
                'pihak_terkait' => $t->pihak_terkait,
                'metode_bayar' => $t->metode_bayar,
                'referensi_type' => $t->referensi_type,
                'nominal' => (float) $t->nominal,
                'status' => $t->status,
            ]);

        $piutangs = KeuanganPembayaran::whereIn('status', ['PIUTANG', 'SEBAGIAN'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama_pasien', 'like', "%{$search}%")->orWhere('no_kwitansi', 'like', "%{$search}%")->orWhere('nama_jaminan', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('kode_kunjungan', 'like', "%{$search}%")))
            ->orderBy('tanggal_bayar')
            ->paginate(15, ['*'], 'piutang_page')
            ->withQueryString()
            ->through(fn (KeuanganPembayaran $p) => [
                'id' => $p->id,
                'no_kwitansi' => $p->no_kwitansi,
                'tanggal_bayar' => $p->tanggal_bayar?->format('Y-m-d'),
                'umur_hari' => $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0,
                'kode_kunjungan' => $p->kode_kunjungan,
                'norm' => $p->norm,
                'nama_pasien' => $p->nama_pasien,
                'nama_jaminan' => $p->nama_jaminan,
                'no_referensi' => $p->no_referensi,
                'metode_bayar' => $p->metode_bayar,
                'total_tagihan' => (float) $p->total_tagihan,
                'sisa_piutang' => (float) $p->sisa_piutang,
                'status' => $p->status,
            ]);

        $akuns = KeuanganAkun::orderBy('kode')->get()->map(fn (KeuanganAkun $a) => [
            'id' => $a->id,
            'kode' => $a->kode,
            'nama' => $a->nama,
            'tipe' => $a->tipe,
            'kategori' => $a->kategori,
            'saldo_awal' => (float) $a->saldo_awal,
            'keterangan' => $a->keterangan,
        ]);

        return Inertia::render('keuangan/ManajemenKeuanganIndex', [
            'tab' => $tab,
            'transaksis' => $transaksis,
            'piutangs' => $piutangs,
            'akuns' => $akuns,
            'metodeOptions' => KeuanganPembayaran::metodeOptions(),
            'summary' => [
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'saldo_periode' => $totalMasuk - $totalKeluar,
            ],
            'tipeOptions' => KeuanganAkun::tipeOptions(),
            'filters' => [
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir,
                'jenis' => $jenis,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Simpan atau perbarui transaksi jurnal keuangan.
     */
    public function simpanTx(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:keuangan_transaksis,id'],
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:PEMASUKAN,PENGELUARAN,JURNAL'],
            'akun_id' => ['required', 'integer', 'exists:keuangan_akuns,id'],
            'akun_lawan_id' => ['nullable', 'integer', 'exists:keuangan_akuns,id'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'pihak_terkait' => ['nullable', 'string', 'max:150'],
            'metode_bayar' => ['required', 'string', 'max:50'],
            'nominal' => ['required', 'numeric', 'min:1'],
        ]);

        $akun = KeuanganAkun::find($data['akun_id']);
        $payload = [
            'tanggal' => $data['tanggal'],
            'jenis' => $data['jenis'],
            'akun_id' => $data['akun_id'],
            'akun_lawan_id' => $data['akun_lawan_id'] ?: null,
            'kategori' => $data['kategori'] ?: ($akun?->kategori ?? 'Operasional'),
            'deskripsi' => $data['deskripsi'],
            'pihak_terkait' => $data['pihak_terkait'] ?: null,
            'metode_bayar' => $data['metode_bayar'],
            'nominal' => $data['nominal'],
            'status' => 'POSTED',
            'user_id' => $request->user()->id,
            'pic' => $request->user()->name,
        ];

        try {
            $jurnalService = app(JurnalAkuntansiService::class);
            $jurnalService->assertPeriodeOpen($data['tanggal']);

            if (! empty($data['id'])) {
                $tx = KeuanganTransaksi::findOrFail($data['id']);
                $jurnalService->assertPeriodeOpen($tx->tanggal instanceof Carbon ? $tx->tanggal->toDateString() : (string) $tx->tanggal);
                if (! empty($tx->referensi_type)) {
                    return back()->with('error', "Transaksi {$tx->no_bukti} berasal dari posting otomatis ({$tx->referensi_type}) dan tidak dapat diubah langsung di jurnal.");
                }
                if ($tx->status === 'BATAL') {
                    return back()->with('error', "Transaksi {$tx->no_bukti} sudah berstatus BATAL dan tidak dapat diubah.");
                }
                $tx->update($payload);
            } else {
                $payload['no_bukti'] = KeuanganTransaksi::generateNoBukti($data['jenis']);
                $tx = KeuanganTransaksi::create($payload);
            }
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Transaksi {$tx->no_bukti} berhasil disimpan.");
    }

    /**
     * Batalkan transaksi jurnal.
     */
    public function batalTx(KeuanganTransaksi $tx): RedirectResponse
    {
        try {
            DB::transaction(function () use ($tx): void {
                $locked = KeuanganTransaksi::whereKey($tx->id)->lockForUpdate()->firstOrFail();

                if (! empty($locked->referensi_type)) {
                    throw new RuntimeException("Transaksi {$locked->no_bukti} berasal dari posting otomatis ({$locked->referensi_type}) dan tidak dapat dibatalkan langsung di jurnal.");
                }

                if ($locked->status === 'BATAL') {
                    throw new RuntimeException("Transaksi {$locked->no_bukti} sudah dibatalkan.");
                }

                app(JurnalAkuntansiService::class)->assertPeriodeOpen(
                    $locked->tanggal instanceof Carbon ? $locked->tanggal->toDateString() : (string) $locked->tanggal
                );

                $locked->update(['status' => 'BATAL']);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Transaksi {$tx->no_bukti} dibatalkan.");
    }

    /**
     * Simpan atau perbarui akun COA.
     */
    public function simpanCoa(Request $request): RedirectResponse
    {
        $id = $request->input('id') ? (int) $request->input('id') : null;
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:keuangan_akuns,id'],
            'kode' => ['required', 'string', 'max:30', Rule::unique('keuangan_akuns', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'tipe' => ['required', 'in:aset,kewajiban,ekuitas,pendapatan,beban'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'saldo_awal' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $payload = [
            'kode' => strtoupper(trim($data['kode'])),
            'nama' => trim($data['nama']),
            'tipe' => $data['tipe'],
            'kategori' => trim((string) ($data['kategori'] ?? '')) ?: null,
            'saldo_awal' => (float) ($data['saldo_awal'] ?? 0),
            'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
            'is_active' => true,
        ];

        if ($id !== null) {
            KeuanganAkun::findOrFail($id)->update($payload);
        } else {
            KeuanganAkun::create($payload);
        }

        return back()->with('success', "Akun COA {$payload['kode']} berhasil disimpan.");
    }

    /**
     * Halaman Pengelolaan Kepegawaian & Payroll.
     */
    public function payroll(Request $request): Response
    {
        $periode = (string) $request->query('periode', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = now()->format('Y-m');
        }
        $search = trim((string) $request->query('search', ''));

        $baseQuery = KeuanganPayroll::where('periode', $periode)
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama_pegawai', 'like', "%{$search}%")->orWhere('no_slip', 'like', "%{$search}%")->orWhere('jabatan', 'like', "%{$search}%")));

        $summary = [
            'total_slip' => (int) (clone $baseQuery)->count(),
            'total_jasa_medis' => (float) (clone $baseQuery)->sum('jasa_medis'),
            'total_terima' => (float) (clone $baseQuery)->sum('total_terima'),
            'total_dibayar' => (float) (clone $baseQuery)->where('status', 'DIBAYAR')->sum('total_terima'),
        ];

        $slips = $baseQuery->orderBy('nama_pegawai')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (KeuanganPayroll $p) => [
                'id' => $p->id,
                'no_slip' => $p->no_slip,
                'periode' => $p->periode,
                'nama_pegawai' => $p->nama_pegawai,
                'jabatan' => $p->jabatan,
                'departemen' => $p->departemen,
                'hari_hadir' => (int) $p->hari_hadir,
                'gaji_pokok' => (float) $p->gaji_pokok,
                'tunjangan' => (float) $p->tunjangan,
                'jasa_medis' => (float) $p->jasa_medis,
                'lembur_insentif' => (float) $p->lembur_insentif,
                'potongan_bpjs' => (float) $p->potongan_bpjs,
                'potongan_pajak' => (float) $p->potongan_pajak,
                'potongan_lain' => (float) $p->potongan_lain,
                'total_terima' => (float) $p->total_terima,
                'status' => $p->status,
                'catatan' => $p->catatan,
            ]);

        return Inertia::render('keuangan/PayrollKepegawaianIndex', [
            'slips' => $slips,
            'summary' => $summary,
            'filters' => ['periode' => $periode, 'search' => $search],
        ]);
    }

    /**
     * Generate draft payroll periode dari absensi & jasa medis layanan.
     */
    public function generatePayroll(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'persen_jasa_medis' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $periode = $data['periode'];
        $start = Carbon::createFromFormat('Y-m', $periode)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $persen = ((float) $data['persen_jasa_medis']) / 100;

        $users = User::with('roles')->orderBy('name')->get();
        $pegawaiByUser = Pegawai::all()->keyBy('user_id');
        $dokterUserIds = Dokter::whereNotNull('user_id')->pluck('user_id')->all();
        $perawatUserIds = Perawat::whereNotNull('user_id')->pluck('user_id')->all();

        $hadirByUser = ShiftPegawai::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->whereNotNull('absensi_masuk')
            ->selectRaw('user_id, COUNT(*) as jml')
            ->groupBy('user_id')
            ->pluck('jml', 'user_id');

        $omzetByUser = Layanan::whereBetween('tgl_input', [$start, $end])
            ->whereNotNull('pelaksana_user_id')
            ->selectRaw('pelaksana_user_id, COALESCE(SUM(subtotal), 0) as total')
            ->groupBy('pelaksana_user_id')
            ->pluck('total', 'pelaksana_user_id');

        $created = 0;
        foreach ($users as $u) {
            if (KeuanganPayroll::where('periode', $periode)->where('user_id', $u->id)->exists()) {
                continue;
            }
            $peg = $pegawaiByUser[$u->id] ?? null;
            $jabatan = in_array($u->id, $dokterUserIds, true)
                ? 'Dokter'
                : (in_array($u->id, $perawatUserIds, true) ? 'Perawat' : ($u->roles->first()?->name ?? 'Pegawai'));

            $omzet = (float) ($omzetByUser[$u->id] ?? 0);
            $jasaMedis = round($omzet * $persen, 0);
            $hadir = (int) ($hadirByUser[$u->id] ?? 0);

            if (! $peg && ! $jasaMedis && ! $hadir && ! in_array($jabatan, ['Dokter', 'Perawat'], true)) {
                continue;
            }

            KeuanganPayroll::create([
                'no_slip' => KeuanganPayroll::generateNoSlip($periode),
                'periode' => $periode,
                'pegawai_id' => $peg?->id,
                'user_id' => $u->id,
                'nama_pegawai' => $u->name,
                'jabatan' => $jabatan,
                'departemen' => $peg?->departemen ?? '-',
                'hari_hadir' => $hadir,
                'gaji_pokok' => 0,
                'tunjangan' => 0,
                'jasa_medis' => $jasaMedis,
                'lembur_insentif' => 0,
                'potongan_bpjs' => 0,
                'potongan_pajak' => 0,
                'potongan_lain' => 0,
                'total_terima' => $jasaMedis,
                'status' => 'DRAFT',
                'created_by' => $request->user()->id,
                'pic' => $request->user()->name,
            ]);
            $created++;
        }

        return back()->with('success', "Generate payroll periode {$periode} selesai ({$created} slip baru dibuat).");
    }

    /**
     * Simpan atau perbarui slip gaji.
     */
    public function simpanSlip(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:keuangan_payrolls,id'],
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'nama_pegawai' => ['required', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'hari_hadir' => ['nullable', 'integer', 'min:0'],
            'gaji_pokok' => ['required', 'numeric', 'min:0'],
            'tunjangan' => ['required', 'numeric', 'min:0'],
            'jasa_medis' => ['required', 'numeric', 'min:0'],
            'lembur_insentif' => ['required', 'numeric', 'min:0'],
            'potongan_bpjs' => ['required', 'numeric', 'min:0'],
            'potongan_pajak' => ['required', 'numeric', 'min:0'],
            'potongan_lain' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $totalTerima = max(
            0,
            ((float) $data['gaji_pokok'] + (float) $data['tunjangan'] + (float) $data['jasa_medis'] + (float) $data['lembur_insentif'])
            - ((float) $data['potongan_bpjs'] + (float) $data['potongan_pajak'] + (float) $data['potongan_lain'])
        );

        $payload = [
            'periode' => $data['periode'],
            'nama_pegawai' => $data['nama_pegawai'],
            'jabatan' => $data['jabatan'] ?: 'Pegawai',
            'departemen' => $data['departemen'] ?: '-',
            'hari_hadir' => (int) ($data['hari_hadir'] ?? 0),
            'gaji_pokok' => $data['gaji_pokok'],
            'tunjangan' => $data['tunjangan'],
            'jasa_medis' => $data['jasa_medis'],
            'lembur_insentif' => $data['lembur_insentif'],
            'potongan_bpjs' => $data['potongan_bpjs'],
            'potongan_pajak' => $data['potongan_pajak'],
            'potongan_lain' => $data['potongan_lain'],
            'total_terima' => $totalTerima,
            'catatan' => $data['catatan'] ?: null,
            'pic' => $request->user()->name,
        ];

        if (! empty($data['id'])) {
            $slip = KeuanganPayroll::findOrFail($data['id']);
            if ($slip->status === 'DIBAYAR') {
                return back()->with('error', 'Slip gaji yang sudah dibayar tidak dapat diubah.');
            }
            $slip->update($payload);
        } else {
            $payload['no_slip'] = KeuanganPayroll::generateNoSlip($data['periode']);
            $payload['status'] = 'DRAFT';
            $payload['created_by'] = $request->user()->id;
            $slip = KeuanganPayroll::create($payload);
        }

        return back()->with('success', "Slip gaji {$slip->no_slip} berhasil disimpan.");
    }

    /**
     * Setujui slip gaji.
     */
    public function setujuiSlip(KeuanganPayroll $payroll): RedirectResponse
    {
        if ($payroll->status === 'DRAFT') {
            $payroll->update(['status' => 'DISETUJUI']);
        }

        return back()->with('success', "Slip {$payroll->no_slip} disetujui.");
    }

    /**
     * Bayar slip gaji & catat ke jurnal beban gaji.
     */
    public function bayarSlip(Request $request, KeuanganPayroll $payroll): RedirectResponse
    {
        try {
            DB::transaction(function () use ($payroll, $request): void {
                $locked = KeuanganPayroll::whereKey($payroll->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === 'DIBAYAR') {
                    throw new RuntimeException("Slip {$locked->no_slip} sudah pernah dibayarkan.");
                }

                $tanggalBayar = now()->toDateString();
                $jurnalService = app(JurnalAkuntansiService::class);
                $jurnalService->assertPeriodeOpen($tanggalBayar);

                $locked->update([
                    'status' => 'DIBAYAR',
                    'tanggal_bayar' => $tanggalBayar,
                ]);

                if ((float) $locked->total_terima > 0) {
                    $akunGaji = KeuanganAkun::where('kode', '5-101')->first()
                        ?? KeuanganAkun::where('tipe', 'beban')->first();
                    $akunBank = KeuanganAkun::where('kode', '1-102')->first()
                        ?? KeuanganAkun::where('kode', '1-101')->first();

                    if ($akunGaji) {
                        KeuanganTransaksi::create([
                            'no_bukti' => KeuanganTransaksi::generateNoBukti('PENGELUARAN'),
                            'tanggal' => $tanggalBayar,
                            'jenis' => 'PENGELUARAN',
                            'akun_id' => $akunGaji->id,
                            'akun_lawan_id' => $akunBank?->id,
                            'kategori' => 'Payroll & Gaji',
                            'deskripsi' => "Pembayaran Gaji {$locked->nama_pegawai} ({$locked->periode})",
                            'pihak_terkait' => $locked->nama_pegawai,
                            'metode_bayar' => 'TRANSFER',
                            'nominal' => $locked->total_terima,
                            'referensi_type' => 'payroll',
                            'referensi_id' => $locked->id,
                            'status' => 'POSTED',
                            'user_id' => $request->user()->id,
                            'pic' => $request->user()->name,
                        ]);

                        if ($akunBank) {
                            $jurnalService->postJurnal(
                                $tanggalBayar,
                                "Pembayaran Gaji {$locked->nama_pegawai} ({$locked->periode})",
                                [
                                    [
                                        'akun_id' => $akunGaji->id,
                                        'debit' => (float) $locked->total_terima,
                                        'kredit' => 0,
                                        'keterangan' => "Beban gaji {$locked->no_slip}",
                                    ],
                                    [
                                        'akun_id' => $akunBank->id,
                                        'debit' => 0,
                                        'kredit' => (float) $locked->total_terima,
                                        'keterangan' => "Transfer gaji {$locked->no_slip}",
                                    ],
                                ],
                                'payroll',
                                (int) $locked->id
                            );
                        }
                    }
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Slip {$payroll->no_slip} dibayarkan.");
    }

    /**
     * Hapus slip gaji yang belum dibayar.
     */
    public function hapusSlip(KeuanganPayroll $payroll): RedirectResponse
    {
        if ($payroll->status === 'DIBAYAR') {
            return back()->with('error', 'Slip gaji yang sudah dibayar tidak dapat dihapus.');
        }
        $payroll->delete();

        return back()->with('success', 'Slip gaji berhasil dihapus.');
    }

    /**
     * Halaman Laporan Keuangan Lengkap.
     */
    public function laporan(Request $request, KeuanganService $service): Response
    {
        $tglAwal = (string) $request->query('tgl_awal', now()->startOfMonth()->toDateString());
        $tglAkhir = (string) $request->query('tgl_akhir', now()->toDateString());

        $bebanPerAkun = KeuanganTransaksi::with('akun')
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('status', 'POSTED')
            ->where('jenis', 'PENGELUARAN')
            ->selectRaw('akun_id, COALESCE(SUM(nominal), 0) as total, COUNT(*) as jml')
            ->groupBy('akun_id')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($r) => [
                'akun' => $r->akun ? "{$r->akun->kode} - {$r->akun->nama}" : 'Lainnya',
                'total' => (float) $r->total,
                'jml' => (int) $r->jml,
            ]);

        $arusKasPerMetode = KeuanganTransaksi::whereBetween('tanggal', [$tglAwal, $tglAkhir])
            ->where('status', 'POSTED')
            ->selectRaw("metode_bayar,
                COALESCE(SUM(CASE WHEN jenis = 'PEMASUKAN' THEN nominal ELSE 0 END), 0) as kas_masuk,
                COALESCE(SUM(CASE WHEN jenis = 'PENGELUARAN' THEN nominal ELSE 0 END), 0) as kas_keluar")
            ->groupBy('metode_bayar')
            ->get()
            ->map(fn ($r) => [
                'metode_bayar' => $r->metode_bayar,
                'kas_masuk' => (float) $r->kas_masuk,
                'kas_keluar' => (float) $r->kas_keluar,
            ]);

        $piutangList = KeuanganPembayaran::whereIn('status', ['PIUTANG', 'SEBAGIAN'])
            ->orderBy('tanggal_bayar')
            ->get();

        $aging = ['0_30' => 0.0, '31_60' => 0.0, 'gt_60' => 0.0];
        foreach ($piutangList as $p) {
            $days = $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0;
            if ($days <= 30) {
                $aging['0_30'] += (float) $p->sisa_piutang;
            } elseif ($days <= 60) {
                $aging['31_60'] += (float) $p->sisa_piutang;
            } else {
                $aging['gt_60'] += (float) $p->sisa_piutang;
            }
        }

        return Inertia::render('keuangan/LaporanKeuanganIndex', [
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'summary' => $service->ringkasanPeriode($tglAwal, $tglAkhir),
            'bebanPerAkun' => $bebanPerAkun,
            'arusKasPerMetode' => $arusKasPerMetode,
            'piutangs' => $piutangList->map(fn (KeuanganPembayaran $p) => [
                'id' => $p->id,
                'no_kwitansi' => $p->no_kwitansi,
                'tanggal_bayar' => $p->tanggal_bayar?->format('Y-m-d'),
                'umur_hari' => $p->tanggal_bayar ? (int) $p->tanggal_bayar->diffInDays(now()) : 0,
                'nama_pasien' => $p->nama_pasien,
                'nama_jaminan' => $p->nama_jaminan,
                'metode_bayar' => $p->metode_bayar,
                'sisa_piutang' => (float) $p->sisa_piutang,
                'status' => $p->status,
            ]),
            'aging' => $aging,
        ]);
    }
}
