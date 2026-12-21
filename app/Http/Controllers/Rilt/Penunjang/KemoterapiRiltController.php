<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Penunjang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\ResepKemoterapi;
use App\Models\ResepKemoterapiDetail;
use App\Services\KartuStokService;
use App\Services\SatusehatFarmasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class KemoterapiRiltController extends Controller
{
    public function index(Request $request): Response
    {
        $tanggalMulai = (string) $request->input('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = (string) $request->input('tanggal_selesai', now()->format('Y-m-d'));
        $filterStatus = (string) $request->input('status', '');
        $search = trim((string) $request->input('search', ''));

        $query = ResepKemoterapi::query()->latest('waktu');

        if ($tanggalMulai !== '') {
            $query->whereDate('waktu', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai !== '') {
            $query->whereDate('waktu', '<=', $tanggalSelesai);
        }
        if ($filterStatus !== '') {
            $query->where('status', $filterStatus);
        }
        if ($search !== '') {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term): void {
                $q->where('kode', 'like', $term)
                    ->orWhere('norm', 'like', $term)
                    ->orWhere('nama', 'like', $term)
                    ->orWhere('regimen', 'like', $term)
                    ->orWhere('diagnosa', 'like', $term)
                    ->orWhere('dpjp', 'like', $term);
            });
        }

        $reseps = $query->with(['details', 'kunjungan.units:kode,nama'])
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ResepKemoterapi $r): array => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu?->format('Y-m-d\TH:i'),
                'waktu_label' => $r->waktu?->format('d/m/Y H:i'),
                'norm' => $r->norm,
                'nama' => $r->nama,
                'kunjungan_id' => $r->kunjungan_id,
                'kodekunjungan' => $r->kodekunjungan,
                'unit_nama' => $r->kunjungan?->units?->nama,
                'diagnosa' => $r->diagnosa,
                'diagnosa_icd10' => $r->diagnosa_icd10,
                'regimen' => $r->regimen,
                'siklus_ke' => $r->siklus_ke,
                'berat_badan' => $r->berat_badan,
                'tinggi_badan' => $r->tinggi_badan,
                'bsa' => $r->bsa,
                'premedikasi' => $r->premedikasi,
                'protokol_obat' => $r->protokol_obat,
                'instruksi_pemberian' => $r->instruksi_pemberian,
                'catatan' => $r->catatan,
                'dpjp' => $r->dpjp,
                'status' => (string) $r->status,
                'status_label' => $r->statusLabel(),
                'stok_dipotong_at' => $r->stok_dipotong_at?->format('d/m/Y H:i'),
                'satusehat_synced_at' => $r->satusehat_synced_at?->format('d/m/Y H:i'),
                'apoteker' => $r->apoteker,
                'pic' => $r->pic,
                'details' => $r->details->map(fn (ResepKemoterapiDetail $d): array => [
                    'id' => $d->id,
                    'obat_id' => $d->obat_id,
                    'nama' => $d->nama,
                    'satuan' => $d->satuan,
                    'jumlah' => (int) $d->jumlah,
                    'harga' => (float) $d->harga,
                    'subtotal' => (float) $d->subtotal,
                    'depo' => $d->depo ?: 'FARMASI UTAMA',
                    'keterangan' => $d->keterangan,
                ])->values(),
            ]);

        return Inertia::render('penunjang/KemoterapiIndex', [
            'reseps' => $reseps,
            'filters' => [
                'search' => $search,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'status' => $filterStatus,
            ],
            'statusLabels' => ResepKemoterapi::STATUS_LABELS,
            'dokters' => Dokter::orderBy('nama')->pluck('nama')->values(),
            'obatKemoterapi' => Obat::where('status', 1)
                ->where('jenisobat', 'Obat Kemoterapi')
                ->orderBy('nama')
                ->get(['id', 'nama', 'satuan', 'stok_aktual']),
            'penunjangKemoterapi' => Obat::where('status', 1)
                ->where('jenisobat', 'Penunjang Kemoterapi')
                ->orderBy('nama')
                ->get(['id', 'nama', 'satuan', 'stok_aktual']),
            'bmhpKemoterapi' => Obat::where('status', 1)
                ->whereIn('jenisobat', ['BMHP', 'Alkes', 'BHP', 'BMHP Kemoterapi'])
                ->orderBy('nama')
                ->get(['id', 'nama', 'satuan', 'stok_aktual']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveRecord($request, null);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return $this->saveRecord($request, $id);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $this->ensureAuthorized('mengubah status resep kemoterapi');

        $validated = $request->validate([
            'status' => ['required', 'in:1,2,3,99'],
        ]);

        $resep = ResepKemoterapi::findOrFail($id);
        $resep->update([
            'status' => $validated['status'],
            'pic' => $request->user()?->name,
        ]);

        return redirect()->back()->with(
            'success',
            'Status resep kemoterapi '.$resep->kode.' diperbarui menjadi '.$resep->statusLabel().'.'
        );
    }

    public function serahkanObat(Request $request, int $id): RedirectResponse
    {
        $this->ensureAuthorized('menyerahkan obat kemoterapi');
        $user = $request->user();

        $resep = ResepKemoterapi::with('details.obat')->findOrFail($id);

        if ($resep->stok_dipotong_at) {
            return redirect()->back()->with(
                'warning',
                'Obat kemoterapi '.$resep->kode.' sudah pernah diserahkan & dipotong dari stok.'
            );
        }

        if ($resep->details->isEmpty()) {
            return redirect()->back()->with(
                'warning',
                'Belum ada item obat pada resep '.$resep->kode.'. Silakan Edit dan tambahkan item obat terlebih dahulu.'
            );
        }

        try {
            DB::transaction(function () use ($resep, $user): void {
                $this->potongStokDanBuatBilling($resep, $user);

                $resep->update([
                    'status' => '3',
                    'stok_dipotong_at' => now(),
                    'apoteker' => $user?->name,
                    'pic' => $user?->name,
                ]);
            });

            return redirect()->back()->with(
                'success',
                'Obat kemoterapi '.$resep->kode.' berhasil diserahkan, stok farmasi terpotong & masuk billing.'
            );
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menyerahkan obat kemoterapi: '.$th->getMessage());
        }
    }

    public function syncSatuSehat(int $id): RedirectResponse
    {
        try {
            $resep = ResepKemoterapi::findOrFail($id);
            $result = app(SatusehatFarmasiService::class)->syncResepKemoterapi($resep);

            return redirect()->back()->with($result['ok'] ? 'success' : 'warning', $result['message']);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal sinkronisasi SatuSehat: '.$th->getMessage());
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->ensureAuthorized('menghapus resep kemoterapi');

        try {
            $resep = ResepKemoterapi::with('details.obat')->findOrFail($id);
            $kode = $resep->kode;

            DB::transaction(function () use ($resep, $kode): void {
                if ($resep->stok_dipotong_at) {
                    $this->restoreStokDanHapusBilling($resep, $resep->details, 'Batal/Hapus Resep Kemoterapi '.$kode);
                }
                $resep->details()->delete();
                $resep->delete();
            });

            return redirect()->back()->with('success', 'Resep kemoterapi '.$kode.' berhasil dihapus.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menghapus resep kemoterapi: '.$th->getMessage());
        }
    }

    public function cariKunjungan(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $query = Kunjungan::with(['units:kode,nama', 'dokters:kodedokter,nama']);

        if ($q !== '') {
            $like = '%'.$q.'%';
            $query->where(function ($sub) use ($like): void {
                $sub->where('kode', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like);
            });
        }

        $items = $query->orderByDesc('tgl_masuk')
            ->limit(25)
            ->get(['id', 'kode', 'norm', 'nama', 'unit', 'dokter', 'tgl_masuk', 'jaminan'])
            ->map(fn (Kunjungan $k): array => [
                'id' => $k->id,
                'kode' => $k->kode,
                'norm' => $k->norm,
                'nama' => $k->nama,
                'unit_nama' => $k->units?->nama ?? $k->unit,
                'dokter_nama' => $k->dokters?->nama ?? null,
                'tgl_masuk' => $k->tgl_masuk ? (string) $k->tgl_masuk : null,
            ]);

        return response()->json(['items' => $items]);
    }

    public function cariPasien(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json(['items' => []]);
        }

        $like = '%'.$q.'%';
        $items = Pasien::where('norm', 'like', $like)
            ->orWhere('nama', 'like', $like)
            ->orWhere('nik', 'like', $like)
            ->limit(10)
            ->get(['id', 'norm', 'nama', 'nik']);

        return response()->json(['items' => $items]);
    }

    public function cariIcd10(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['items' => []]);
        }

        try {
            $vclaim = new VclaimController;
            $res = $vclaim->ref_diagnosa(new Request(['diagnosa' => $q]))->getData(true);
            $items = [];
            if (($res['metadata']['code'] ?? 0) == 200) {
                foreach (($res['response']['diagnosa'] ?? []) as $row) {
                    $items[] = [
                        'kode' => $row['kode'] ?? '',
                        'nama' => $row['nama'] ?? '',
                    ];
                }
            }

            return response()->json(['items' => array_slice($items, 0, 15)]);
        } catch (\Throwable) {
            return response()->json(['items' => []]);
        }
    }

    public function cariObat(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $query = Obat::where('status', 1);
        if ($q !== '') {
            $query->where('nama', 'like', '%'.$q.'%');
        }

        $items = $query->orderBy('nama')
            ->limit(25)
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'jenisobat', 'harga_jual']);

        return response()->json(['items' => $items]);
    }

    private function saveRecord(Request $request, ?int $id): RedirectResponse
    {
        $this->ensureAuthorized('menyimpan resep kemoterapi');

        $validated = $request->validate([
            'waktu' => ['required', 'date'],
            'norm' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'kunjungan_id' => ['nullable', 'integer'],
            'kodekunjungan' => ['nullable', 'string', 'max:100'],
            'diagnosa' => ['nullable', 'string', 'max:255'],
            'diagnosa_icd10' => ['nullable', 'string', 'max:255'],
            'regimen' => ['nullable', 'string', 'max:255'],
            'siklus_ke' => ['nullable', 'string', 'max:50'],
            'berat_badan' => ['nullable', 'string', 'max:50'],
            'tinggi_badan' => ['nullable', 'string', 'max:50'],
            'bsa' => ['nullable', 'string', 'max:50'],
            'premedikasi' => ['nullable', 'string'],
            'protokol_obat' => ['nullable', 'string'],
            'instruksi_pemberian' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'dpjp' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:1,2,3,99'],
            'jumlah_obat' => ['nullable', 'array'],
            'obat_items' => ['nullable', 'array'],
        ]);

        $payload = [
            'waktu' => $validated['waktu'],
            'norm' => trim((string) $validated['norm']),
            'nama' => trim((string) $validated['nama']),
            'kunjungan_id' => $validated['kunjungan_id'] ?? null,
            'kodekunjungan' => ($validated['kodekunjungan'] ?? '') !== '' ? $validated['kodekunjungan'] : null,
            'diagnosa' => $validated['diagnosa'] ?? null,
            'diagnosa_icd10' => $validated['diagnosa_icd10'] ?? null,
            'regimen' => $validated['regimen'] ?? null,
            'siklus_ke' => $validated['siklus_ke'] ?? null,
            'berat_badan' => $validated['berat_badan'] ?? null,
            'tinggi_badan' => $validated['tinggi_badan'] ?? null,
            'bsa' => ($validated['bsa'] ?? '') !== ''
                ? $validated['bsa']
                : ResepKemoterapi::hitungBsa($validated['berat_badan'] ?? null, $validated['tinggi_badan'] ?? null),
            'premedikasi' => $validated['premedikasi'] ?? null,
            'protokol_obat' => $validated['protokol_obat'] ?? null,
            'instruksi_pemberian' => $validated['instruksi_pemberian'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
            'dpjp' => $validated['dpjp'] ?? null,
            'status' => $validated['status'],
            'user' => (string) ($request->user()?->id ?? '1'),
            'pic' => $request->user()?->name,
        ];

        $jumlahObat = (array) ($validated['jumlah_obat'] ?? []);
        $obatItems = (array) ($validated['obat_items'] ?? []);

        $message = '';

        DB::transaction(function () use ($id, $payload, $jumlahObat, $obatItems, $request, &$message): void {
            if ($id) {
                $resep = ResepKemoterapi::findOrFail($id);
                $resep->update($payload);
                $message = 'Resep kemoterapi '.$resep->kode.' berhasil diperbarui.';
            } else {
                $payload['kode'] = ResepKemoterapi::generateKode();
                $resep = ResepKemoterapi::create($payload);
                $message = 'Resep kemoterapi '.$resep->kode.' berhasil dibuat.';
            }

            $kunjungan = $resep->kunjungan_id ? Kunjungan::find($resep->kunjungan_id) : null;
            $newItems = $this->buildSubmittedObatDetails($kunjungan, $jumlahObat, $obatItems);

            if (! $resep->stok_dipotong_at) {
                $resep->details()->delete();
                $this->createObatDetails($resep, $newItems);
            } else {
                $oldDetails = $resep->details()->with('obat')->get();
                if ($this->hasObatDetailsChanged($oldDetails, $newItems)) {
                    $this->restoreStokDanHapusBilling($resep, $oldDetails);
                    $resep->details()->delete();

                    if (count($newItems) > 0) {
                        $this->createObatDetails($resep, $newItems);
                        $resep->load('details.obat');
                        $this->potongStokDanBuatBilling($resep, $request->user());
                    } else {
                        $resep->update(['stok_dipotong_at' => null]);
                    }
                }
            }
        });

        return redirect()->back()->with('success', $message);
    }

    private function ensureAuthorized(string $actionLabel): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyPermission(['kemoterapi', 'farmasi', 'apotek'])) {
            abort(403, 'Anda tidak memiliki izin untuk '.$actionLabel.'.');
        }
    }

    /**
     * @param  array<int|string, mixed>  $jumlahObat
     * @param  array<int, array<string, mixed>>  $obatItems
     * @return array<int, array<string, mixed>>
     */
    private function buildSubmittedObatDetails(?Kunjungan $kunjungan, array $jumlahObat, array $obatItems): array
    {
        $isBpjs = $kunjungan && in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
        $items = [];
        $savedObatIds = [];

        foreach ($jumlahObat as $obatId => $qtyRaw) {
            $obatId = (int) $obatId;
            $qty = (int) $qtyRaw;
            if ($obatId <= 0 || $qty <= 0) {
                continue;
            }
            $obat = Obat::find($obatId);
            if (! $obat) {
                continue;
            }
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
            $items[] = [
                'obat_id' => $obat->id,
                'nama' => $obat->nama,
                'satuan' => $obat->satuan,
                'jumlah' => $qty,
                'harga' => $harga,
                'subtotal' => $harga * $qty,
                'depo' => 'FARMASI UTAMA',
                'keterangan' => $obat->jenisobat,
            ];
            $savedObatIds[$obat->id] = true;
        }

        foreach ($obatItems as $row) {
            $obatId = (int) ($row['obat_id'] ?? 0);
            $qty = (int) ($row['jumlah'] ?? 0);
            if ($obatId <= 0 || $qty <= 0 || isset($savedObatIds[$obatId])) {
                continue;
            }
            $obat = Obat::find($obatId);
            if (! $obat) {
                continue;
            }
            $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
            $items[] = [
                'obat_id' => $obat->id,
                'nama' => $obat->nama,
                'satuan' => $obat->satuan,
                'jumlah' => $qty,
                'harga' => $harga,
                'subtotal' => $harga * $qty,
                'depo' => ($row['depo'] ?? '') ?: 'FARMASI UTAMA',
                'keterangan' => ($row['keterangan'] ?? '') ?: null,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function createObatDetails(ResepKemoterapi $resep, array $items): void
    {
        foreach ($items as $item) {
            ResepKemoterapiDetail::create([
                'resep_kemoterapi_id' => $resep->id,
                'obat_id' => $item['obat_id'],
                'nama' => $item['nama'],
                'satuan' => $item['satuan'],
                'jumlah' => $item['jumlah'],
                'harga' => $item['harga'],
                'subtotal' => $item['subtotal'],
                'depo' => $item['depo'],
                'keterangan' => $item['keterangan'],
            ]);
        }
    }

    /**
     * @param  Collection<int, ResepKemoterapiDetail>  $oldDetails
     * @param  array<int, array<string, mixed>>  $newItems
     */
    private function hasObatDetailsChanged($oldDetails, array $newItems): bool
    {
        $normalize = static function (array $rows): array {
            usort(
                $rows,
                static fn (array $a, array $b): int => [$a['obat_id'], $a['depo'], $a['jumlah']] <=> [$b['obat_id'], $b['depo'], $b['jumlah']]
            );

            return $rows;
        };

        $oldNormalized = $normalize($oldDetails->map(static fn (ResepKemoterapiDetail $d): array => [
            'obat_id' => (int) $d->obat_id,
            'jumlah' => (int) $d->jumlah,
            'depo' => (string) ($d->depo ?: 'FARMASI UTAMA'),
            'keterangan' => (string) ($d->keterangan ?? ''),
        ])->all());

        $newNormalized = $normalize(array_map(static fn (array $item): array => [
            'obat_id' => (int) $item['obat_id'],
            'jumlah' => (int) $item['jumlah'],
            'depo' => (string) ($item['depo'] ?: 'FARMASI UTAMA'),
            'keterangan' => (string) ($item['keterangan'] ?? ''),
        ], $newItems));

        return $oldNormalized !== $newNormalized;
    }

    /**
     * @param  Collection<int, ResepKemoterapiDetail>  $details
     */
    private function restoreStokDanHapusBilling(ResepKemoterapi $resep, $details, ?string $keteranganMutasi = null): void
    {
        $kartuStok = app(KartuStokService::class);
        foreach ($details as $detail) {
            $kartuStok->catatMutasi(
                obatId: (int) $detail->obat_id,
                jenisMutasi: 'KOREKSI',
                masuk: (int) $detail->jumlah,
                stokObatId: $detail->stok_obat_id,
                referensiTipe: 'ResepKemoterapi',
                referensiId: $resep->id,
                referensiKode: $resep->kode,
                noBatch: $detail->no_batch,
                tglExpire: $detail->tgl_expire ? $detail->tgl_expire->format('Y-m-d') : null,
                depo: $detail->depo ?: 'FARMASI UTAMA',
                keterangan: $keteranganMutasi ?: ('Koreksi Edit Obat Kemoterapi '.$resep->kode),
                enforceNonNegative: false,
                adjustBatchSisa: true
            );
        }

        Layanan::whereIn('klasifikasi', ['Obat Kemoterapi', 'BMHP'])
            ->where('keterangan', 'Resep Kemoterapi '.$resep->kode)
            ->delete();
    }

    private function potongStokDanBuatBilling(ResepKemoterapi $resep, $user): void
    {
        $kartuStok = app(KartuStokService::class);
        $kunjungan = $resep->kunjungan_id ? Kunjungan::find($resep->kunjungan_id) : null;

        foreach ($resep->details as $detail) {
            $ks = $kartuStok->catatMutasi(
                obatId: (int) $detail->obat_id,
                jenisMutasi: 'KELUAR',
                keluar: (int) $detail->jumlah,
                referensiTipe: 'ResepKemoterapi',
                referensiId: $resep->id,
                referensiKode: $resep->kode,
                depo: $detail->depo ?: 'FARMASI UTAMA',
                keterangan: 'Penyerahan Obat Kemoterapi '.$resep->kode.' ('.($resep->regimen ?: '-').')',
                enforceNonNegative: true,
                adjustBatchSisa: true
            );

            $detail->update([
                'stok_obat_id' => $ks->stok_obat_id,
                'no_batch' => $ks->no_batch,
                'tgl_expire' => $ks->tgl_expire,
            ]);

            if ($kunjungan) {
                $isBmhp = in_array($detail->obat?->jenisobat, ['BMHP', 'Alkes', 'BHP', 'BMHP Kemoterapi'], true)
                    || stripos((string) $detail->keterangan, 'BMHP') !== false
                    || stripos((string) $detail->keterangan, 'BHP') !== false;

                Layanan::create([
                    'kodekunjungan' => $kunjungan->kode,
                    'kunjungan_id' => $kunjungan->id,
                    'kodebooking' => $kunjungan->kode,
                    'antrian_id' => $kunjungan->id,
                    'tarif_id' => null,
                    'obat_id' => $detail->obat_id,
                    'stok_obat_id' => $ks->stok_obat_id,
                    'depo' => $detail->depo ?: 'FARMASI UTAMA',
                    'nama' => $detail->nama.' (Kemoterapi '.$resep->kode.')',
                    'harga' => (float) $detail->harga,
                    'jumlah' => (int) $detail->jumlah,
                    'diskon' => 0,
                    'subtotal' => (float) $detail->subtotal,
                    'klasifikasi' => $isBmhp ? 'BMHP' : 'Obat Kemoterapi',
                    'jaminan' => $kunjungan->jaminan ?? '00001',
                    'status' => '1',
                    'pelaksana' => $user?->name,
                    'pic' => $user?->name,
                    'user' => (string) ($user?->id ?? '0'),
                    'keterangan' => 'Resep Kemoterapi '.$resep->kode,
                    'tgl_input' => now(),
                    'waktu_mulai' => now(),
                    'waktu_selesai' => now(),
                ]);
            }
        }
    }
}
