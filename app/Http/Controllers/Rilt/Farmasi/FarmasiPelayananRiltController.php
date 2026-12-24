<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Farmasi;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Apoteker;
use App\Models\FrekuensiObat;
use App\Models\Layanan;
use App\Models\MesoReport;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepKemoterapi;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\TelaahResep;
use App\Models\WaktuObat;
use App\Services\KartuStokService;
use App\Services\SatusehatFarmasiService;
use App\Services\TerminologiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class FarmasiPelayananRiltController extends Controller
{
    /**
     * Halaman Penjualan Obat (OTC / Resep Luar) — Setara Livewire PenjualanObat.
     */
    public function penjualanObat(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $baseQuery = ResepFarmasi::query()
            ->whereNull('kunjungan_id')
            ->when($tanggal !== '' && $search === '', fn ($q) => $q->whereDate('waktu', $tanggal));

        $summaryStats = (clone $baseQuery)
            ->selectRaw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS order_count')
            ->selectRaw('SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS racik_count')
            ->selectRaw('SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS selesai_count')
            ->first();

        $omzet = (float) DB::table('resep_farmasi_details')
            ->join('resep_farmasis', 'resep_farmasis.id', '=', 'resep_farmasi_details.resep_farmasi_id')
            ->whereNull('resep_farmasis.kunjungan_id')
            ->whereNull('resep_farmasis.deleted_at')
            ->whereNull('resep_farmasi_details.deleted_at')
            ->when($tanggal !== '', fn ($q) => $q->whereDate('resep_farmasis.waktu', $tanggal))
            ->sum('resep_farmasi_details.subtotal');

        $rows = (clone $baseQuery)
            ->with(['resepfarmasidetails'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('kode', 'like', "%{$search}%")
                ->orWhere('norm', 'like', "%{$search}%")
                ->orWhere('namadokter', 'like', "%{$search}%")))
            ->orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (ResepFarmasi $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu?->format('Y-m-d H:i'),
                'tipe' => $r->namaunit ?: 'Pembelian Bebas (OTC)',
                'nama' => $r->nama,
                'norm' => $r->norm,
                'dokter_luar' => $r->namadokter,
                'status' => (string) $r->status,
                'total' => (float) $r->resepfarmasidetails->sum('subtotal'),
                'items_count' => $r->resepfarmasidetails->count(),
                'pic' => $r->nama_apoteker ?: $r->pic,
            ]);

        return Inertia::render('farmasi/PenjualanObatIndex', [
            'rows' => $rows,
            'summary' => [
                'order' => (int) ($summaryStats->order_count ?? 0),
                'racik' => (int) ($summaryStats->racik_count ?? 0),
                'selesai' => (int) ($summaryStats->selesai_count ?? 0),
                'omzet' => $omzet,
            ],
            'apotekers' => Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama']),
            'filters' => ['tanggal' => $tanggal, 'search' => $search, 'status' => $status],
        ]);
    }

    public function cariPasienOtc(Request $request): JsonResponse
    {
        $norm = trim((string) $request->query('norm', ''));
        $pasien = $norm !== '' ? Pasien::where('norm', $norm)->first(['norm', 'nama', 'nohp', 'gender', 'tgl_lahir']) : null;

        return response()->json($pasien);
    }

    public function detailPenjualanObat(ResepFarmasi $resep): JsonResponse
    {
        $resep->load('resepfarmasidetails');

        return response()->json([
            'id' => $resep->id,
            'kode' => $resep->kode,
            'tipe_penjualan' => $resep->namaunit ?: 'Resep Luar',
            'dokter_luar' => $resep->namadokter ?: '',
            'norm' => $resep->norm === '-' ? '' : $resep->norm,
            'nama' => $resep->nama,
            'nohp' => $resep->nohp ?? '',
            'apoteker_id' => $resep->apoteker_id ?? '',
            'penerima_obat' => $resep->penerima_obat ?? '',
            'catatan_pio' => $resep->catatan_pio ?? '',
            'pengkajian' => $resep->pengkajian_resep ?? null,
            'items' => $resep->resepfarmasidetails->map(fn (ResepFarmasiDetail $d) => [
                'obat_id' => $d->obat_id,
                'nama' => $d->nama,
                'jumlah' => (int) $d->jumlah,
                'harga' => (float) $d->harga,
                'diskon' => (float) ($d->diskon ?? 0),
                'frekuensi' => $d->frekuensi ?? '',
                'waktu' => $d->waktu ?? '',
                'keterangan' => $d->keterangan ?? '',
            ])->values(),
        ]);
    }

    /**
     * Simpan transaksi Penjualan Obat (OTC / Resep Luar) — Create / Edit.
     */
    public function simpanPenjualanObat(Request $request, KartuStokService $kartuStok): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:resep_farmasis,id'],
            'tipe_penjualan' => ['nullable', 'in:Resep Luar,Pembelian Bebas (OTC)'],
            'nama' => ['required', 'string', 'max:255'],
            'norm' => ['nullable', 'string', 'max:50'],
            'nohp' => ['nullable', 'string', 'max:30'],
            'dokter_luar' => ['nullable', 'string', 'max:150'],
            'apoteker_id' => ['nullable', 'integer', 'exists:apotekers,id'],
            'penerima_obat' => ['nullable', 'string', 'max:150'],
            'catatan_pio' => ['nullable', 'string', 'max:500'],
            'langsung_selesai' => ['boolean'],
            'pengkajian' => ['nullable', 'array'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
            'items.*.diskon' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.frekuensi' => ['nullable', 'string', 'max:100'],
            'items.*.waktu' => ['nullable', 'string', 'max:100'],
            'items.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $actor = $request->user();
        $apoteker = ! empty($data['apoteker_id']) ? Apoteker::find($data['apoteker_id']) : null;
        $tipe = $data['tipe_penjualan'] ?? 'Pembelian Bebas (OTC)';
        $targetStatus = ! empty($data['langsung_selesai']) ? '3' : '1';

        DB::transaction(function () use ($data, $actor, $apoteker, $kartuStok, $tipe, $targetStatus): void {
            if (! empty($data['id'])) {
                $resep = ResepFarmasi::with('resepfarmasidetails')->findOrFail($data['id']);
                // Kembalikan stok lama sebelum menyimpan ulang item baru
                foreach ($resep->resepfarmasidetails as $old) {
                    if ($old->obat_id && (int) $old->jumlah > 0) {
                        $kartuStok->catatMutasi(
                            obatId: (int) $old->obat_id,
                            jenisMutasi: 'MASUK',
                            masuk: (int) $old->jumlah,
                            keluar: 0,
                            referensiTipe: 'ResepFarmasi',
                            referensiId: $resep->id,
                            referensiKode: $resep->kode,
                            depo: 'FARMASI UTAMA',
                            keterangan: 'Revisi Penjualan OTC '.$resep->kode,
                            enforceNonNegative: false,
                            adjustBatchSisa: true
                        );
                    }
                }
                $resep->resepfarmasidetails()->delete();
                $resep->update([
                    'norm' => $data['norm'] ?: '-',
                    'nama' => $data['nama'],
                    'namaunit' => $tipe,
                    'namadokter' => $tipe === 'Resep Luar' ? ($data['dokter_luar'] ?: 'Dokter Luar') : 'Pembelian Bebas (OTC)',
                    'apoteker_id' => $apoteker?->id,
                    'nama_apoteker' => $apoteker?->nama ?? $actor->name,
                    'penerima_obat' => $data['penerima_obat'] ?: $data['nama'],
                    'catatan_pio' => $data['catatan_pio'] ?: null,
                    'pengkajian_resep' => $data['pengkajian'] ?? null,
                    'status' => $targetStatus,
                    'pic' => $actor->name,
                ]);
            } else {
                $kode = ($tipe === 'Resep Luar' ? 'RLR' : 'OTC').now()->format('YmdHis').rand(10, 99);
                $resep = ResepFarmasi::create([
                    'kode' => $kode,
                    'waktu' => now(),
                    'norm' => $data['norm'] ?: '-',
                    'nama' => $data['nama'],
                    'namaunit' => $tipe,
                    'namadokter' => $tipe === 'Resep Luar' ? ($data['dokter_luar'] ?: 'Dokter Luar') : 'Pembelian Bebas (OTC)',
                    'apoteker_id' => $apoteker?->id,
                    'nama_apoteker' => $apoteker?->nama ?? $actor->name,
                    'penerima_obat' => $data['penerima_obat'] ?: $data['nama'],
                    'catatan_pio' => $data['catatan_pio'] ?: null,
                    'pengkajian_resep' => $data['pengkajian'] ?? null,
                    'status' => $targetStatus,
                    'user' => (string) $actor->id,
                    'pic' => $actor->name,
                ]);
            }

            foreach ($data['items'] as $item) {
                $obat = Obat::findOrFail($item['obat_id']);
                $qty = (int) $item['jumlah'];
                $harga = (float) $item['harga'];
                $disc = (float) ($item['diskon'] ?? 0);
                $gross = $harga * $qty;
                $subtotal = $gross - ($gross * $disc / 100);

                ResepFarmasiDetail::create([
                    'resep_farmasi_id' => $resep->id,
                    'koderesep' => $resep->kode,
                    'obat_id' => $obat->id,
                    'nama' => $obat->nama,
                    'harga' => $harga,
                    'diskon' => $disc,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                    'frekuensi' => $item['frekuensi'] ?? null,
                    'waktu' => $item['waktu'] ?? null,
                    'keterangan' => $item['keterangan'] ?? null,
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
                    keterangan: "Penjualan {$tipe} {$resep->kode}",
                    enforceNonNegative: false,
                    adjustBatchSisa: true
                );
            }
        });

        return back()->with('success', 'Transaksi penjualan obat berhasil disimpan.');
    }

    /**
     * Batalkan transaksi penjualan OTC & kembalikan stok obat.
     */
    public function hapusPenjualanObat(ResepFarmasi $resep, KartuStokService $kartuStok): RedirectResponse
    {
        $resep->load('resepfarmasidetails');
        DB::transaction(function () use ($resep, $kartuStok): void {
            foreach ($resep->resepfarmasidetails as $d) {
                if ($d->obat_id && (int) $d->jumlah > 0) {
                    $kartuStok->catatMutasi(
                        obatId: (int) $d->obat_id,
                        jenisMutasi: 'MASUK',
                        masuk: (int) $d->jumlah,
                        keluar: 0,
                        referensiTipe: 'ResepFarmasi',
                        referensiId: $resep->id,
                        referensiKode: $resep->kode,
                        depo: 'FARMASI UTAMA',
                        keterangan: 'Batal Penjualan OTC '.$resep->kode,
                        enforceNonNegative: false,
                        adjustBatchSisa: true
                    );
                }
            }
            $resep->resepfarmasidetails()->delete();
            $resep->delete();
        });

        return back()->with('success', "Transaksi {$resep->kode} dibatalkan & stok obat dikembalikan.");
    }

    /**
     * Ubah status transaksi penjualan OTC (racik / serahkan / batalkan).
     */
    public function updateStatusPenjualan(Request $request, ResepFarmasi $resep): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:1,2,3']]);
        $resep->update(['status' => $data['status']]);

        return back()->with('success', "Status transaksi {$resep->kode} diperbarui.");
    }

    /**
     * Halaman Penerimaan Resep Obat (Setara Livewire FarmasiRajal).
     */
    public function penerimaanResep(Request $request): Response
    {
        $allTime = $request->boolean('all_time', false);
        $tanggal = $allTime ? '' : (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $unitType = (string) $request->query('unitType', 'all');
        $search = trim((string) $request->query('search', ''));
        $filterStatus = (string) $request->query('status', '');
        $filterJenisResep = (string) $request->query('jenis_resep', '');
        $filterSatuSehat = (string) $request->query('satusehat', '');
        $activeTab = in_array((string) $request->query('tab', 'resep'), ['resep', 'kemoterapi', 'bmhp'], true)
            ? (string) $request->query('tab', 'resep')
            : 'resep';
        $perPage = in_array((int) $request->query('per_page', 15), [10, 15, 25, 50], true)
            ? (int) $request->query('per_page', 15)
            : 15;

        $hasTanggal = $tanggal !== '';
        $start = $hasTanggal ? Carbon::parse($tanggal)->startOfDay() : null;
        $end = $hasTanggal ? Carbon::parse($tanggal)->endOfDay() : null;

        $unitScope = function ($query) use ($unitType): void {
            if ($unitType === 'igd') {
                $query->whereHas('kunjungan', fn ($k) => $k->where('jeniskunjungan', '5'));
            } elseif ($unitType === 'ranap') {
                $query->whereHas('kunjungan', fn ($k) => $k->where('jeniskunjungan', '6'));
            } elseif ($unitType === 'rajal') {
                $query->where(fn ($w) => $w
                    ->whereDoesntHave('kunjungan')
                    ->orWhereHas('kunjungan', fn ($k) => $k->whereNotIn('jeniskunjungan', ['5', '6'])));
            }
        };

        $dateScope = function ($query) use ($start, $end): void {
            if ($start && $end) {
                $query->where(fn ($q) => $q
                    ->whereBetween('resep_obats.waktu', [$start, $end])
                    ->orWhereHas('kunjungan', fn ($k) => $k->whereBetween('tgl_masuk', [$start, $end])));
            }
        };

        $statRow = ResepObat::query()
            ->tap($unitScope)
            ->tap($dateScope)
            ->leftJoin('resep_farmasis', function ($join): void {
                $join->on('resep_obats.kode', '=', 'resep_farmasis.kode')
                    ->whereNull('resep_farmasis.deleted_at');
            })
            ->selectRaw('SUM(CASE WHEN resep_obats.status = 1 THEN 1 ELSE 0 END) AS belum')
            ->selectRaw('SUM(CASE WHEN resep_obats.status = 2 THEN 1 ELSE 0 END) AS proses')
            ->selectRaw('SUM(CASE WHEN resep_obats.status = 3 THEN 1 ELSE 0 END) AS sudah')
            ->selectRaw("SUM(CASE WHEN resep_farmasis.id_questionnaire_response IS NOT NULL AND resep_farmasis.id_questionnaire_response != '' THEN 1 ELSE 0 END) AS synced")
            ->first();

        $summary = [
            'belum' => (int) ($statRow->belum ?? 0),
            'proses' => (int) ($statRow->proses ?? 0),
            'sudah' => (int) ($statRow->sudah ?? 0),
            'synced' => (int) ($statRow->synced ?? 0),
        ];

        $query = ResepObat::query()
            ->select('resep_obats.*')
            ->with([
                'kunjungan:id,kode,tgl_masuk,unit,jaminan,sep,jeniskunjungan',
                'kunjungan.units:kode,nama',
                'kunjungan.jaminans:kode,nama',
                'antrian:id,kodebooking,taskid,taskid6,taskid7',
                'resepfarmasi:id,kode,id_questionnaire_response,nama_apoteker,waktu_serah,pengkajian_resep',
                'telaahResep:id,resep_obat_id,status_telaah,pio_diberikan,apoteker',
            ])
            ->tap($unitScope)
            ->tap($dateScope)
            ->when($filterStatus !== '', fn ($q) => $q->where('resep_obats.status', $filterStatus))
            ->when($filterJenisResep !== '', fn ($q) => $q->where('resep_obats.jenis_resep', $filterJenisResep))
            ->when($filterSatuSehat === 'synced', fn ($q) => $q->whereHas('resepfarmasi', fn ($rf) => $rf->whereNotNull('id_questionnaire_response')->where('id_questionnaire_response', '!=', '')))
            ->when($filterSatuSehat === 'unsynced', fn ($q) => $q->whereDoesntHave('resepfarmasi', fn ($rf) => $rf->whereNotNull('id_questionnaire_response')->where('id_questionnaire_response', '!=', '')))
            ->when($search !== '', function ($q) use ($search): void {
                $like = "%{$search}%";
                $q->where(fn ($sub) => $sub
                    ->where('resep_obats.nama', 'like', $like)
                    ->orWhere('resep_obats.norm', 'like', $like)
                    ->orWhere('resep_obats.kode', 'like', $like)
                    ->orWhere('resep_obats.kodebooking', 'like', $like)
                    ->orWhereHas('antrian', fn ($a) => $a->filterSearchKeyword($search))
                    ->orWhereHas('kunjungan', fn ($k) => $k
                        ->where('kode', 'like', $like)
                        ->orWhere('nomorkartu', 'like', $like)
                        ->orWhere('sep', 'like', $like)));
            })
            ->when($hasTanggal, fn ($q) => $q->orderBy('resep_obats.status')->orderByDesc('resep_obats.waktu'))
            ->when(! $hasTanggal, fn ($q) => $q->orderByDesc('resep_obats.waktu')->orderByDesc('resep_obats.id'));

        $paginator = $query->paginate($perPage)->withQueryString();
        $pageKodes = $paginator->getCollection()->pluck('kode')->filter()->unique()->values()->all();
        $pageIdsStr = $paginator->getCollection()->pluck('id')->map(fn ($id) => (string) $id)->all();

        $totalByKode = $pageKodes !== []
            ? DB::table('resep_farmasi_details')
                ->whereNull('deleted_at')
                ->whereIn('koderesep', $pageKodes)
                ->selectRaw('koderesep, COALESCE(SUM(subtotal), 0) AS total_obat')
                ->selectRaw("SUM(CASE WHEN status_serah = 'tebus_luar' OR jumlah <= 0 THEN 1 ELSE 0 END) AS tebus_luar_count")
                ->selectRaw("SUM(CASE WHEN status_serah = 'sebagian' THEN 1 ELSE 0 END) AS sebagian_count")
                ->groupBy('koderesep')
                ->get()
                ->keyBy('koderesep')
            : collect();

        $itemCountByResepId = $pageIdsStr !== []
            ? DB::table('resep_obat_details')
                ->whereNull('deleted_at')
                ->whereIn('resep_id', $pageIdsStr)
                ->selectRaw('resep_id, COUNT(*) AS jml')
                ->groupBy('resep_id')
                ->pluck('jml', 'resep_id')
            : collect();

        $rows = $paginator->through(function (ResepObat $r) use ($totalByKode, $itemCountByResepId): array {
            $agg = $totalByKode->get($r->kode);
            $rf = $r->resepfarmasi;
            $jk = (int) ($r->kunjungan?->jeniskunjungan ?? 0);
            $unitJenis = match (true) {
                $jk === 5 => 'IGD',
                $jk === 6 => 'Ranap',
                default => 'Rajal',
            };

            return [
                'id' => $r->id,
                'kode' => $r->kode,
                'kodebooking' => $r->kodebooking,
                'waktu' => $r->waktu ? Carbon::parse($r->waktu)->format('Y-m-d H:i') : null,
                'tgl_masuk' => $r->kunjungan?->tgl_masuk ? Carbon::parse($r->kunjungan->tgl_masuk)->format('Y-m-d H:i') : null,
                'norm' => $r->norm,
                'nama' => $r->nama,
                'unit' => $r->kunjungan?->units?->nama ?? $r->namaunit ?? '-',
                'unit_jenis' => $unitJenis,
                'jaminan' => $r->kunjungan?->jaminans?->nama ?? '-',
                'sep' => $r->kunjungan?->sep ?? '-',
                'dokter' => $r->namadokter ?? '-',
                'status' => (string) $r->status,
                'jenis_resep' => $r->jenis_resep ?: 'Non Racikan',
                'iterasi' => (int) ($r->iterasi ?? 0),
                'iterasi_ke' => (int) ($r->iterasi_ke ?? 0),
                'iterasi_terpakai' => (int) ($r->iterasi_terpakai ?? 0),
                'taskid' => $r->antrian?->taskid !== null ? (int) $r->antrian->taskid : null,
                'items_count' => (int) ($itemCountByResepId[(string) $r->id] ?? 0),
                'tebus_luar_count' => (int) ($agg->tebus_luar_count ?? 0),
                'sebagian_count' => (int) ($agg->sebagian_count ?? 0),
                'total_biaya_obat' => (float) ($agg->total_obat ?? 0),
                'is_verified' => $rf !== null,
                'is_tertelaah' => ($rf !== null && is_array($rf->pengkajian_resep) && ! empty($rf->pengkajian_resep)) || $r->telaahResep !== null,
                'satusehat_synced' => ! empty($rf?->id_questionnaire_response),
                'status_telaah' => $r->telaahResep?->status_telaah,
                'pio_diberikan' => (bool) ($r->telaahResep?->pio_diberikan ?? false),
                'pic' => $rf?->nama_apoteker ?? $r->telaahResep?->apoteker ?? $r->pic ?? '-',
            ];
        });

        // Tab Kemoterapi
        $kemoterapis = ResepKemoterapi::with('details')
            ->when($hasTanggal, fn ($q) => $q->whereDate('waktu', $tanggal))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('norm', 'like', "%{$search}%")
                ->orWhere('kode', 'like', "%{$search}%")))
            ->orderByDesc('waktu')
            ->limit(100)
            ->get()
            ->map(fn (ResepKemoterapi $k) => [
                'id' => $k->id,
                'kode' => $k->kode,
                'waktu' => $k->waktu?->format('Y-m-d H:i'),
                'norm' => $k->norm,
                'nama' => $k->nama,
                'regimen' => $k->regimen,
                'siklus_ke' => $k->siklus_ke,
                'status' => (string) $k->status,
                'status_label' => $k->statusLabel(),
                'stok_dipotong' => $k->stok_dipotong_at !== null,
                'satusehat_synced' => $k->satusehat_synced_at !== null,
                'items' => $k->details->map(fn ($d) => "{$d->nama} ({$d->jumlah} {$d->satuan})")->values(),
            ]);

        // Tab BMHP Perawat
        $bmhps = Layanan::with(['kunjungan:id,norm,nama,unit', 'kunjungan.units:kode,nama'])
            ->where(fn ($q) => $q->whereNotNull('obat_id')->orWhere('klasifikasi', 'BMHP'))
            ->when($hasTanggal, fn ($q) => $q->whereDate('tgl_input', $tanggal))
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(fn (Layanan $l) => [
                'id' => $l->id,
                'waktu' => $l->tgl_input
                    ? Carbon::parse($l->tgl_input)->format('Y-m-d H:i')
                    : ($l->created_at ? Carbon::parse($l->created_at)->format('Y-m-d H:i') : null),
                'norm' => $l->kunjungan?->norm ?? '-',
                'nama_pasien' => $l->kunjungan?->nama ?? '-',
                'unit' => $l->kunjungan?->units?->nama ?? '-',
                'depo' => $l->depo ?: 'FARMASI UTAMA',
                'nama' => $l->nama,
                'jumlah' => (int) $l->jumlah,
                'subtotal' => (float) $l->subtotal,
                'obat_id' => $l->obat_id,
                'ditelaah' => $l->bmhp_ditelaah_at !== null,
                'ditelaah_oleh' => $l->bmhp_ditelaah_oleh,
                'pelaksana' => $l->pelaksana ?: $l->pic,
            ]);

        // Pantau Antrian Rawat Jalan (TaskID 0-7) read-only
        $antrianRajals = collect();
        if (in_array($unitType, ['rajal', 'all'], true) && $hasTanggal) {
            $antrianRajals = Antrian::with(['kunjungan:id,kode,unit', 'kunjungan.units:kode,nama', 'resepobat:id,kode,kodebooking'])
                ->whereDate('tanggalperiksa', $tanggal)
                ->orderBy('taskid')
                ->orderBy('angkaantrean')
                ->limit(150)
                ->get()
                ->map(fn (Antrian $a) => [
                    'id' => $a->id,
                    'nomorantrean' => $a->nomorantrean ?: (string) $a->angkaantrean,
                    'kodebooking' => $a->kodebooking,
                    'norm' => $a->norm ?: '-',
                    'nama' => $a->nama,
                    'taskid' => (int) ($a->taskid ?? 0),
                    'poli' => $a->kunjungan?->units?->nama ?? $a->namapoli ?? '-',
                    'dokter' => $a->namadokter ?: '-',
                    'jenispasien' => $a->jenispasien ?: '-',
                    'has_kunjungan' => $a->kunjungan_id !== null && $a->kunjungan !== null,
                    'resep_kode' => $a->resepobat?->kode,
                ]);
        }

        $alertResepBaru = ResepObat::where('status', '1')
            ->when($hasTanggal, fn ($q) => $q->whereDate('waktu', $tanggal))
            ->orderByDesc('id')
            ->first(['id', 'kode', 'nama', 'namadokter', 'pic', 'waktu']);

        return Inertia::render('farmasi/PenerimaanResepIndex', [
            'rows' => $rows,
            'summary' => $summary,
            'kemoterapis' => $kemoterapis,
            'bmhps' => $bmhps,
            'antrianRajals' => $antrianRajals,
            'alertResepBaru' => $alertResepBaru ? [
                'id' => $alertResepBaru->id,
                'kode' => $alertResepBaru->kode,
                'nama' => $alertResepBaru->nama,
                'dokter' => $alertResepBaru->namadokter ?: $alertResepBaru->pic,
                'waktu' => $alertResepBaru->waktu ? Carbon::parse($alertResepBaru->waktu)->format('Y-m-d H:i') : null,
            ] : null,
            'apotekers' => Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama', 'idpractitioner']),
            'frekuensiOptions' => FrekuensiObat::orderBy('nama')->limit(100)->pluck('nama'),
            'waktuOptions' => WaktuObat::orderBy('nama')->limit(100)->pluck('nama'),
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'unitType' => $unitType,
                'status' => $filterStatus,
                'jenis_resep' => $filterJenisResep,
                'satusehat' => $filterSatuSehat,
                'search' => $search,
                'per_page' => $perPage,
                'tab' => $activeTab,
                'all_time' => $allTime,
            ],
        ]);
    }

    public function pollResepBaru(Request $request): JsonResponse
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $pending = ResepObat::where('status', '1')->whereDate('waktu', $tanggal)->orderByDesc('id');
        $count = (clone $pending)->count();
        $latest = $pending->first(['id', 'kode', 'nama', 'namadokter', 'pic', 'waktu']);

        return response()->json([
            'count' => $count,
            'latest' => $latest ? [
                'id' => $latest->id,
                'kode' => $latest->kode,
                'nama' => $latest->nama,
                'dokter' => $latest->namadokter ?: $latest->pic,
                'waktu' => $latest->waktu ? Carbon::parse($latest->waktu)->format('Y-m-d H:i') : null,
            ] : null,
        ]);
    }

    public function terimaResep(ResepObat $resep): RedirectResponse
    {
        $resep->update(['status' => '2']);
        if ($resep->kodebooking) {
            $antrian = Antrian::where('kodebooking', $resep->kodebooking)->first();
            if ($antrian && (int) ($antrian->taskid ?? 0) < 6) {
                $antrian->update([
                    'taskid' => 6,
                    'taskid6' => $antrian->taskid6 ?: now(),
                    'user4' => auth()->id(),
                ]);
            }
        }

        return back()->with('success', "Resep {$resep->kode} diterima (Tahap 2: Telaah & Peracikan).");
    }

    public function serahkanResep(ResepObat $resep): RedirectResponse
    {
        $resep->update(['status' => '3']);
        if ($resep->kodebooking) {
            $antrian = Antrian::where('kodebooking', $resep->kodebooking)->first();
            if ($antrian) {
                $antrian->update([
                    'taskid' => 7,
                    'taskid7' => $antrian->taskid7 ?: now(),
                    'panggil' => 0,
                    'user4' => auth()->id(),
                ]);
            }
        }

        return back()->with('success', "Resep {$resep->kode} diserahkan & panggilan dikirim ke display.");
    }

    public function panggilResep(ResepObat $resep): RedirectResponse
    {
        if ($resep->kodebooking) {
            $antrian = Antrian::where('kodebooking', $resep->kodebooking)->first();
            if ($antrian) {
                $antrian->update(['taskid' => 7, 'panggil' => 0]);

                return back()->with('success', "Panggilan ulang untuk {$resep->nama} dikirim ke display.");
            }
        }

        return back()->with('success', "Panggilan penyerahan untuk {$resep->nama} diproses.");
    }

    public function detailResep(ResepObat $resep): JsonResponse
    {
        $resep->load([
            'kunjungan.units',
            'kunjungan.dokters',
            'kunjungan.pasien',
            'kunjungan.asesmenrajal',
            'resepobatdetails',
            'resepfarmasi.resepfarmasidetails',
            'telaahResep',
        ]);

        $kunj = $resep->kunjungan;
        $asesmen = $kunj?->asesmenrajal;
        $tglLahir = $resep->tgl_lahir ?: ($kunj?->tgl_lahir ?: $kunj?->pasien?->tgl_lahir);
        $alergi = trim((string) ($asesmen?->riwayat_alergi ?? ($asesmen?->alergi ?? '')));
        $rf = $resep->resepfarmasi;
        $dokterItems = $resep->resepobatdetails->map(fn (ResepObatDetail $d) => [
            'id' => $d->obat_id,
            'nama' => $d->nama,
            'frekuensi' => $d->frekuensi ?? '',
            'waktu' => $d->waktu ?? '',
            'jumlah' => (int) ($d->jumlah ?? 1),
            'harga' => (float) ($d->harga ?? 0),
            'keterangan' => $d->keterangan ?? '',
            'is_racikan' => (bool) $d->is_racikan,
            'kelompok_racikan' => $d->kelompok_racikan ?? '',
            'nama_racikan' => $d->nama_racikan ?? '',
            'bentuk_racikan' => $d->bentuk_racikan ?? 'Puyer',
            'jumlah_racikan' => $d->jumlah_racikan ?? '',
        ])->values();

        $dispenseItems = ($rf && $rf->resepfarmasidetails->isNotEmpty())
            ? $rf->resepfarmasidetails->map(fn (ResepFarmasiDetail $d) => [
                'id' => $d->obat_id,
                'nama' => $d->nama,
                'frekuensi' => $d->frekuensi ?? '',
                'waktu' => $d->waktu ?? '',
                'harga' => (float) ($d->harga ?? 0),
                'jumlah' => (int) ($d->jumlah ?? 0),
                'jumlah_diminta' => (int) ($d->jumlah_diminta ?: $d->jumlah ?: 1),
                'status_serah' => $d->status_serah ?: ResepFarmasiDetail::STATUS_DIBERIKAN,
                'keterangan' => $d->keterangan ?? '',
                'alasan_tidak_diberikan' => $d->alasan_tidak_diberikan ?? '',
                'is_racikan' => (bool) $d->is_racikan,
                'kelompok_racikan' => $d->kelompok_racikan ?? '',
                'nama_racikan' => $d->nama_racikan ?? '',
                'bentuk_racikan' => $d->bentuk_racikan ?? 'Puyer',
                'jumlah_racikan' => $d->jumlah_racikan ?? '',
            ])->values()
            : $dokterItems->map(fn (array $d) => array_merge($d, [
                'jumlah_diminta' => $d['jumlah'],
                'status_serah' => ResepFarmasiDetail::STATUS_DIBERIKAN,
                'alasan_tidak_diberikan' => '',
            ]))->values();

        return response()->json([
            'header' => [
                'id' => $resep->id,
                'kode' => $resep->kode,
                'norm' => $resep->norm,
                'nama' => $resep->nama,
                'tgl_lahir' => $tglLahir ? Carbon::parse($tglLahir)->format('d/m/Y') : '-',
                'gender' => $resep->gender ?: $kunj?->gender ?: '-',
                'bb' => $resep->berat_badan ?: ($asesmen?->berat_badan ?? '-'),
                'tb' => $resep->tinggi_badan ?: ($asesmen?->tinggi_badan ?? '-'),
                'bsa' => $resep->bsa ?: '-',
                'dokter' => $resep->namadokter ?: ($kunj?->dokters?->nama ?? '-'),
                'unit' => $resep->namaunit ?: ($kunj?->units?->nama ?? '-'),
                'waktu' => $resep->waktu ? Carbon::parse($resep->waktu)->format('d/m/Y H:i') : '-',
                'jenis_resep' => $resep->jenis_resep ?: 'Non Racikan',
                'iterasi' => (int) ($resep->iterasi ?? 0),
                'alergi' => $alergi !== '' && ! in_array(strtolower($alergi), ['-', 'tidak ada', 'tidak', 'none'], true) ? $alergi : null,
                'catatan_resep' => $resep->catatan_resep ?? '',
            ],
            'apoteker_id' => $rf?->apoteker_id ?? '',
            'penerima_obat' => $rf?->penerima_obat ?? $resep->telaahResep?->penerima_obat ?? $resep->nama,
            'catatan_pio' => $rf?->catatan_pio ?? $resep->telaahResep?->pio_catatan ?? '',
            'resepObatDokter' => $dokterItems,
            'resepObat' => $dispenseItems,
            'telaah' => $resep->telaahResep,
        ]);
    }

    public function simpanVerifikasi(Request $request, ResepObat $resep, KartuStokService $kartuStok): RedirectResponse
    {
        $data = $request->validate([
            'apoteker_id' => ['nullable', 'integer', 'exists:apotekers,id'],
            'penerima_obat' => ['nullable', 'string', 'max:150'],
            'catatan_pio' => ['nullable', 'string', 'max:1000'],
            'catatan_resep_dokter' => ['nullable', 'string', 'max:1000'],
            'skipPotongStok' => ['boolean'],
            'resepObatDokter' => ['array'],
            'resepObat' => ['required', 'array', 'min:1'],
            'telaah' => ['nullable', 'array'],
        ]);

        $actor = $request->user();
        $apoteker = ! empty($data['apoteker_id']) ? Apoteker::find($data['apoteker_id']) : null;

        DB::transaction(function () use ($data, $resep, $actor, $apoteker, $kartuStok): void {
            if (array_key_exists('catatan_resep_dokter', $data)) {
                $resep->catatan_resep = $data['catatan_resep_dokter'];
            }
            if ((string) $resep->status === '1') {
                $resep->status = '2';
            }
            $resep->save();

            // Simpan perubahan Resep Elektronik Dokter bila dikirim
            if (isset($data['resepObatDokter']) && is_array($data['resepObatDokter'])) {
                $resep->resepobatdetails()->delete();
                foreach ($data['resepObatDokter'] as $row) {
                    $nama = trim((string) ($row['nama'] ?? ''));
                    if ($nama === '') {
                        continue;
                    }
                    $qty = max(1, (int) ($row['jumlah'] ?? 1));
                    $harga = (float) ($row['harga'] ?? 0);
                    ResepObatDetail::create([
                        'kunjungan_id' => $resep->kunjungan_id,
                        'antrian_id' => $resep->antrian_id,
                        'resep_id' => $resep->id,
                        'koderesep' => $resep->kode,
                        'obat_id' => ! empty($row['id']) ? (int) $row['id'] : null,
                        'nama' => $nama,
                        'frekuensi' => $row['frekuensi'] ?? null,
                        'waktu' => $row['waktu'] ?? null,
                        'jumlah' => $qty,
                        'harga' => $harga,
                        'subtotal' => $harga * $qty,
                        'keterangan' => $row['keterangan'] ?? null,
                        'is_racikan' => (bool) ($row['is_racikan'] ?? false),
                        'kelompok_racikan' => $row['kelompok_racikan'] ?? null,
                        'nama_racikan' => $row['nama_racikan'] ?? null,
                        'bentuk_racikan' => $row['bentuk_racikan'] ?? null,
                        'jumlah_racikan' => $row['jumlah_racikan'] ?? null,
                        'pic' => $actor->name,
                        'user' => (string) $actor->id,
                    ]);
                }
            }

            // Simpan header & detail Dispensing Farmasi
            $rf = ResepFarmasi::updateOrCreate(
                ['kode' => $resep->kode],
                [
                    'kunjungan_id' => $resep->kunjungan_id,
                    'antrian_id' => $resep->antrian_id,
                    'kodebooking' => $resep->kodebooking,
                    'norm' => $resep->norm,
                    'nama' => $resep->nama,
                    'namadokter' => $resep->namadokter,
                    'waktu' => now(),
                    'apoteker_id' => $apoteker?->id,
                    'nama_apoteker' => $apoteker?->nama ?? $actor->name,
                    'penerima_obat' => $data['penerima_obat'] ?? $resep->nama,
                    'catatan_pio' => $data['catatan_pio'] ?? null,
                    'pengkajian_resep' => $data['telaah'] ?? null,
                    'status' => '2',
                    'user' => (string) $actor->id,
                    'pic' => $actor->name,
                ]
            );

            // Kembalikan stok lama sebelum menyimpan ulang detail baru (cegah double potong stok)
            if (empty($data['skipPotongStok'])) {
                $rf->loadMissing('resepfarmasidetails');
                foreach ($rf->resepfarmasidetails as $old) {
                    $oldStatus = (string) ($old->status_serah ?? ResepFarmasiDetail::STATUS_DIBERIKAN);
                    if ($oldStatus !== ResepFarmasiDetail::STATUS_TEBUS_LUAR && $old->obat_id && (int) $old->jumlah > 0) {
                        $kartuStok->catatMutasi(
                            obatId: (int) $old->obat_id,
                            jenisMutasi: 'MASUK',
                            masuk: (int) $old->jumlah,
                            keluar: 0,
                            referensiTipe: 'ResepFarmasi',
                            referensiId: $rf->id,
                            referensiKode: $rf->kode,
                            depo: 'FARMASI UTAMA',
                            keterangan: 'Revisi Dispensing Resep '.$rf->kode,
                            enforceNonNegative: false,
                            adjustBatchSisa: true
                        );
                    }
                }
            }

            $rf->resepfarmasidetails()->delete();
            foreach ($data['resepObat'] as $row) {
                $nama = trim((string) ($row['nama'] ?? ''));
                if ($nama === '') {
                    continue;
                }
                $statusSerah = (string) ($row['status_serah'] ?? ResepFarmasiDetail::STATUS_DIBERIKAN);
                $isTebusLuar = $statusSerah === ResepFarmasiDetail::STATUS_TEBUS_LUAR;
                $qty = $isTebusLuar ? 0 : max(0, (int) ($row['jumlah'] ?? 0));
                $harga = (float) ($row['harga'] ?? 0);
                $obatId = ! empty($row['id']) ? (int) $row['id'] : null;

                ResepFarmasiDetail::create([
                    'resep_farmasi_id' => $rf->id,
                    'kunjungan_id' => $resep->kunjungan_id,
                    'koderesep' => $rf->kode,
                    'obat_id' => $obatId,
                    'nama' => $nama,
                    'harga' => $harga,
                    'jumlah' => $qty,
                    'jumlah_diminta' => (int) ($row['jumlah_diminta'] ?: $qty ?: 1),
                    'subtotal' => $isTebusLuar ? 0 : ($harga * $qty),
                    'frekuensi' => $row['frekuensi'] ?? null,
                    'waktu' => $row['waktu'] ?? null,
                    'status_serah' => $statusSerah,
                    'keterangan' => $row['keterangan'] ?? null,
                    'alasan_tidak_diberikan' => $row['alasan_tidak_diberikan'] ?? null,
                    'is_racikan' => (bool) ($row['is_racikan'] ?? false),
                    'kelompok_racikan' => $row['kelompok_racikan'] ?? null,
                    'nama_racikan' => $row['nama_racikan'] ?? null,
                    'bentuk_racikan' => $row['bentuk_racikan'] ?? null,
                    'jumlah_racikan' => $row['jumlah_racikan'] ?? null,
                ]);

                if (empty($data['skipPotongStok']) && ! $isTebusLuar && $obatId && $qty > 0) {
                    $kartuStok->catatMutasi(
                        obatId: $obatId,
                        jenisMutasi: 'KELUAR',
                        masuk: 0,
                        keluar: $qty,
                        referensiTipe: 'ResepFarmasi',
                        referensiId: $rf->id,
                        referensiKode: $rf->kode,
                        depo: 'FARMASI UTAMA',
                        keterangan: 'Dispensing Resep '.$rf->kode,
                        enforceNonNegative: true,
                        adjustBatchSisa: true
                    );
                }
            }

            if (! empty($data['telaah']) && is_array($data['telaah'])) {
                TelaahResep::updateOrCreate(
                    ['resep_obat_id' => $resep->id],
                    array_merge($data['telaah'], [
                        'kunjungan_id' => $resep->kunjungan_id,
                        'kode_resep' => $resep->kode,
                        'norm' => $resep->norm,
                        'penerima_obat' => $data['penerima_obat'] ?? $resep->nama,
                        'pio_catatan' => $data['catatan_pio'] ?? null,
                        'apoteker' => $apoteker?->nama ?? $actor->name,
                        'pic' => $actor->name,
                        'user_id' => $actor->id,
                    ])
                );
            }
        });

        return back()->with('success', "Verifikasi, dispensing & telaah resep {$resep->kode} berhasil disimpan.");
    }

    public function syncSatuSehatResep(ResepObat $resep, SatusehatFarmasiService $service): RedirectResponse
    {
        $resepFarmasi = ResepFarmasi::where('kode', $resep->kode)->first();
        if (! $resepFarmasi) {
            return back()->with('error', 'Simpan verifikasi & telaah resep farmasi terlebih dahulu sebelum kirim ke SatuSehat.');
        }

        $result = $service->syncResepFarmasi($resepFarmasi);

        return $result['ok']
            ? back()->with('success', $result['message'])
            : back()->with('error', $result['message']);
    }

    public function syncKemoterapiSatuSehat(ResepKemoterapi $kemoterapi, SatusehatFarmasiService $service): RedirectResponse
    {
        $result = $service->syncResepKemoterapi($kemoterapi);

        return $result['ok']
            ? back()->with('success', $result['message'])
            : back()->with('error', $result['message']);
    }

    public function cariKfa(Request $request, TerminologiService $service): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        if (mb_strlen($query) < 3) {
            return response()->json([
                'ok' => false,
                'message' => 'Masukkan minimal 3 huruf pada Nama KFA untuk mencari kode KFA.',
                'items' => [],
            ], 422);
        }

        try {
            $res = $service->search('kfa', [
                'q' => $query,
                'source' => 'all',
                'product_type' => 'farmasi',
                'page' => 1,
                'size' => 20,
            ]);

            if (! ($res['ok'] ?? false)) {
                return response()->json([
                    'ok' => false,
                    'message' => $res['message'] ?? 'Gagal mengambil data produk KFA dari API Terminologi.',
                    'items' => [],
                ], 502);
            }

            $results = $service->extractItems($res['data']);
            $items = array_values(array_map(function ($row): array {
                $row = is_array($row) ? $row : (array) $row;
                $bahanAktif = is_array($row['bahan_aktif'] ?? null)
                    ? implode(', ', array_filter($row['bahan_aktif']))
                    : ($row['active_ingredients'] ?? $row['bahan_aktif'] ?? null);
                $bentukSediaan = $row['dosage_form_name'] ?? $row['bentuk_sediaan'] ?? null;
                $subParts = array_filter([
                    $bahanAktif,
                    $bentukSediaan,
                    $row['manufacturer'] ?? null,
                ]);
                $score = isset($row['score'])
                    ? number_format((float) $row['score'] * 100, 2, ',', '.').'%'
                    : (string) ($row['product_type'] ?? 'KFA');

                return [
                    'code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                    'term' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                    'term_id' => implode(' • ', $subParts),
                    'tag' => $score,
                    'dosage_form_code' => (string) ($row['dosage_form_code'] ?? ''),
                    'dosage_form_name' => (string) ($row['dosage_form_name'] ?? $row['bentuk_sediaan'] ?? ''),
                ];
            }, $results));

            return response()->json([
                'ok' => true,
                'message' => empty($items) ? 'Tidak ditemukan produk obat KFA yang sesuai.' : null,
                'items' => $items,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal mencari produk KFA: '.$e->getMessage(),
                'items' => [],
            ], 500);
        }
    }

    public function simpanMappingKfa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.obat_id' => ['required', 'integer', 'exists:obats,id'],
            'items.*.kode_kfa' => ['required', 'string', 'max:100'],
            'items.*.nama_kfa' => ['nullable', 'string', 'max:255'],
            'items.*.bentuk_sediaan_kode' => ['nullable', 'string', 'max:100'],
            'items.*.bentuk_sediaan_nama' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request): void {
            foreach ($data['items'] as $item) {
                $obat = Obat::findOrFail((int) $item['obat_id']);
                $obat->kode_kfa = trim((string) $item['kode_kfa']);
                if (! empty($item['nama_kfa'])) {
                    $obat->nama_kfa = trim((string) $item['nama_kfa']);
                }
                if (blank($obat->bentuk_sediaan_kode) && ! empty($item['bentuk_sediaan_kode'])) {
                    $obat->bentuk_sediaan_kode = trim((string) $item['bentuk_sediaan_kode']);
                }
                if (blank($obat->bentuk_sediaan_nama) && ! empty($item['bentuk_sediaan_nama'])) {
                    $obat->bentuk_sediaan_nama = trim((string) $item['bentuk_sediaan_nama']);
                }
                $obat->pic = $request->user()->name;
                $obat->save();
            }
        });

        return back()->with('success', 'Mapping kode KFA obat berhasil disimpan.');
    }

    public function daftarIterasi(Request $request): JsonResponse
    {
        $kw = trim((string) $request->query('q', ''));
        $items = ResepObat::with(['resepobatdetails:id,resep_id,nama,jumlah,frekuensi'])
            ->whereNull('parent_resep_id')
            ->where('iterasi', '>', 0)
            ->whereColumn('iterasi_terpakai', '<', 'iterasi')
            ->when($kw !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('nama', 'like', "%{$kw}%")
                ->orWhere('norm', 'like', "%{$kw}%")
                ->orWhere('kode', 'like', "%{$kw}%")
                ->orWhere('namadokter', 'like', "%{$kw}%")))
            ->orderByDesc('waktu')
            ->limit(30)
            ->get()
            ->map(fn (ResepObat $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu ? Carbon::parse($r->waktu)->format('Y-m-d H:i') : '-',
                'norm' => $r->norm,
                'nama' => $r->nama,
                'dokter' => $r->namadokter ?: '-',
                'iterasi' => (int) $r->iterasi,
                'iterasi_terpakai' => (int) ($r->iterasi_terpakai ?? 0),
                'items' => $r->resepobatdetails->map(fn ($d) => "{$d->nama} ({$d->jumlah}) {$d->frekuensi}")->values(),
            ]);

        return response()->json($items);
    }

    public function prosesIterasi(Request $request, ResepObat $resep): RedirectResponse
    {
        $childKode = '';
        DB::transaction(function () use ($resep, $request, &$childKode): void {
            $asal = ResepObat::with('resepobatdetails')->lockForUpdate()->findOrFail($resep->id);
            $maxIter = (int) ($asal->iterasi ?? 0);
            $terpakai = (int) ($asal->iterasi_terpakai ?? 0);
            if ($maxIter <= 0 || $terpakai >= $maxIter) {
                abort(422, 'Kuota iterasi sudah habis.');
            }
            $nextIter = $terpakai + 1;
            $childKode = $asal->kode.'-IT'.$nextIter;

            $child = ResepObat::create([
                'parent_resep_id' => $asal->id,
                'parent_kode_resep' => $asal->kode,
                'kunjungan_id' => $asal->kunjungan_id,
                'kodekunjungan' => $asal->kodekunjungan,
                'antrian_id' => $asal->antrian_id,
                'kodebooking' => $asal->kodebooking,
                'counter' => $asal->counter,
                'norm' => $asal->norm,
                'nama' => $asal->nama,
                'tgl_lahir' => $asal->tgl_lahir,
                'gender' => $asal->gender,
                'berat_badan' => $asal->berat_badan,
                'tinggi_badan' => $asal->tinggi_badan,
                'bsa' => $asal->bsa,
                'kode' => $childKode,
                'waktu' => now(),
                'dokter' => $asal->dokter,
                'namadokter' => $asal->namadokter,
                'unit' => $asal->unit,
                'namaunit' => $asal->namaunit,
                'user' => (string) $request->user()->id,
                'pic' => $request->user()->name,
                'status' => '2',
                'jenis_resep' => $asal->jenis_resep ?? 'Non Racikan',
                'iterasi' => $maxIter,
                'iterasi_ke' => $nextIter,
                'iterasi_terpakai' => 0,
                'catatan_resep' => trim(($asal->catatan_resep ? $asal->catatan_resep.' | ' : '')."Iterasi ke-{$nextIter} dari {$maxIter} (Ref: {$asal->kode})"),
            ]);

            foreach ($asal->resepobatdetails as $d) {
                ResepObatDetail::create([
                    'kunjungan_id' => $d->kunjungan_id,
                    'antrian_id' => $d->antrian_id,
                    'resep_id' => $child->id,
                    'koderesep' => $child->kode,
                    'obat_id' => $d->obat_id,
                    'nama' => $d->nama,
                    'jumlah' => $d->jumlah,
                    'frekuensi' => $d->frekuensi,
                    'waktu' => $d->waktu,
                    'harga' => $d->harga,
                    'subtotal' => $d->subtotal,
                    'keterangan' => $d->keterangan,
                    'is_racikan' => (bool) $d->is_racikan,
                    'kelompok_racikan' => $d->kelompok_racikan,
                    'nama_racikan' => $d->nama_racikan,
                    'bentuk_racikan' => $d->bentuk_racikan,
                    'jumlah_racikan' => $d->jumlah_racikan,
                    'pic' => $request->user()->name,
                    'user' => (string) $request->user()->id,
                ]);
            }

            $asal->update(['iterasi_terpakai' => $nextIter]);
        });

        return back()->with('success', "Resep iterasi {$childKode} berhasil dibuat.");
    }

    public function riwayatResep(Request $request, string $norm): JsonResponse
    {
        $kw = trim((string) $request->query('q', ''));
        $rows = ResepObat::with([
            'resepobatdetails:id,resep_id,nama,jumlah,frekuensi,waktu,keterangan',
            'resepfarmasi:id,kode,nama_apoteker,penerima_obat,catatan_pio,waktu_serah',
            'resepfarmasidetails:id,koderesep,nama,jumlah,jumlah_diminta,status_serah,frekuensi,waktu,alasan_tidak_diberikan',
        ])
            ->where('norm', $norm)
            ->when($kw !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('kode', 'like', "%{$kw}%")
                ->orWhere('namadokter', 'like', "%{$kw}%")
                ->orWhereHas('resepobatdetails', fn ($d) => $d->where('nama', 'like', "%{$kw}%"))))
            ->orderByDesc('waktu')
            ->limit(25)
            ->get()
            ->map(fn (ResepObat $r) => [
                'id' => $r->id,
                'kode' => $r->kode,
                'waktu' => $r->waktu ? Carbon::parse($r->waktu)->format('d/m/Y H:i') : '-',
                'dokter' => $r->namadokter ?: '-',
                'unit' => $r->namaunit ?: '-',
                'jenis_resep' => $r->jenis_resep ?: 'Non Racikan',
                'status' => (string) $r->status,
                'dokter_items' => $r->resepobatdetails,
                'farmasi_header' => $r->resepfarmasi,
                'farmasi_items' => $r->resepfarmasidetails,
            ]);

        return response()->json($rows);
    }

    public function aksiKemoterapi(Request $request, ResepKemoterapi $kemoterapi, KartuStokService $kartuStok): RedirectResponse
    {
        $aksi = (string) $request->input('aksi', 'terima');
        if ($aksi === 'terima') {
            $kemoterapi->update(['status' => '2', 'apoteker' => $request->user()->name, 'pic' => $request->user()->name]);

            return back()->with('success', "Resep kemoterapi {$kemoterapi->kode} diterima.");
        }
        if ($aksi === 'serahkan') {
            if (! $kemoterapi->stok_dipotong_at) {
                $kemoterapi->load('details');
                DB::transaction(function () use ($kemoterapi, $kartuStok, $request): void {
                    foreach ($kemoterapi->details as $d) {
                        $kartuStok->catatMutasi(
                            obatId: (int) $d->obat_id,
                            jenisMutasi: 'KELUAR',
                            keluar: (int) $d->jumlah,
                            referensiTipe: 'ResepKemoterapi',
                            referensiId: $kemoterapi->id,
                            referensiKode: $kemoterapi->kode,
                            depo: $d->depo ?: 'FARMASI UTAMA',
                            keterangan: 'Kemoterapi '.$kemoterapi->kode,
                            enforceNonNegative: false,
                            adjustBatchSisa: true
                        );
                    }
                    $kemoterapi->update(['status' => '3', 'stok_dipotong_at' => now(), 'pic' => $request->user()->name]);
                });
            }

            return back()->with('success', "Obat kemoterapi {$kemoterapi->kode} diserahkan.");
        }

        return back()->with('success', "Panggilan pasien kemoterapi {$kemoterapi->nama} dikirim.");
    }

    public function telaahBmhp(Request $request, Layanan $layanan, KartuStokService $kartuStok): RedirectResponse
    {
        if (! $layanan->bmhp_ditelaah_at && $layanan->obat_id) {
            DB::transaction(function () use ($layanan, $kartuStok, $request): void {
                $kartuStok->catatMutasi(
                    obatId: (int) $layanan->obat_id,
                    jenisMutasi: 'KELUAR',
                    keluar: (int) $layanan->jumlah,
                    referensiTipe: 'Layanan',
                    referensiId: $layanan->id,
                    depo: $layanan->depo ?: 'FARMASI UTAMA',
                    keterangan: 'BMHP '.$layanan->nama,
                    enforceNonNegative: false,
                    adjustBatchSisa: true
                );
                $layanan->update([
                    'bmhp_ditelaah_at' => now(),
                    'bmhp_ditelaah_oleh' => $request->user()->name,
                ]);
            });
        }

        return back()->with('success', "BMHP {$layanan->nama} ditelaah & stok dipotong.");
    }

    /**
     * Proses status penerimaan / penyerahan resep obat (kompatibilitas lama).
     */
    public function prosesResep(Request $request, ResepObat $resep): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:1,2,3']]);
        $resep->update(['status' => $data['status']]);

        return back()->with('success', "Status resep {$resep->kode} diperbarui.");
    }

    /**
     * Simpan checklist Telaah/Pengkajian Resep & PIO/Konseling.
     */
    public function simpanTelaah(Request $request, ResepObat $resep): RedirectResponse
    {
        $data = $request->validate([
            'adm_kejelasan_tulisan' => ['boolean'],
            'adm_identitas_pasien' => ['boolean'],
            'adm_identitas_dokter' => ['boolean'],
            'adm_tanggal_resep' => ['boolean'],
            'far_bentuk_sediaan' => ['boolean'],
            'far_kekuatan_dosis' => ['boolean'],
            'far_jumlah_obat' => ['boolean'],
            'far_stabilitas_kompatibilitas' => ['boolean'],
            'kli_tepat_indikasi' => ['boolean'],
            'kli_tepat_dosis' => ['boolean'],
            'kli_aturan_penggunaan' => ['boolean'],
            'kli_duplikasi_obat' => ['boolean'],
            'kli_alergi_obat' => ['boolean'],
            'kli_interaksi_obat' => ['boolean'],
            'kli_kontraindikasi' => ['boolean'],
            'status_telaah' => ['required', 'in:Sesuai,Perlu Konfirmasi,Tidak Sesuai'],
            'catatan_telaah' => ['nullable', 'string', 'max:1000'],
            'pio_diberikan' => ['boolean'],
            'pio_materi' => ['nullable', 'string', 'max:255'],
            'pio_catatan' => ['nullable', 'string', 'max:1000'],
            'penerima_obat' => ['nullable', 'string', 'max:150'],
            'apoteker' => ['nullable', 'string', 'max:150'],
        ]);

        TelaahResep::updateOrCreate(
            ['resep_obat_id' => $resep->id],
            array_merge($data, [
                'kunjungan_id' => $resep->kunjungan_id,
                'kode_resep' => $resep->kode,
                'norm' => $resep->norm,
                'pic' => $request->user()->name,
                'user_id' => $request->user()->id,
            ])
        );

        return back()->with('success', "Telaah & PIO resep {$resep->kode} berhasil disimpan.");
    }

    /**
     * Halaman Farmasi Klinis (Rekap Telaah/PIO & Pencatatan MESO).
     */
    public function farmasiKlinis(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $tab = (string) $request->query('tab', 'telaah');

        $telaahRows = TelaahResep::with('resepObat')
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('kode_resep', 'like', "%{$search}%")
                ->orWhere('norm', 'like', "%{$search}%")
                ->orWhere('apoteker', 'like', "%{$search}%")))
            ->orderByDesc('updated_at')
            ->paginate(20, ['*'], 'telaah_page')
            ->withQueryString()
            ->through(fn (TelaahResep $t) => [
                'id' => $t->id,
                'kode_resep' => $t->kode_resep,
                'norm' => $t->norm,
                'nama_pasien' => $t->resepObat?->nama ?? '-',
                'status_telaah' => $t->status_telaah,
                'pio_diberikan' => (bool) $t->pio_diberikan,
                'pio_materi' => $t->pio_materi,
                'catatan_telaah' => $t->catatan_telaah,
                'apoteker' => $t->apoteker ?: $t->pic,
                'updated_at' => $t->updated_at?->format('Y-m-d H:i'),
            ]);

        $mesoRows = MesoReport::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('kode_meso', 'like', "%{$search}%")
                ->orWhere('nama_obat', 'like', "%{$search}%")
                ->orWhere('nama_pasien', 'like', "%{$search}%")
                ->orWhere('norm', 'like', "%{$search}%")))
            ->orderByDesc('tanggal_kejadian')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'meso_page')
            ->withQueryString()
            ->through(fn (MesoReport $m) => [
                'id' => $m->id,
                'kode_meso' => $m->kode_meso,
                'tanggal_kejadian' => $m->tanggal_kejadian?->format('Y-m-d'),
                'norm' => $m->norm,
                'nama_pasien' => $m->nama_pasien,
                'nama_obat' => $m->nama_obat,
                'gejala_reaksi' => $m->gejala_reaksi,
                'tingkat_keparahan' => $m->tingkat_keparahan,
                'tindakan_diambil' => $m->tindakan_diambil,
                'outcome' => $m->outcome,
                'pelapor' => $m->pelapor,
                'apoteker' => $m->apoteker,
            ]);

        $summary = [
            'total_telaah' => TelaahResep::count(),
            'perlu_konfirmasi' => TelaahResep::whereIn('status_telaah', ['Perlu Konfirmasi', 'Tidak Sesuai'])->count(),
            'total_pio' => TelaahResep::where('pio_diberikan', true)->count(),
            'total_meso' => MesoReport::count(),
        ];

        return Inertia::render('farmasi/FarmasiKlinisIndex', [
            'telaahRows' => $telaahRows,
            'mesoRows' => $mesoRows,
            'summary' => $summary,
            'obats' => Obat::where('status', 1)->orderBy('nama')->get(['id', 'nama']),
            'apotekers' => Apoteker::where('status', 1)->orderBy('nama')->get(['id', 'nama']),
            'filters' => ['search' => $search, 'tab' => $tab],
        ]);
    }

    /**
     * Simpan laporan MESO (Monitoring Efek Samping Obat).
     */
    public function simpanMeso(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'obat_id' => ['nullable', 'integer', 'exists:obats,id'],
            'nama_obat' => ['required', 'string', 'max:255'],
            'norm' => ['nullable', 'string', 'max:50'],
            'nama_pasien' => ['required', 'string', 'max:255'],
            'tanggal_kejadian' => ['required', 'date'],
            'gejala_reaksi' => ['required', 'string', 'max:2000'],
            'tingkat_keparahan' => ['required', 'in:Ringan,Sedang,Berat'],
            'tindakan_diambil' => ['nullable', 'string', 'max:2000'],
            'outcome' => ['required', 'in:Sembuh,Membaik,Belum Sembuh,Fatal,Tidak Diketahui'],
            'apoteker' => ['nullable', 'string', 'max:150'],
        ]);

        MesoReport::create(array_merge($data, [
            'kode_meso' => 'MESO-'.now()->format('YmdHis').'-'.rand(10, 99),
            'pelapor' => $request->user()->name,
            'user_id' => $request->user()->id,
        ]));

        return back()->with('success', 'Laporan MESO berhasil dicatat.');
    }

    /**
     * Hapus laporan MESO.
     */
    public function hapusMeso(MesoReport $meso): RedirectResponse
    {
        $meso->delete();

        return back()->with('success', "Laporan MESO {$meso->kode_meso} dihapus.");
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
            ->get(['id', 'nama', 'harga_jual', 'stok_aktual', 'satuan', 'kode_kfa'])
            ->map(fn (Obat $o) => [
                'id' => $o->id,
                'nama' => $o->nama,
                'harga_jual' => (float) ($o->harga_jual ?? 0),
                'stok_aktual' => (int) ($o->stok_aktual ?? 0),
                'satuan' => $o->satuan,
                'kode_kfa' => $o->kode_kfa,
            ]);

        return response()->json($items);
    }
}
