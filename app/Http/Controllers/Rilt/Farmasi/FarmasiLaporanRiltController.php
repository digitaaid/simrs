<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Farmasi;

use App\Exports\LaporanPengeluaranObatExport;
use App\Exports\RiwayatPengeluaranObatExport;
use App\Http\Controllers\Controller;
use App\Models\Apoteker;
use App\Models\Obat;
use App\Models\PemesananObat;
use App\Models\PemesananObatDetail;
use App\Models\ResepFarmasi;
use App\Models\StokObat;
use App\Models\SupplierObat;
use App\Services\LaporanPengeluaranObatService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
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

    /**
     * Dashboard Monitoring Expired Date (Near-ED) & Stok Minimum / Buffer.
     */
    public function monitoringStok(Request $request): Response
    {
        $bulanEd = in_array((int) $request->query('bulan_ed', 6), [3, 6, 12], true) ? (int) $request->query('bulan_ed', 6) : 6;
        $depo = trim((string) $request->query('depo', ''));
        $search = trim((string) $request->query('search', ''));
        $today = now()->format('Y-m-d');
        $batasEd = now()->addMonths($bulanEd)->format('Y-m-d');

        $expiredBatches = StokObat::with('obat:id,nama,satuan,golongan_obat')
            ->where('sisa_stok', '>', 0)
            ->whereNotNull('tgl_expire')
            ->whereDate('tgl_expire', '<', $today)
            ->when($depo !== '', fn ($q) => $q->where('depo', $depo))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('no_batch', 'like', "%{$search}%")))
            ->orderBy('tgl_expire')
            ->limit(100)
            ->get()
            ->map(fn (StokObat $s) => [
                'id' => $s->id,
                'obat_id' => (int) $s->obat_id,
                'nama' => $s->obat?->nama ?? $s->nama,
                'satuan' => $s->obat?->satuan ?? '-',
                'no_batch' => $s->no_batch ?: $s->kode,
                'depo' => $s->depo,
                'sisa_stok' => (int) $s->sisa_stok,
                'tgl_expire' => $s->tgl_expire ? Carbon::parse($s->tgl_expire)->format('Y-m-d') : null,
                'sisa_hari' => $s->tgl_expire ? (int) now()->startOfDay()->diffInDays(Carbon::parse($s->tgl_expire)->startOfDay(), false) : null,
            ]);

        $nearEdBatches = StokObat::with('obat:id,nama,satuan,golongan_obat')
            ->where('sisa_stok', '>', 0)
            ->whereNotNull('tgl_expire')
            ->whereDate('tgl_expire', '>=', $today)
            ->whereDate('tgl_expire', '<=', $batasEd)
            ->when($depo !== '', fn ($q) => $q->where('depo', $depo))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('no_batch', 'like', "%{$search}%")))
            ->orderBy('tgl_expire')
            ->limit(150)
            ->get()
            ->map(fn (StokObat $s) => [
                'id' => $s->id,
                'obat_id' => (int) $s->obat_id,
                'nama' => $s->obat?->nama ?? $s->nama,
                'satuan' => $s->obat?->satuan ?? '-',
                'no_batch' => $s->no_batch ?: $s->kode,
                'depo' => $s->depo,
                'sisa_stok' => (int) $s->sisa_stok,
                'tgl_expire' => $s->tgl_expire ? Carbon::parse($s->tgl_expire)->format('Y-m-d') : null,
                'sisa_hari' => $s->tgl_expire ? (int) now()->startOfDay()->diffInDays(Carbon::parse($s->tgl_expire)->startOfDay(), false) : null,
            ]);

        $lowStockObats = Obat::query()
            ->where('status', 1)
            ->where(fn ($q) => $q
                ->where('stok_aktual', '<', 0)
                ->orWhereRaw('COALESCE(stok_aktual, 0) <= COALESCE(stok_minimum, 0) + COALESCE(stok_buffer, 0)'))
            ->when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderByRaw('COALESCE(stok_aktual, 0) ASC')
            ->limit(200)
            ->get()
            ->map(function (Obat $o): array {
                $aktual = (int) ($o->stok_aktual ?? 0);
                $min = (int) ($o->stok_minimum ?? 0);
                $buffer = (int) ($o->stok_buffer ?? 0);
                $target = $min + $buffer;
                $rekomendasi = max(1, $target - $aktual);

                return [
                    'id' => $o->id,
                    'nama' => $o->nama,
                    'satuan' => $o->satuan,
                    'golongan_obat' => $o->golongan_obat ?: 'Bebas',
                    'stok_aktual' => $aktual,
                    'stok_minimum' => $min,
                    'stok_buffer' => $buffer,
                    'harga_beli' => (float) ($o->harga_beli ?? 0),
                    'rekomendasi_po' => $rekomendasi,
                    'status_stok' => $aktual < 0 ? 'Minus' : ($aktual <= $min ? 'Di Bawah Min' : 'Buffer'),
                ];
            });

        $summary = [
            'expired_count' => $expiredBatches->count(),
            'near_ed_count' => $nearEdBatches->count(),
            'minus_count' => Obat::where('status', 1)->where('stok_aktual', '<', 0)->count(),
            'low_stock_count' => $lowStockObats->count(),
        ];

        return Inertia::render('farmasi/MonitoringStokIndex', [
            'expiredBatches' => $expiredBatches,
            'nearEdBatches' => $nearEdBatches,
            'lowStockObats' => $lowStockObats,
            'suppliers' => SupplierObat::orderBy('nama')->get(['id', 'nama']),
            'depos' => array_keys(StokObat::DEPOS),
            'summary' => $summary,
            'filters' => ['bulan_ed' => $bulanEd, 'depo' => $depo, 'search' => $search],
        ]);
    }

    /**
     * Buat draft PO (PemesananObat) dari daftar obat di bawah stok minimum/buffer.
     */
    public function buatPoStokMin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:supplier_obats,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $supplier = SupplierObat::findOrFail($data['supplier_id']);
        $actor = $request->user();
        $poNomor = '';

        DB::transaction(function () use ($data, $supplier, $actor, &$poNomor): void {
            $kode = 'PO-'.now()->format('YmdHis').'-'.rand(10, 99);
            $poNomor = 'PO/'.now()->format('Ym').'/'.rand(1000, 9999);
            $po = PemesananObat::create([
                'kode' => $kode,
                'nomor' => $poNomor,
                'tgl_pemesanan' => now()->format('Y-m-d'),
                'jenis_obat' => 'Reguler',
                'keterangan' => $data['keterangan'] ?: 'Draft PO dari Monitoring Stok Minimum/Buffer',
                'penanggungjawab' => $actor->name,
                'jabatan' => 'Apoteker Penanggung Jawab',
                'sipa' => '-',
                'supplier_id' => $supplier->id,
                'nama_supplier' => $supplier->nama,
                'alamat_supplier' => $supplier->alamat ?: '-',
                'nohp_supplier' => $supplier->nohp ?: $supplier->kontak ?: '-',
                'nama_sarana' => config('app.name', 'Klinik Utama'),
                'alamat_sarana' => '-',
                'no_izin_sarana' => '-',
                'apoteker' => $actor->name,
                'status' => '1',
                'pic' => $actor->name,
                'user' => (string) $actor->id,
            ]);

            foreach ($data['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                $harga = (float) ($obat->harga_beli ?? 0);
                $jumlah = (int) $item['jumlah'];
                PemesananObatDetail::create([
                    'pemesanan_obat_id' => $po->id,
                    'obat_id' => $obat->id,
                    'nama' => $obat->nama,
                    'kekuatan' => (string) ($obat->kekuatan ?? '-'),
                    'zat_aktif' => (string) ($obat->zat_aktif ?? '-'),
                    'satuan' => $obat->satuan ?: 'pcs',
                    'kemasan' => (string) ($obat->kemasan ?? $obat->satuan ?: 'pcs'),
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'total' => $jumlah * $harga,
                    'status' => '1',
                    'pic' => $actor->name,
                    'user' => (string) $actor->id,
                ]);
            }
        });

        return to_route('rilt.farmasi.pemesanan-obat')->with('success', "Draft PO {$poNomor} berhasil dibuat dari monitoring stok minimum.");
    }

    /**
     * Modul Narkotika, Psikotropika, Prekursor, OOT: Laporan Mutasi Bulanan (SIPNAP) & SP Khusus.
     */
    public function narkotikaSipnap(Request $request): Response
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $golongan = (string) $request->query('golongan', '');
        $golonganKhusus = ['Narkotika', 'Psikotropika', 'Prekursor', 'OOT'];

        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $obats = Obat::query()
            ->whereIn('golongan_obat', $golongan !== '' ? [$golongan] : $golonganKhusus)
            ->orderBy('golongan_obat')
            ->orderBy('nama')
            ->get(['id', 'nama', 'satuan', 'kemasan', 'zat_aktif', 'kekuatan', 'golongan_obat', 'kode_kfa', 'stok_aktual', 'harga_beli']);

        $obatIds = $obats->pluck('id')->all();

        $mutasiMap = empty($obatIds) ? collect() : DB::table('kartu_stok_obats')
            ->selectRaw('obat_id, SUM(masuk) as total_masuk, SUM(keluar) as total_keluar')
            ->whereIn('obat_id', $obatIds)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('obat_id')
            ->get()
            ->keyBy('obat_id');

        $saldoAwalMap = empty($obatIds) ? collect() : DB::table('kartu_stok_obats')
            ->selectRaw('obat_id, SUM(masuk) - SUM(keluar) as net_sebelum')
            ->whereIn('obat_id', $obatIds)
            ->where('created_at', '<', $start)
            ->groupBy('obat_id')
            ->get()
            ->keyBy('obat_id');

        $sipnapRows = $obats->map(function (Obat $o) use ($mutasiMap, $saldoAwalMap): array {
            $m = $mutasiMap->get($o->id);
            $s = $saldoAwalMap->get($o->id);
            $masuk = (int) ($m->total_masuk ?? 0);
            $keluar = (int) ($m->total_keluar ?? 0);
            $stokAwal = $s ? (int) $s->net_sebelum : max(0, (int) ($o->stok_aktual ?? 0) - $masuk + $keluar);
            $stokAkhir = $stokAwal + $masuk - $keluar;

            return [
                'id' => $o->id,
                'kode_kfa' => $o->kode_kfa,
                'nama' => $o->nama,
                'zat_aktif' => $o->zat_aktif,
                'kekuatan' => $o->kekuatan,
                'satuan' => $o->satuan,
                'golongan_obat' => $o->golongan_obat,
                'stok_awal' => $stokAwal,
                'pemasukan' => $masuk,
                'pengeluaran' => $keluar,
                'stok_akhir' => $stokAkhir,
            ];
        })->values();

        $spRows = PemesananObat::withCount('pemesananobatdetails')
            ->whereIn('jenis_obat', $golonganKhusus)
            ->when($golongan !== '', fn ($q) => $q->where('jenis_obat', $golongan))
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn (PemesananObat $p) => [
                'id' => $p->id,
                'nomor' => $p->nomor,
                'tgl_pemesanan' => $p->tgl_pemesanan instanceof Carbon ? $p->tgl_pemesanan->format('Y-m-d') : (string) $p->tgl_pemesanan,
                'jenis_obat' => $p->jenis_obat,
                'nama_supplier' => $p->nama_supplier,
                'apoteker' => $p->apoteker,
                'sipa' => $p->sipa,
                'status' => (string) $p->status,
                'items_count' => $p->pemesananobatdetails_count,
            ]);

        return Inertia::render('farmasi/NarkotikaSipnapIndex', [
            'sipnapRows' => $sipnapRows,
            'spRows' => $spRows,
            'obatOptions' => $obats->map(fn (Obat $o) => [
                'id' => $o->id,
                'nama' => $o->nama,
                'satuan' => $o->satuan,
                'golongan_obat' => $o->golongan_obat,
                'harga_beli' => (float) ($o->harga_beli ?? 0),
            ]),
            'suppliers' => SupplierObat::orderBy('nama')->get(['id', 'nama', 'alamat', 'nohp', 'kontak']),
            'apotekers' => Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'sipa']),
            'filters' => ['bulan' => $bulan, 'golongan' => $golongan],
        ]);
    }

    /**
     * Buat Surat Pesanan (SP) Khusus Narkotika / Psikotropika / Prekursor / OOT.
     */
    public function simpanSpKhusus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_obat' => ['required', 'in:Narkotika,Psikotropika,Prekursor,OOT'],
            'supplier_id' => ['required', 'integer', 'exists:supplier_obats,id'],
            'apoteker_id' => ['nullable', 'integer', 'exists:apotekers,id'],
            'sipa' => ['nullable', 'string', 'max:100'],
            'no_izin_sarana' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $supplier = SupplierObat::findOrFail($data['supplier_id']);
        $apoteker = ! empty($data['apoteker_id']) ? Apoteker::find($data['apoteker_id']) : null;
        $actor = $request->user();
        $prefix = match ($data['jenis_obat']) {
            'Narkotika' => 'SP-NARK',
            'Psikotropika' => 'SP-PSIK',
            'Prekursor' => 'SP-PREK',
            default => 'SP-OOT',
        };
        $nomor = "{$prefix}/".now()->format('Ym').'/'.rand(100, 999);

        DB::transaction(function () use ($data, $supplier, $apoteker, $actor, $nomor): void {
            $po = PemesananObat::create([
                'kode' => 'SP-'.now()->format('YmdHis').'-'.rand(10, 99),
                'nomor' => $nomor,
                'tgl_pemesanan' => now()->format('Y-m-d'),
                'jenis_obat' => $data['jenis_obat'],
                'keterangan' => $data['keterangan'] ?? null,
                'penanggungjawab' => $apoteker?->nama ?? $actor->name,
                'jabatan' => 'Apoteker Penanggung Jawab',
                'sipa' => $data['sipa'] ?: ($apoteker?->sipa ?? '-'),
                'supplier_id' => $supplier->id,
                'nama_supplier' => $supplier->nama,
                'alamat_supplier' => $supplier->alamat ?: '-',
                'nohp_supplier' => $supplier->nohp ?: $supplier->kontak ?: '-',
                'nama_sarana' => config('app.name', 'Klinik Utama'),
                'alamat_sarana' => '-',
                'no_izin_sarana' => ($data['no_izin_sarana'] ?? null) ?: '-',
                'apoteker' => $apoteker?->nama ?? $actor->name,
                'status' => '1',
                'pic' => $actor->name,
                'user' => (string) $actor->id,
            ]);

            foreach ($data['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                $harga = (float) ($obat->harga_beli ?? 0);
                $jumlah = (int) $item['jumlah'];
                PemesananObatDetail::create([
                    'pemesanan_obat_id' => $po->id,
                    'obat_id' => $obat->id,
                    'nama' => $obat->nama,
                    'kekuatan' => (string) ($obat->kekuatan ?? '-'),
                    'zat_aktif' => (string) ($obat->zat_aktif ?? '-'),
                    'satuan' => $obat->satuan ?: 'pcs',
                    'kemasan' => (string) ($obat->kemasan ?? $obat->satuan ?: 'pcs'),
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'total' => $jumlah * $harga,
                    'status' => '1',
                    'pic' => $actor->name,
                    'user' => (string) $actor->id,
                ]);
            }
        });

        return back()->with('success', "Surat Pesanan Khusus {$nomor} berhasil dibuat.");
    }

    /**
     * Cetak PDF Surat Pesanan (SP) Khusus.
     */
    public function printSpKhusus(PemesananObat $pemesanan): HttpResponse
    {
        $pemesanan->load('pemesananobatdetails');
        $pdf = Pdf::loadView('print.pdf_sp_khusus', ['po' => $pemesanan]);

        return $pdf->stream('SP-Khusus-'.str_replace(['/', '\\'], '-', $pemesanan->nomor).'.pdf');
    }
}
