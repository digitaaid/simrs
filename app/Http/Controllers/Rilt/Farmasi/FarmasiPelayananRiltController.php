<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Farmasi;

use App\Http\Controllers\Controller;
use App\Models\Apoteker;
use App\Models\Obat;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObat;
use App\Services\KartuStokService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class FarmasiPelayananRiltController extends Controller
{
    /**
     * Halaman Penjualan Obat (OTC / Resep Luar).
     */
    public function penjualanObat(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $rows = ResepFarmasi::with(['resepfarmasidetails'])
            ->whereNull('kunjungan_id')
            ->when($tanggal !== '' && $search === '', fn ($q) => $q->whereDate('waktu', $tanggal))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")))
            ->orderByDesc('waktu')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (ResepFarmasi $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu?->format('Y-m-d H:i'),
                'nama' => $r->nama,
                'norm' => $r->norm,
                'dokter_luar' => $r->namadokter,
                'status' => (string) $r->status,
                'total' => (float) $r->resepfarmasidetails->sum('subtotal'),
                'items_count' => $r->resepfarmasidetails->count(),
            ]);

        return Inertia::render('farmasi/PenjualanObatIndex', [
            'rows' => $rows,
            'apotekers' => Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama']),
            'filters' => ['tanggal' => $tanggal, 'search' => $search, 'status' => $status],
        ]);
    }

    /**
     * Simpan transaksi Penjualan Obat (OTC / Resep Luar).
     */
    public function simpanPenjualanObat(Request $request, KartuStokService $kartuStok): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'norm' => ['nullable', 'string', 'max:50'],
            'nohp' => ['nullable', 'string', 'max:30'],
            'dokter_luar' => ['nullable', 'string', 'max:150'],
            'apoteker_id' => ['nullable', 'integer', 'exists:apotekers,id'],
            'penerima_obat' => ['nullable', 'string', 'max:150'],
            'catatan_pio' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
            'items.*.frekuensi' => ['nullable', 'string', 'max:100'],
            'items.*.waktu' => ['nullable', 'string', 'max:100'],
        ]);

        $actor = $request->user();
        $apoteker = ! empty($data['apoteker_id']) ? Apoteker::find($data['apoteker_id']) : null;

        DB::transaction(function () use ($data, $actor, $apoteker, $kartuStok): void {
            $kode = 'OTC'.now()->format('YmdHis').rand(10, 99);
            $resep = ResepFarmasi::create([
                'kode' => $kode,
                'waktu' => now(),
                'norm' => $data['norm'] ?: '-',
                'nama' => $data['nama'],
                'namadokter' => $data['dokter_luar'] ?: 'Pembelian Bebas (OTC)',
                'apoteker' => $apoteker?->nama,
                'penerima_obat' => $data['penerima_obat'] ?: $data['nama'],
                'catatan_pio' => $data['catatan_pio'] ?: null,
                'status' => '2',
                'user' => (string) $actor->id,
                'pic' => $actor->name,
            ]);

            foreach ($data['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                $qty = (int) $item['jumlah'];
                $harga = (float) $item['harga'];

                ResepFarmasiDetail::create([
                    'resep_farmasi_id' => $resep->id,
                    'koderesep' => $resep->kode,
                    'obat_id' => $obat->id,
                    'nama' => $obat->nama,
                    'harga' => $harga,
                    'jumlah' => $qty,
                    'subtotal' => $harga * $qty,
                    'frekuensi' => $item['frekuensi'] ?? null,
                    'waktu' => $item['waktu'] ?? null,
                    'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                ]);

                $kartuStok->catatMutasi(
                    obatId: (int) $obat->id,
                    jenisMutasi: 'KELUAR',
                    masuk: 0,
                    keluar: $qty,
                    referensiTipe: 'ResepFarmasi',
                    referensiId: $resep->id,
                    referensiKode: $resep->kode,
                    depo: 'FARMASI UTAMA',
                    keterangan: 'Penjualan OTC '.$resep->kode,
                    enforceNonNegative: false,
                    adjustBatchSisa: true
                );
            }
        });

        return back()->with('success', 'Transaksi penjualan obat berhasil disimpan.');
    }

    /**
     * Ubah status transaksi penjualan OTC (serahkan / batalkan).
     */
    public function updateStatusPenjualan(Request $request, ResepFarmasi $resep): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:1,2,3']]);
        $resep->update(['status' => $data['status']]);

        return back()->with('success', "Status transaksi {$resep->kode} diperbarui.");
    }

    /**
     * Halaman Penerimaan Resep Obat (Rajal / IGD / Ranap).
     */
    public function penerimaanResep(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $rows = ResepObat::with(['resepobatdetails', 'kunjungan.units', 'kunjungan.dokters'])
            ->when($tanggal !== '' && $search === '', fn ($q) => $q->whereDate('waktu', $tanggal))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('nama', 'like', "%{$search}%")->orWhere('norm', 'like', "%{$search}%")->orWhere('kode', 'like', "%{$search}%")->orWhere('kodebooking', 'like', "%{$search}%")))
            ->orderByDesc('waktu')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ResepObat $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'kodebooking' => $r->kodebooking,
                'waktu' => $r->waktu?->format('Y-m-d H:i'),
                'norm' => $r->norm,
                'nama' => $r->nama,
                'unit' => $r->kunjungan?->units?->nama ?? $r->namaunit,
                'dokter' => $r->kunjungan?->dokters?->nama ?? $r->namadokter,
                'status' => (string) $r->status,
                'items' => $r->resepobatdetails->map(fn ($d) => [
                    'nama' => $d->nama,
                    'jumlah' => $d->jumlah,
                    'aturan' => trim(($d->frekuensi ?? '').' '.($d->waktu ?? '')),
                ]),
            ]);

        return Inertia::render('farmasi/PenerimaanResepIndex', [
            'rows' => $rows,
            'filters' => ['tanggalperiksa' => $tanggal, 'search' => $search, 'status' => $status],
        ]);
    }

    /**
     * Proses status penerimaan / penyerahan resep obat.
     */
    public function prosesResep(Request $request, ResepObat $resep): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:1,2,3']]);
        $resep->update(['status' => $data['status']]);

        return back()->with('success', "Status resep {$resep->kode} diperbarui.");
    }

    /**
     * Pencarian obat aktif untuk form OTC / resep.
     */
    public function cariObat(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $items = Obat::where('status', 1)
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->limit(15)
            ->get(['id', 'nama', 'harga_jual', 'stok_aktual', 'satuan'])
            ->map(fn (Obat $o) => [
                'id' => $o->id,
                'nama' => $o->nama,
                'harga_jual' => (float) ($o->harga_jual ?? 0),
                'stok_aktual' => (int) ($o->stok_aktual ?? 0),
                'satuan' => $o->satuan,
            ]);

        return response()->json($items);
    }
}
