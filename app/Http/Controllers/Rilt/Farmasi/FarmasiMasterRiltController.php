<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Farmasi;

use App\Exports\ObatExport;
use App\Exports\SatuanKemasanExport;
use App\Exports\SupplierObatExport;
use App\Http\Controllers\Controller;
use App\Imports\ObatImport;
use App\Imports\SatuanKemasanImport;
use App\Imports\SupplierObatImport;
use App\Models\MutasiObat;
use App\Models\Obat;
use App\Models\PemesananObat;
use App\Models\SatuanKemasan;
use App\Models\StokObat;
use App\Models\StokOpnameObat;
use App\Models\SupplierObat;
use App\Services\KartuStokService;
use App\Services\MutasiObatService;
use App\Services\TerminologiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FarmasiMasterRiltController extends Controller
{
    public function satuanKemasan(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $rows = SatuanKemasan::when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (SatuanKemasan $s) => ['id' => $s->id, 'nama' => $s->nama]);

        return Inertia::render('farmasi/SatuanKemasanIndex', ['rows' => $rows, 'search' => $search]);
    }

    public function saveSatuanKemasan(Request $request): RedirectResponse
    {
        $data = $request->validate(['id' => ['nullable', 'integer', 'exists:satuan_kemasans,id'], 'nama' => ['required', 'string', 'max:255']]);
        $item = ! empty($data['id']) ? SatuanKemasan::findOrFail($data['id']) : new SatuanKemasan;
        $item->nama = trim($data['nama']);
        $item->save();

        return back()->with('success', 'Satuan & kemasan berhasil disimpan.');
    }

    public function destroySatuanKemasan(SatuanKemasan $satuan): RedirectResponse
    {
        $satuan->delete();

        return back()->with('success', 'Satuan & kemasan berhasil dihapus.');
    }

    public function importSatuanKemasan(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new SatuanKemasanImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import satuan & kemasan berhasil.');
    }

    public function exportSatuanKemasan(): BinaryFileResponse
    {
        return Excel::download(new SatuanKemasanExport, 'satuan_kemasan_'.now()->format('Y-m-d').'.xlsx');
    }

    public function supplierObat(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $rows = SupplierObat::when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('distributor', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (SupplierObat $s) => [
                'id' => $s->id,
                'nama' => $s->nama,
                'alamat' => $s->alamat,
                'distributor' => $s->distributor,
                'kontak' => $s->kontak,
                'email' => $s->email,
                'nohp' => $s->nohp,
            ]);

        return Inertia::render('farmasi/SupplierObatIndex', ['rows' => $rows, 'search' => $search]);
    }

    public function saveSupplierObat(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:supplier_obats,id'],
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kontak' => ['required', 'string', 'max:100'],
            'distributor' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'nohp' => ['nullable', 'string', 'max:30'],
        ]);

        SupplierObat::updateOrCreate(
            ['id' => $data['id'] ?? null],
            [
                'nama' => trim($data['nama']),
                'alamat' => trim($data['alamat']),
                'kontak' => trim($data['kontak']),
                'distributor' => $data['distributor'] ?? null,
                'email' => $data['email'] ?? null,
                'nohp' => $data['nohp'] ?? null,
                'user' => (string) $request->user()->id,
                'pic' => $request->user()->name,
            ]
        );

        return back()->with('success', 'Data supplier obat berhasil disimpan.');
    }

    public function destroySupplierObat(SupplierObat $supplier): RedirectResponse
    {
        $supplier->delete();

        return back()->with('success', 'Supplier obat berhasil dihapus.');
    }

    public function importSupplierObat(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new SupplierObatImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import supplier obat berhasil.');
    }

    public function exportSupplierObat(): BinaryFileResponse
    {
        return Excel::download(new SupplierObatExport, 'supplier_obat_'.now()->format('Y-m-d').'.xlsx');
    }

    public function obat(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '1');
        $kfa = (string) $request->query('kfa', '');
        $stokFilter = (string) $request->query('stok', '');
        $golongan = (string) $request->query('golongan', '');

        $rows = Obat::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('kode_kfa', 'like', "%{$search}%")->orWhere('zat_aktif', 'like', "%{$search}%")))
            ->when($status !== '', fn ($q) => $q->where('status', (int) $status))
            ->when($kfa === 'mapped', fn ($q) => $q->whereNotNull('kode_kfa')->where('kode_kfa', '!=', ''))
            ->when($kfa === 'unmapped', fn ($q) => $q->where(fn ($sub) => $sub->whereNull('kode_kfa')->orWhere('kode_kfa', '')))
            ->when($stokFilter === 'minus', fn ($q) => $q->where('stok_aktual', '<', 0))
            ->when($stokFilter === 'minimum', fn ($q) => $q->whereColumn('stok_aktual', '<=', 'stok_minimum'))
            ->when($golongan !== '', fn ($q) => $q->where('golongan_obat', $golongan))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Obat $o) => [
                'id' => $o->id,
                'nama' => $o->nama,
                'satuan' => $o->satuan,
                'kemasan' => $o->kemasan,
                'konversi_satuan' => (int) ($o->konversi_satuan ?: 1),
                'jenisobat' => $o->jenisobat,
                'golongan_obat' => $o->golongan_obat ?: 'Bebas',
                'harga_beli' => (float) ($o->harga_beli ?? 0),
                'harga_jual' => (float) ($o->harga_jual ?? 0),
                'stok_aktual' => (int) ($o->stok_aktual ?? 0),
                'stok_minimum' => (int) ($o->stok_minimum ?? 0),
                'stok_buffer' => (int) ($o->stok_buffer ?? 0),
                'kode_kfa' => $o->kode_kfa,
                'nama_kfa' => $o->nama_kfa,
                'status' => (int) ($o->status ?? 1),
            ]);

        return Inertia::render('farmasi/ObatIndex', [
            'rows' => $rows,
            'satuans' => SatuanKemasan::orderBy('nama')->pluck('nama'),
            'filters' => ['search' => $search, 'status' => $status, 'kfa' => $kfa, 'stok' => $stokFilter, 'golongan' => $golongan],
        ]);
    }

    public function saveObat(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:obats,id'],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'kemasan' => ['nullable', 'string', 'max:50'],
            'konversi_satuan' => ['required', 'integer', 'min:1'],
            'jenisobat' => ['nullable', 'string', 'max:50'],
            'golongan_obat' => ['nullable', 'in:Bebas,Bebas Terbatas,Keras,OOT,Prekursor,Psikotropika,Narkotika'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'stok_buffer' => ['nullable', 'integer', 'min:0'],
            'kode_kfa' => ['nullable', 'string', 'max:100'],
            'nama_kfa' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $obat = ! empty($data['id']) ? Obat::findOrFail($data['id']) : new Obat;
        $obat->fill([
            'nama' => trim($data['nama']),
            'satuan' => $data['satuan'] ?? null,
            'kemasan' => $data['kemasan'] ?? null,
            'konversi_satuan' => (int) $data['konversi_satuan'],
            'jenisobat' => $data['jenisobat'] ?? 'Obat',
            'golongan_obat' => $data['golongan_obat'] ?? 'Bebas',
            'harga_beli' => $data['harga_beli'],
            'harga_jual' => $data['harga_jual'],
            'stok_minimum' => (int) $data['stok_minimum'],
            'stok_buffer' => (int) ($data['stok_buffer'] ?? 0),
            'kode_kfa' => $data['kode_kfa'] ?? null,
            'nama_kfa' => $data['nama_kfa'] ?? null,
            'status' => (int) ($data['status'] ?? 1),
            'user' => (string) $request->user()->id,
            'pic' => $request->user()->name,
        ]);
        $obat->save();

        return back()->with('success', "Data obat {$obat->nama} berhasil disimpan.");
    }

    public function destroyObat(Obat $obat): RedirectResponse
    {
        $obat->delete();

        return back()->with('success', 'Data obat berhasil dihapus.');
    }

    public function importObat(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'mimes:xlsx', 'max:10240']]);
        Excel::import(new ObatImport, $request->file('file')->getRealPath());

        return back()->with('success', 'Import data obat berhasil.');
    }

    public function exportObat(): BinaryFileResponse
    {
        return Excel::download(new ObatExport, 'obat_backup_'.now()->format('Y-m-d').'.xlsx');
    }

    public function lookupKfa(Request $request, TerminologiService $service): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        try {
            $res = $service->search('kfa', [
                'q' => $q,
                'source' => 'all',
                'product_type' => 'farmasi',
                'page' => 1,
                'size' => 20,
            ]);

            if (! ($res['ok'] ?? false)) {
                return response()->json(['error' => $res['message'] ?? 'Gagal mencari KFA.'], 502);
            }

            return response()->json($service->extractItems($res['data']));
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function stokObat(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $depo = (string) $request->query('depo', '');

        $rows = StokObat::with('obat')
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('no_batch', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")))
            ->when($depo !== '', fn ($q) => $q->where('depo', $depo))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (StokObat $s) => [
                'id' => $s->id,
                'kode' => $s->kode,
                'no_batch' => $s->no_batch,
                'nama' => $s->nama,
                'depo' => $s->depo,
                'jumlah_satuan' => (int) $s->jumlah_satuan,
                'sisa_stok' => (int) $s->sisa_stok,
                'harga_beli' => (float) $s->harga_beli,
                'tgl_input' => $s->tgl_input?->format('Y-m-d') ?? (string) $s->tgl_input,
                'tgl_expire' => $s->tgl_expire?->format('Y-m-d') ?? (string) $s->tgl_expire,
            ]);

        return Inertia::render('farmasi/StokObatIndex', [
            'rows' => $rows,
            'obats' => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'harga_beli', 'konversi_satuan']),
            'filters' => ['search' => $search, 'depo' => $depo],
        ]);
    }

    public function saveStokObat(Request $request, KartuStokService $kartuStok): RedirectResponse
    {
        $data = $request->validate([
            'obat_id' => ['required', 'integer', 'exists:obats,id'],
            'no_batch' => ['nullable', 'string', 'max:100'],
            'depo' => ['required', 'string', 'max:100'],
            'jumlah_satuan' => ['required', 'integer', 'min:1'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'tgl_input' => ['required', 'date'],
            'tgl_expire' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($data, $request, $kartuStok): void {
            $obat = Obat::findOrFail($data['obat_id']);
            $konversi = max(1, (int) ($obat->konversi_satuan ?: 1));
            $qty = (int) $data['jumlah_satuan'];
            $kode = 'STK-'.now()->format('YmdHis').'-'.$obat->id;

            $stok = StokObat::create([
                'kode' => $kode,
                'no_batch' => $data['no_batch'] ?: $kode,
                'obat_id' => (string) $obat->id,
                'nama' => $obat->nama,
                'depo' => $data['depo'],
                'jenis_transaksi' => 'MASUK',
                'jumlah_kemasan' => (int) round($qty / $konversi),
                'jumlah_satuan' => $qty,
                'sisa_stok' => $qty,
                'harga_beli' => (int) $data['harga_beli'],
                'pajak_ppn' => 11,
                'diskon_beli' => 0,
                'harga_pajak' => 0,
                'total_harga' => (int) round(((float) $data['harga_beli'] / $konversi) * $qty),
                'tgl_input' => $data['tgl_input'],
                'tgl_expire' => $data['tgl_expire'] ?: null,
                'status' => '1',
                'user' => (string) $request->user()->id,
                'pic' => $request->user()->name,
            ]);

            $kartuStok->catatMutasi(
                obatId: (int) $obat->id,
                jenisMutasi: 'MASUK',
                masuk: $qty,
                keluar: 0,
                stokObatId: $stok->id,
                referensiTipe: 'StokObat',
                referensiId: $stok->id,
                referensiKode: $stok->kode,
                noBatch: $stok->no_batch,
                tglExpire: $stok->tgl_expire ? (string) $stok->tgl_expire : null,
                depo: $stok->depo,
                keterangan: 'Stok Masuk Manual (RILT)',
                enforceNonNegative: false,
                adjustBatchSisa: false
            );
        });

        return back()->with('success', 'Stok masuk obat berhasil ditambahkan.');
    }

    public function pemesananObat(): Response
    {
        $rows = PemesananObat::withCount('pemesananobatdetails')
            ->orderByDesc('id')
            ->paginate(20)
            ->through(fn (PemesananObat $p) => [
                'id' => $p->id,
                'nomor' => $p->nomor,
                'tgl_pemesanan' => $p->tgl_pemesanan,
                'tgl_kedatangan' => $p->tgl_kedatangan,
                'nama_supplier' => $p->nama_supplier,
                'status' => (string) $p->status,
                'items_count' => $p->pemesananobatdetails_count,
            ]);

        return Inertia::render('farmasi/PemesananObatIndex', ['rows' => $rows]);
    }

    public function terimaPemesanan(Request $request, PemesananObat $pemesanan, KartuStokService $kartuStok): RedirectResponse
    {
        if ((string) $pemesanan->status === '2') {
            return back()->with('error', "PO {$pemesanan->nomor} sudah pernah diterima.");
        }

        $pemesanan->load('pemesananobatdetails');
        DB::transaction(function () use ($pemesanan, $request, $kartuStok): void {
            $now = now();
            foreach ($pemesanan->pemesananobatdetails as $idx => $detail) {
                $obat = Obat::find($detail->obat_id);
                $konversi = max(1, (int) ($obat?->konversi_satuan ?: 1));
                $jumlahSatuan = (int) $detail->jumlah * $konversi;
                $hargaBeli = (int) ($detail->harga ?: $obat?->harga_beli ?: 0);

                $stok = StokObat::create([
                    'kode' => 'PO-'.$pemesanan->id.'-'.($idx + 1).'-'.$now->timestamp,
                    'no_batch' => 'BATCH-PO-'.$pemesanan->id,
                    'obat_id' => (string) $detail->obat_id,
                    'pemesanan_obat_id' => $pemesanan->id,
                    'nama' => $detail->nama,
                    'depo' => 'FARMASI UTAMA',
                    'jenis_transaksi' => 'MASUK',
                    'jumlah_kemasan' => (int) $detail->jumlah,
                    'jumlah_satuan' => $jumlahSatuan,
                    'sisa_stok' => $jumlahSatuan,
                    'harga_beli' => $hargaBeli,
                    'pajak_ppn' => 11,
                    'diskon_beli' => 0,
                    'harga_pajak' => 0,
                    'total_harga' => $hargaBeli * (int) $detail->jumlah,
                    'tgl_input' => $now->format('Y-m-d'),
                    'tgl_expire' => $now->copy()->addYears(2)->format('Y-m-d'),
                    'status' => '1',
                    'user' => (string) $request->user()->id,
                    'pic' => $request->user()->name,
                ]);

                $kartuStok->catatMutasi(
                    obatId: (int) $detail->obat_id,
                    jenisMutasi: 'MASUK',
                    masuk: $jumlahSatuan,
                    keluar: 0,
                    stokObatId: $stok->id,
                    referensiTipe: 'PemesananObat',
                    referensiId: $pemesanan->id,
                    referensiKode: $pemesanan->nomor,
                    noBatch: $stok->no_batch,
                    tglExpire: (string) $stok->tgl_expire,
                    depo: 'FARMASI UTAMA',
                    keterangan: 'Penerimaan PO '.$pemesanan->nomor,
                    enforceNonNegative: false,
                    adjustBatchSisa: false
                );
            }
            $pemesanan->update(['status' => '2', 'tgl_kedatangan' => $now->format('Y-m-d')]);
        });

        return back()->with('success', "PO {$pemesanan->nomor} berhasil diterima ke stok.");
    }

    public function stokOpname(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $rows = StokOpnameObat::with('obat')
            ->when($search !== '', fn ($q) => $q->where('nama_obat', 'like', "%{$search}%")->orWhere('kode_opname', 'like', "%{$search}%"))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (StokOpnameObat $o) => [
                'id' => $o->id,
                'kode_opname' => $o->kode_opname,
                'tgl_opname' => $o->tgl_opname,
                'nama_obat' => $o->nama_obat,
                'depo' => $o->depo,
                'stok_sistem' => (int) $o->stok_sistem,
                'stok_fisik' => (int) $o->stok_fisik,
                'selisih' => (int) $o->selisih,
                'alasan' => $o->alasan,
            ]);

        return Inertia::render('farmasi/StokOpnameIndex', [
            'rows' => $rows,
            'obats' => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'stok_aktual', 'satuan']),
            'minusCount' => Obat::where('stok_aktual', '<', 0)->count(),
            'search' => $search,
        ]);
    }

    public function saveStokOpname(Request $request, KartuStokService $kartuStok): RedirectResponse
    {
        $data = $request->validate([
            'obat_id' => ['required', 'integer', 'exists:obats,id'],
            'depo' => ['required', 'string', 'max:100'],
            'tgl_opname' => ['required', 'date'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'alasan' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request, $kartuStok): void {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $stokSistem = (int) $obat->stok_aktual;
            $stokFisik = (int) $data['stok_fisik'];
            $selisih = $stokFisik - $stokSistem;
            $kode = 'OPN-'.now()->format('YmdHis').'-'.$obat->id;

            StokOpnameObat::create([
                'kode_opname' => $kode,
                'obat_id' => $obat->id,
                'nama_obat' => $obat->nama,
                'depo' => $data['depo'],
                'tgl_opname' => $data['tgl_opname'],
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'selisih' => $selisih,
                'alasan' => $data['alasan'],
                'user_id' => $request->user()->id,
                'pic' => $request->user()->name,
            ]);

            if ($selisih !== 0) {
                $kartuStok->catatMutasi(
                    obatId: (int) $obat->id,
                    jenisMutasi: 'OPNAME',
                    masuk: $selisih > 0 ? $selisih : 0,
                    keluar: $selisih < 0 ? abs($selisih) : 0,
                    referensiTipe: 'StokOpnameObat',
                    referensiKode: $kode,
                    depo: $data['depo'],
                    keterangan: $data['alasan'],
                    enforceNonNegative: false,
                    adjustBatchSisa: false
                );
            }
        });

        return back()->with('success', 'Stok opname berhasil dicatat.');
    }

    public function normalisasiStokMinus(Request $request, KartuStokService $kartuStok): RedirectResponse
    {
        $count = 0;
        DB::transaction(function () use (&$count, $request, $kartuStok): void {
            $minus = Obat::where('stok_aktual', '<', 0)->lockForUpdate()->get();
            foreach ($minus as $obat) {
                $selisih = abs((int) $obat->stok_aktual);
                $kode = 'OPN-NORM-'.now()->format('YmdHis').'-'.$obat->id;
                StokOpnameObat::create([
                    'kode_opname' => $kode,
                    'obat_id' => $obat->id,
                    'nama_obat' => $obat->nama,
                    'depo' => 'FARMASI UTAMA',
                    'tgl_opname' => now()->format('Y-m-d'),
                    'stok_sistem' => (int) $obat->stok_aktual,
                    'stok_fisik' => 0,
                    'selisih' => $selisih,
                    'alasan' => 'Normalisasi Stok Minus',
                    'user_id' => $request->user()->id,
                    'pic' => $request->user()->name,
                ]);
                $kartuStok->catatMutasi(
                    obatId: (int) $obat->id,
                    jenisMutasi: 'OPNAME',
                    masuk: $selisih,
                    keluar: 0,
                    referensiTipe: 'StokOpnameObat',
                    referensiKode: $kode,
                    depo: 'FARMASI UTAMA',
                    keterangan: 'Normalisasi Stok Minus',
                    enforceNonNegative: false,
                    adjustBatchSisa: false
                );
                $count++;
            }
        });

        return back()->with('success', "Normalisasi selesai untuk {$count} obat stok minus.");
    }

    public function mutasiDepo(Request $request): Response
    {
        $status = (string) $request->query('status', '');
        $rows = MutasiObat::with('details')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (MutasiObat $m) => [
                'id' => $m->id,
                'kode_mutasi' => $m->kode_mutasi,
                'tanggal' => $m->created_at?->format('Y-m-d H:i'),
                'depo_asal' => $m->depo_asal,
                'depo_tujuan' => $m->depo_tujuan,
                'status' => $m->status,
                'keterangan' => $m->keterangan,
                'items_count' => $m->details->count(),
            ]);

        return Inertia::render('farmasi/MutasiDepoIndex', [
            'rows' => $rows,
            'obats' => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'satuan']),
            'depos' => [StokObat::DEPO_FARMASI, StokObat::DEPO_IGD, StokObat::DEPO_RAJAL, StokObat::DEPO_RANAP],
            'statusFilter' => $status,
        ]);
    }

    public function requestMutasi(Request $request, MutasiObatService $service): RedirectResponse
    {
        $data = $request->validate([
            'depo_asal' => ['required', 'string'],
            'depo_tujuan' => ['required', 'string', 'different:depo_asal'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.qty_request' => ['required', 'integer', 'min:1'],
        ]);

        $service->buatRequest($data['depo_asal'], $data['depo_tujuan'], $data['items'], $data['keterangan'] ?? null);

        return back()->with('success', 'Request mutasi antar depo berhasil dibuat.');
    }

    public function approveMutasi(Request $request, MutasiObat $mutasi, MutasiObatService $service): RedirectResponse
    {
        $mutasi->load('details');
        $qtyMap = [];
        foreach ($mutasi->details as $d) {
            $qtyMap[$d->id] = (int) $d->qty_request;
        }
        $service->setujuiDanKirim($mutasi, $qtyMap, $request->input('catatan'));

        return back()->with('success', "Mutasi {$mutasi->kode_mutasi} disetujui.");
    }

    public function tolakMutasi(Request $request, MutasiObat $mutasi, MutasiObatService $service): RedirectResponse
    {
        $service->tolak($mutasi, $request->input('catatan', 'Ditolak'));

        return back()->with('success', "Mutasi {$mutasi->kode_mutasi} ditolak.");
    }
}
