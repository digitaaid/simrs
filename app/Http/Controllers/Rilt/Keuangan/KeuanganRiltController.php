<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\KeuanganAkun;
use App\Models\KeuanganPayroll;
use App\Models\KeuanganPembayaran;
use App\Models\KeuanganTransaksi;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pegawai;
use App\Models\Perawat;
use App\Models\ShiftPegawai;
use App\Models\User;
use App\Services\KasirShiftService;
use App\Services\KeuanganService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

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

        $paidIds = KeuanganPembayaran::whereNotNull('kunjungan_id')
            ->where('status', '!=', 'BATAL')
            ->pluck('kunjungan_id')
            ->all();

        $antrean = Kunjungan::with(['units', 'jaminans'])
            ->withSum('layanans', 'subtotal')
            ->withSum('resepfarmasidetails', 'subtotal')
            ->whereBetween('tgl_masuk', [$start, $end])
            ->where('status', '!=', 99)
            ->when($paidIds !== [], fn ($q) => $q->whereNotIn('id', $paidIds))
            ->when($sumber === 'rajal', fn ($q) => $q->whereNotIn('jeniskunjungan', [5, 6]))
            ->when($sumber === 'igd', fn ($q) => $q->where('jeniskunjungan', 5))
            ->when($sumber === 'ranap', fn ($q) => $q->where('jeniskunjungan', 6))
            ->when($sumber === 'apotek', fn ($q) => $q->whereHas('resepfarmasidetails'))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")->orWhere('sep', 'like', "%{$search}%")))
            ->orderByDesc('tgl_masuk')
            ->paginate(15, ['*'], 'antrean_page')
            ->withQueryString()
            ->through(fn (Kunjungan $k) => [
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
                'total_layanan' => (float) $k->episodeLayanans()->sum('subtotal'),
                'total_farmasi' => (float) $k->episodeResepDetails()->sum('subtotal'),
            ]);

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
        ]);

        $bruto = (float) $data['total_layanan'] + (float) $data['total_farmasi'];
        $diskon = min((float) $data['diskon'], $bruto);
        $tagihan = max(0, $bruto - $diskon);
        $bayar = (float) $data['jumlah_bayar'];
        $kembalian = max(0, $bayar - $tagihan);
        $sisaPiutang = max(0, $tagihan - $bayar);

        $status = $sisaPiutang <= 0 ? 'LUNAS' : ($bayar > 0 ? 'SEBAGIAN' : 'PIUTANG');
        $activeShiftId = app(KasirShiftService::class)->getActiveShift()?->id;

        DB::transaction(function () use ($data, $diskon, $tagihan, $bayar, $kembalian, $sisaPiutang, $status, $activeShiftId, $request, $service): void {
            $record = KeuanganPembayaran::create([
                'no_kwitansi' => KeuanganPembayaran::generateNoKwitansi($data['sumber']),
                'tanggal_bayar' => now(),
                'sumber' => $data['sumber'],
                'kunjungan_id' => $data['kunjungan_id'] ?? null,
                'kode_kunjungan' => $data['kode_kunjungan'] ?? null,
                'norm' => $data['norm'] ?? null,
                'nama_pasien' => $data['nama_pasien'],
                'jaminan_kode' => $data['jaminan_kode'] ?? null,
                'nama_jaminan' => $data['nama_jaminan'] ?? 'Umum',
                'unit_nama' => $data['unit_nama'] ?? strtoupper($data['sumber']),
                'total_layanan' => $data['total_layanan'],
                'total_farmasi' => $data['total_farmasi'],
                'diskon' => $diskon,
                'total_tagihan' => $tagihan,
                'jumlah_bayar' => $bayar,
                'kembalian' => $kembalian,
                'sisa_piutang' => $sisaPiutang,
                'metode_bayar' => $data['metode_bayar'],
                'status' => $status,
                'no_referensi' => $data['no_referensi'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'user_id' => $request->user()->id,
                'kasir_shift_id' => $activeShiftId,
                'pic' => $request->user()->name,
            ]);

            if (! empty($data['kunjungan_id'])) {
                $kunjungan = Kunjungan::find($data['kunjungan_id']);
                if ($kunjungan) {
                    $episodeIds = $kunjungan->resolveEpisodeKunjunganIds();
                    $update = ['user4' => $request->user()->id];
                    if ($activeShiftId) {
                        $update['kasir_shift_id'] = $activeShiftId;
                    }
                    Kunjungan::whereIn('id', $episodeIds)->update($update);
                    Layanan::whereIn('kunjungan_id', $episodeIds)
                        ->whereNull('tgl_verifikasi')
                        ->update(['tgl_verifikasi' => now(), 'tgl_transaksi' => now()]);
                }
            }

            $service->postingPembayaranKeJurnal($record);
        });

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

        $updated = $service->catatPelunasanPiutang(
            $pembayaran,
            (float) $data['nominal'],
            $data['metode'],
            $data['referensi'] ?? null,
            $data['catatan'] ?? null
        );

        return back()->with('success', "Pelunasan {$updated->no_kwitansi} dicatat ({$updated->status}).");
    }

    /**
     * Batalkan kwitansi pembayaran & jurnal terkait.
     */
    public function batalPembayaran(KeuanganPembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->update(['status' => 'BATAL']);
        KeuanganTransaksi::where('referensi_type', 'pembayaran')
            ->where('referensi_id', $pembayaran->id)
            ->update(['status' => 'BATAL']);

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

        if (! empty($data['id'])) {
            $tx = KeuanganTransaksi::findOrFail($data['id']);
            $tx->update($payload);
        } else {
            $payload['no_bukti'] = KeuanganTransaksi::generateNoBukti($data['jenis']);
            $tx = KeuanganTransaksi::create($payload);
        }

        return back()->with('success', "Transaksi {$tx->no_bukti} berhasil disimpan.");
    }

    /**
     * Batalkan transaksi jurnal.
     */
    public function batalTx(KeuanganTransaksi $tx): RedirectResponse
    {
        if (! empty($tx->referensi_type)) {
            return back()->with('error', "Transaksi {$tx->no_bukti} berasal dari posting otomatis ({$tx->referensi_type}) dan tidak dapat dibatalkan langsung di jurnal.");
        }

        $tx->update(['status' => 'BATAL']);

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
        DB::transaction(function () use ($payroll, $request): void {
            if ($payroll->status === 'DIBAYAR') {
                return;
            }

            $payroll->update([
                'status' => 'DIBAYAR',
                'tanggal_bayar' => now()->toDateString(),
            ]);

            if ((float) $payroll->total_terima > 0) {
                $akunGaji = KeuanganAkun::where('kode', '5-101')->first()
                    ?? KeuanganAkun::where('tipe', 'beban')->first();
                $akunKas = KeuanganAkun::where('kode', '1-101')->first();

                if ($akunGaji) {
                    KeuanganTransaksi::create([
                        'no_bukti' => KeuanganTransaksi::generateNoBukti('PENGELUARAN'),
                        'tanggal' => now()->toDateString(),
                        'jenis' => 'PENGELUARAN',
                        'akun_id' => $akunGaji->id,
                        'akun_lawan_id' => $akunKas?->id,
                        'kategori' => 'Payroll & Gaji',
                        'deskripsi' => "Pembayaran Gaji {$payroll->nama_pegawai} ({$payroll->periode})",
                        'pihak_terkait' => $payroll->nama_pegawai,
                        'metode_bayar' => 'TRANSFER',
                        'nominal' => $payroll->total_terima,
                        'referensi_type' => 'payroll',
                        'referensi_id' => $payroll->id,
                        'status' => 'POSTED',
                        'user_id' => $request->user()->id,
                        'pic' => $request->user()->name,
                    ]);
                }
            }
        });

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
