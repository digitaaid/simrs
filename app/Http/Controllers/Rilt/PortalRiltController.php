<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\DataDiagnosa;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\PenunjangOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class PortalRiltController extends Controller
{
    /**
     * Halaman Dashboard Utama RILT (`rilt/home`).
     */
    public function home(Request $request): Response
    {
        $today = now()->toDateString();

        return Inertia::render('portal/HomeIndex', [
            'userName' => $request->user()?->name ?? 'Pengguna',
            'stats' => [
                'antrian_hari_ini' => Antrian::where('tanggalperiksa', $today)->where('taskid', '!=', 99)->count(),
                'kunjungan_hari_ini' => Kunjungan::whereDate('tgl_masuk', $today)->where('status', '!=', 99)->count(),
                'ranap_aktif' => Kunjungan::where('jeniskunjungan', 6)->where('status', 1)->count(),
                'total_pasien' => Pasien::count(),
            ],
        ]);
    }

    /**
     * Halaman Anjungan Antrian (`rilt/anjunganantrian`).
     */
    public function anjungan(): Response
    {
        $klinik = Pengaturan::current();
        $jadwals = Schema::hasTable('jadwal_dokters')
            ? JadwalDokter::where('hari', now()->dayOfWeek)
                ->orderBy('namapoli')
                ->get(['id', 'namapoli', 'namadokter', 'jampraktek', 'kapasitas', 'kuota_jkn', 'kuota_nonjkn'])
            : collect();

        return Inertia::render('portal/AnjunganAntrian', [
            'clinicTitle' => $klinik->namaSingkat(),
            'tagline' => $klinik->taglineText(),
            'logoUrl' => asset(Pengaturan::resolveLogoWebPath()),
            'qrImageUrl' => asset((string) config('adminlte.anjungan_qr', 'bpjs/qrantrian.png')),
            'infoImageUrl' => Pengaturan::resolveImageUrl(
                $klinik->anjungan_img_info ?: (string) config('adminlte.anjungan_img_info', 'img/image-placeholder.jpg'),
                'img/image-placeholder.jpg',
            ),
            'theme' => $klinik->anjunganTheme(),
            'tanggal' => now()->translatedFormat('l, d F Y'),
            'jadwals' => $jadwals,
            'urls' => [
                'reload' => route('rilt.anjunganantrian'),
                'mandiri' => route('rilt.anjunganantrian.mandiri'),
                'bpjs' => route('rilt.anjunganantrian.bpjs'),
                'umum' => route('rilt.anjunganantrian.umum', ['jenispasien' => 'NON-JKN']),
                'checkin' => route('rilt.anjunganantrian.checkin'),
                'test' => route('rilt.anjunganantrian.test'),
            ],
        ]);
    }

    /**
     * Halaman Display Antrian Pendaftaran & Poli (`rilt/displayantrian`).
     */
    public function displayAntrian(): Response
    {
        return Inertia::render('portal/DisplayAntrian', $this->displayProps(
            route('displaynomor'),
        ));
    }

    /**
     * Halaman Display Antrian Farmasi (`rilt/displayantrianfarmasi`).
     */
    public function displayAntrianFarmasi(): Response
    {
        return Inertia::render('portal/DisplayAntrianFarmasi', $this->displayProps(
            route('displaynomorfarmasi'),
        ));
    }

    /**
     * Susun props bersama untuk halaman display antrian RILT.
     *
     * @return array<string, mixed>
     */
    private function displayProps(string $displayUrl): array
    {
        $klinik = Pengaturan::current();

        return [
            'clinicTitle' => strtoupper($klinik->namaSingkat()),
            'logoUrl' => asset(Pengaturan::resolveLogoWebPath()),
            'infoImageUrl' => Pengaturan::resolveImageUrl($klinik->anjungan_img_info, 'img/image-placeholder.jpg'),
            'videoUrl' => asset('bpjs/Video Sosialisasi Program Rehab 30sec.mp4'),
            'mjknImageUrl' => asset('bpjs/wajibmjkn.jpg'),
            'rekamanBaseUrl' => asset('rekaman'),
            'theme' => $klinik->anjunganTheme(),
            'displayUrl' => $displayUrl,
            'updateUrl' => route('updatenomorantrean'),
        ];
    }

    /**
     * Halaman Dashboard Rawat Jalan (`rilt/dashboard`).
     */
    public function dashboard(): Response
    {
        $baseQuery = Antrian::where('taskid', '>=', 3)
            ->where('taskid', '!=', 99)
            ->has('kunjungan');

        $totals = (clone $baseQuery)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN jenispasien = 'JKN' THEN 1 ELSE 0 END) as jkn, SUM(CASE WHEN jenispasien = 'NON-JKN' THEN 1 ELSE 0 END) as non_jkn")
            ->first();

        $tahun = now()->year;
        $bulan = now()->month;
        $jumlahHari = now()->daysInMonth;

        $bulanan = (clone $baseQuery)
            ->whereYear('created_at', $tahun)
            ->selectRaw('MONTH(created_at) as bulan, jenispasien, COUNT(*) as jumlah')
            ->groupByRaw('MONTH(created_at), jenispasien')
            ->get();

        $bulanRows = [];
        for ($m = 1; $m <= 12; $m++) {
            $bulanRows[] = [
                'bulan' => $m,
                'jkn' => (int) ($bulanan->first(fn ($r) => (int) $r->bulan === $m && $r->jenispasien === 'JKN')->jumlah ?? 0),
                'non_jkn' => (int) ($bulanan->first(fn ($r) => (int) $r->bulan === $m && $r->jenispasien === 'NON-JKN')->jumlah ?? 0),
            ];
        }

        $harian = (clone $baseQuery)
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->selectRaw('DAY(created_at) as hari, jenispasien, COUNT(*) as jumlah')
            ->groupByRaw('DAY(created_at), jenispasien')
            ->get();

        $harianRows = [];
        for ($d = 1; $d <= $jumlahHari; $d++) {
            $harianRows[] = [
                'hari' => $d,
                'jkn' => (int) ($harian->first(fn ($r) => (int) $r->hari === $d && $r->jenispasien === 'JKN')->jumlah ?? 0),
                'non_jkn' => (int) ($harian->first(fn ($r) => (int) $r->hari === $d && $r->jenispasien === 'NON-JKN')->jumlah ?? 0),
            ];
        }

        return Inertia::render('portal/DashboardRajal', [
            'totals' => [
                'total' => (int) ($totals->total ?? 0),
                'jkn' => (int) ($totals->jkn ?? 0),
                'non_jkn' => (int) ($totals->non_jkn ?? 0),
            ],
            'bulanan' => $bulanRows,
            'harian' => $harianRows,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ]);
    }

    /**
     * Halaman Monitoring Antrian Bulan (`monitoring-rajal`).
     */
    public function monitoringRajal(Request $request): Response
    {
        $defaultAwal = now()->startOfMonth()->format('Y-m-d');
        $defaultAkhir = now()->format('Y-m-d');

        $tglAwal = trim((string) $request->query('tgl_awal', $defaultAwal));
        $tglAkhir = trim((string) $request->query('tgl_akhir', $defaultAkhir));

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAwal)) {
            $tglAwal = $defaultAwal;
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAkhir)) {
            $tglAkhir = $defaultAkhir;
        }
        if ($tglAwal > $tglAkhir) {
            [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
        }

        $search = trim((string) $request->query('search', ''));
        $jenispasien = strtoupper(trim((string) $request->query('jenispasien', '')));
        if (! in_array($jenispasien, ['', 'JKN', 'NON JKN'], true)) {
            $jenispasien = '';
        }

        $status = strtolower(trim((string) $request->query('status', '')));
        if (! in_array($status, ['', 'belum', 'proses', 'farmasi', 'selesai', 'batal'], true)) {
            $status = '';
        }

        $baseQuery = Antrian::query()
            ->whereBetween('tanggalperiksa', [$tglAwal, $tglAkhir])
            ->when($search !== '', fn ($q) => $q->filterSearchKeyword($search))
            ->when($jenispasien !== '', fn ($q) => $q->where('jenispasien', $jenispasien));

        $agg = (clone $baseQuery)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN taskid = 0 THEN 1 ELSE 0 END) as belum')
            ->selectRaw('SUM(CASE WHEN taskid IN (1,2,3,4) THEN 1 ELSE 0 END) as proses')
            ->selectRaw('SUM(CASE WHEN taskid IN (5,6) THEN 1 ELSE 0 END) as farmasi')
            ->selectRaw('SUM(CASE WHEN taskid = 7 THEN 1 ELSE 0 END) as selesai')
            ->selectRaw('SUM(CASE WHEN taskid = 99 THEN 1 ELSE 0 END) as batal')
            ->selectRaw("SUM(CASE WHEN jenispasien = 'JKN' THEN 1 ELSE 0 END) as jkn")
            ->selectRaw("SUM(CASE WHEN jenispasien != 'JKN' THEN 1 ELSE 0 END) as non_jkn")
            ->first();

        $summary = [
            'total' => (int) ($agg->total ?? 0),
            'belum' => (int) ($agg->belum ?? 0),
            'proses' => (int) ($agg->proses ?? 0),
            'farmasi' => (int) ($agg->farmasi ?? 0),
            'selesai' => (int) ($agg->selesai ?? 0),
            'batal' => (int) ($agg->batal ?? 0),
            'jkn' => (int) ($agg->jkn ?? 0),
            'non_jkn' => (int) ($agg->non_jkn ?? 0),
        ];

        $rows = (clone $baseQuery)
            ->when($status === 'belum', fn ($q) => $q->where('taskid', 0))
            ->when($status === 'proses', fn ($q) => $q->whereIn('taskid', [1, 2, 3, 4]))
            ->when($status === 'farmasi', fn ($q) => $q->whereIn('taskid', [5, 6]))
            ->when($status === 'selesai', fn ($q) => $q->where('taskid', 7))
            ->when($status === 'batal', fn ($q) => $q->where('taskid', 99))
            ->orderByDesc('tanggalperiksa')
            ->orderBy('nomorantrean')
            ->paginate(30)
            ->withQueryString()
            ->through(fn (Antrian $a) => [
                'id' => $a->id,
                'tanggalperiksa' => (string) ($a->tanggalperiksa instanceof Carbon ? $a->tanggalperiksa->toDateString() : $a->tanggalperiksa),
                'kodebooking' => $a->kodebooking,
                'nomorantrean' => $a->nomorantrean,
                'nama' => $a->nama,
                'norm' => $a->norm,
                'nomorkartu' => $a->nomorkartu,
                'namapoli' => $a->namapoli,
                'namadokter' => $a->namadokter,
                'method' => $a->method,
                'taskid' => (int) $a->taskid,
                'jenispasien' => $a->jenispasien,
            ]);

        return Inertia::render('portal/MonitoringRajal', [
            'rows' => $rows,
            'summary' => $summary,
            'filters' => [
                'tgl_awal' => $tglAwal,
                'tgl_akhir' => $tglAkhir,
                'search' => $search,
                'jenispasien' => $jenispasien,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Halaman Master Diagnosa (`rilt/diagnosa`).
     */
    public function diagnosa(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $rows = DataDiagnosa::query()
            ->when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (DataDiagnosa $d) => [
                'id' => $d->id,
                'nama' => $d->nama,
            ]);

        return Inertia::render('portal/DiagnosaIndex', [
            'rows' => $rows,
            'search' => $search,
        ]);
    }

    public function saveDiagnosa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:data_diagnosas,id'],
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $item = ! empty($data['id']) ? DataDiagnosa::findOrFail($data['id']) : new DataDiagnosa;
        $item->nama = trim($data['nama']);
        $item->save();

        return back()->with('success', 'Data diagnosa berhasil disimpan.');
    }

    public function destroyDiagnosa(DataDiagnosa $diagnosa): RedirectResponse
    {
        $diagnosa->delete();

        return back()->with('success', 'Data diagnosa berhasil dihapus.');
    }

    /**
     * Halaman Bank Darah (`rilt/bank-darah`).
     */
    public function bankDarah(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->toDateString());
        $orders = Schema::hasTable('penunjang_orders')
            ? PenunjangOrder::with('kunjungan')
                ->where('jenis', 'like', '%darah%')
                ->whereDate('created_at', $tanggal)
                ->orderByDesc('id')
                ->limit(100)
                ->get()
                ->map(fn (PenunjangOrder $o) => [
                    'id' => $o->id,
                    'kode' => $o->kunjungan?->kode ?? '-',
                    'pasien' => $o->kunjungan?->nama ?? '-',
                    'norm' => $o->kunjungan?->norm ?? '-',
                    'nama_pemeriksaan' => $o->nama_pemeriksaan,
                    'nilai_hasil' => $o->nilai_hasil,
                    'status' => $o->status ?? '-',
                ])
            : [];

        return Inertia::render('portal/BankDarahIndex', [
            'tanggal' => $tanggal,
            'orders' => $orders,
        ]);
    }
}
