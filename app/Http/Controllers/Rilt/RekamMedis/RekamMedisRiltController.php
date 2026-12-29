<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\RekamMedis;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\IcareController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VclaimController;
use App\Models\Antrian;
use App\Models\AsesmenIgd;
use App\Models\AsesmenRajal;
use App\Models\Bed;
use App\Models\DataDiagnosa;
use App\Models\Dokter;
use App\Models\FileUploadPasien;
use App\Models\HasilLaboratorium;
use App\Models\HasilPenunjang;
use App\Models\HasilRadiologi;
use App\Models\JadwalDokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\KunjunganDiagnosa;
use App\Models\Layanan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\Perawat;
use App\Models\ResepFarmasi;
use App\Models\ResepFarmasiDetail;
use App\Models\ResepObat;
use App\Models\ResepObatDetail;
use App\Models\Tindakan;
use App\Models\Unit;
use App\Services\KartuStokService;
use App\Services\SatusehatIgdBundleService;
use App\Services\SatusehatRajalBundleService;
use App\Services\TerminologiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;

class RekamMedisRiltController extends Controller
{
    /**
     * Halaman daftar Rekam Medis IGD.
     */
    public function igd(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));

        $query = Kunjungan::with([
            'pasien', 'units', 'dokters', 'triaseigd', 'asesmenigd',
            'asesmenkeperawatanigd', 'dischargeplanningigd', 'resumemedisigd',
            'layanans', 'resepfarmasidetails',
        ])->where('jeniskunjungan', 5);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('norm', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhereHas('pasien', fn ($p) => $p->where('nik', 'like', "%{$search}%"));
            })->limit(100);
        } elseif ($tanggal !== '') {
            $query->where(function ($q) use ($tanggal) {
                $q->whereDate('tgl_masuk', '<=', $tanggal)
                    ->where(fn ($sub) => $sub->whereDate('tgl_pulang', '>=', $tanggal)->orWhereNull('tgl_pulang'));
            });
        }

        $rows = $query->orderByDesc('tgl_masuk')->get()->map(fn (Kunjungan $k) => [
            'id' => $k->id,
            'kode' => $k->kode,
            'norm' => $k->norm,
            'nama' => $k->nama,
            'tgl_masuk' => $k->tgl_masuk?->format('Y-m-d H:i'),
            'tgl_pulang' => $k->tgl_pulang?->format('Y-m-d H:i'),
            'unit' => $k->units?->nama ?? $k->unit,
            'dokter' => $k->dokters?->nama ?? $k->dokter,
            'sep' => $k->sep,
            'has_triase' => $k->triaseigd !== null,
            'has_asesmen' => $k->asesmenigd !== null,
            'has_askep' => $k->asesmenkeperawatanigd !== null,
            'has_resume' => $k->resumemedisigd !== null,
            'layanans_count' => $k->layanans->count(),
            'resep_count' => $k->resepfarmasidetails->count(),
        ]);

        return Inertia::render('rekammedis/RekamMedisIgd', [
            'rows' => $rows,
            'filters' => ['tanggal' => $tanggal, 'search' => $search],
        ]);
    }

    /**
     * Halaman detail & edit Rekam Medis IGD.
     */
    public function igdDetail(string $kodebooking): Response
    {
        $kunjungan = Kunjungan::with([
            'pasien', 'jaminans', 'units', 'dokters', 'triaseigd', 'asesmenigd',
            'asesmenkeperawatanigd', 'dischargeplanningigd', 'resumemedisigd',
            'diagnosas', 'penunjangOrders', 'layanans', 'resepfarmasidetails',
        ])->where('kode', $kodebooking)->firstOrFail();

        $triase = $kunjungan->triaseigd;
        $asesmen = $kunjungan->asesmenigd;
        $service = new SatusehatIgdBundleService;

        $diagnosas = $kunjungan->diagnosas->map(fn ($d) => [
            'jenis' => $d->jenis,
            'kode_icd10' => $d->kode_icd10,
            'nama_icd10' => $d->nama_icd10,
            'verification_status' => $d->verification_status,
        ])->values()->all();

        if ($diagnosas === []) {
            $diagnosas = [[
                'jenis' => 'kerja',
                'kode_icd10' => '',
                'nama_icd10' => $asesmen?->diagnosa_kerja ?? '',
                'verification_status' => 'confirmed',
            ]];
        }

        return Inertia::render('rekammedis/RekamMedisIgdDetail', [
            'kunjungan' => [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'nik' => $kunjungan->pasien?->nik,
                'unit' => $kunjungan->unit,
                'dokter' => $kunjungan->dokter,
                'cara_masuk' => $kunjungan->cara_masuk,
                'jaminan' => $kunjungan->jaminan,
                'sep' => $kunjungan->sep ?? '',
                'nomorreferensi' => $kunjungan->nomorreferensi ?? '',
                'tgl_masuk' => $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('Y-m-d\TH:i') : '',
                'tgl_pulang' => $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('Y-m-d\TH:i') : '',
                'status_pulang' => $kunjungan->status_pulang ?? '',
                'alasan_pulang' => $kunjungan->alasan_pulang ?? '',
            ],
            'vitals' => [
                'sistole' => (string) ($triase?->sistole ?? $asesmen?->sistole ?? ''),
                'diastole' => (string) ($triase?->diastole ?? $asesmen?->diastole ?? ''),
                'nadi' => (string) ($triase?->nadi ?? $asesmen?->nadi ?? ''),
                'pernafasan' => (string) ($triase?->pernafasan ?? $asesmen?->pernafasan ?? ''),
                'suhu' => (string) ($triase?->suhu ?? $asesmen?->suhu ?? ''),
                'gcs_e' => (string) ($triase?->gcs_e ?? $asesmen?->gcs_e ?? ''),
                'gcs_v' => (string) ($triase?->gcs_v ?? $asesmen?->gcs_v ?? ''),
                'gcs_m' => (string) ($triase?->gcs_m ?? $asesmen?->gcs_m ?? ''),
                'rencana_asuhan' => (string) ($asesmen?->rencana_asuhan ?? ''),
                'instruksi' => (string) ($asesmen?->instruksi ?? ''),
            ],
            'diagnosas' => $diagnosas,
            'layanans' => $kunjungan->layanans->map(fn ($l) => [
                'id' => $l->id,
                'kode_icd9' => $l->kode_icd9,
                'nama' => $l->nama,
                'pelaksana' => $l->pelaksana ?? $l->pic,
            ]),
            'penunjangs' => $kunjungan->penunjangOrders->map(fn ($o) => [
                'id' => $o->id,
                'jenis' => $o->jenis,
                'nama_pemeriksaan' => $o->nama_pemeriksaan,
                'nilai_hasil' => $o->nilai_hasil,
                'interpretasi' => $o->interpretasi,
            ]),
            'obats' => $kunjungan->resepfarmasidetails->map(fn ($r) => [
                'id' => $r->id,
                'nama' => $r->nama,
                'jumlah' => $r->jumlah,
                'frekuensi' => $r->frekuensi,
                'waktu' => $r->waktu,
            ]),
            'readiness' => $service->checkReadiness($kunjungan),
            'berkasStatus' => [
                'has_triase' => $kunjungan->triaseigd !== null,
                'level_triase' => (string) ($triase?->level_triase ?? $triase?->ats_level ?? ''),
                'has_asesmen' => $kunjungan->asesmenigd !== null,
                'has_askep' => $kunjungan->asesmenkeperawatanigd !== null,
                'has_discharge' => $kunjungan->dischargeplanningigd !== null,
                'has_resume' => $kunjungan->resumemedisigd !== null,
            ],
            'urls' => [
                'back' => route('rilt.rekammedis.igd'),
                'livewire' => route('rekammedis.igd.detail', $kunjungan->kode),
                'print_triase' => route('print.triase.igd', $kunjungan->kode),
                'print_asesmen' => route('print.asesmen.igd', $kunjungan->kode),
                'print_askep' => route('print.asesmen.keperawatan.igd', $kunjungan->kode),
                'print_observasi' => route('print.observasi.igd', $kunjungan->kode),
                'print_discharge' => route('print.discharge.planning.igd', $kunjungan->kode),
                'print_resume' => route('print.resume.medis.igd', $kunjungan->kode),
                'print_berkas' => route('print.berkas.igd', $kunjungan->kode),
            ],
            'units' => Unit::where('jenis', 'Pelayanan IGD')->orderBy('nama')->get(['kode', 'nama']),
            'dokters' => Dokter::where('status', 1)->orderBy('nama')->get(['kode', 'nama']),
            'jaminans' => Jaminan::orderBy('nama')->get(['kode', 'nama']),
        ]);
    }

    /**
     * Simpan perubahan Rekam Medis IGD.
     */
    public function igdSave(Request $request, string $kodebooking): RedirectResponse
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->firstOrFail();

        $data = $request->validate([
            'unit' => ['nullable', 'string', 'max:50'],
            'dokter' => ['nullable', 'string', 'max:50'],
            'cara_masuk' => ['nullable', 'string', 'max:50'],
            'jaminan' => ['nullable', 'string', 'max:50'],
            'sep' => ['nullable', 'string', 'max:100'],
            'nomorreferensi' => ['nullable', 'string', 'max:100'],
            'tgl_masuk' => ['nullable', 'date'],
            'tgl_pulang' => ['nullable', 'date'],
            'status_pulang' => ['nullable', 'string', 'max:50'],
            'alasan_pulang' => ['nullable', 'string', 'max:255'],
            'sistole' => ['nullable', 'string', 'max:20'],
            'diastole' => ['nullable', 'string', 'max:20'],
            'nadi' => ['nullable', 'string', 'max:20'],
            'pernafasan' => ['nullable', 'string', 'max:20'],
            'suhu' => ['nullable', 'string', 'max:20'],
            'gcs_e' => ['nullable', 'string', 'max:10'],
            'gcs_v' => ['nullable', 'string', 'max:10'],
            'gcs_m' => ['nullable', 'string', 'max:10'],
            'rencana_asuhan' => ['nullable', 'string'],
            'instruksi' => ['nullable', 'string'],
            'diagnosas' => ['nullable', 'array'],
        ]);

        $kunjungan->update([
            'unit' => $data['unit'] ?: $kunjungan->unit,
            'dokter' => $data['dokter'] ?: $kunjungan->dokter,
            'cara_masuk' => $data['cara_masuk'] ?: $kunjungan->cara_masuk,
            'jaminan' => $data['jaminan'] ?: $kunjungan->jaminan,
            'sep' => $data['sep'] ?? null,
            'nomorreferensi' => $data['nomorreferensi'] ?? null,
            'tgl_masuk' => ! empty($data['tgl_masuk']) ? Carbon::parse($data['tgl_masuk']) : $kunjungan->tgl_masuk,
            'tgl_pulang' => ! empty($data['tgl_pulang']) ? Carbon::parse($data['tgl_pulang']) : null,
            'status_pulang' => $data['status_pulang'] ?? null,
            'alasan_pulang' => $data['alasan_pulang'] ?? null,
        ]);

        if (Schema::hasTable('kunjungan_diagnosas') && isset($data['diagnosas'])) {
            KunjunganDiagnosa::where('kunjungan_id', $kunjungan->id)->delete();
            foreach ($data['diagnosas'] as $row) {
                if (! empty($row['kode_icd10']) || ! empty($row['nama_icd10'])) {
                    KunjunganDiagnosa::create([
                        'kunjungan_id' => $kunjungan->id,
                        'kodekunjungan' => $kunjungan->kode,
                        'jenis' => $row['jenis'] ?? 'kerja',
                        'kode_icd10' => strtoupper(trim((string) ($row['kode_icd10'] ?? ''))),
                        'nama_icd10' => trim((string) ($row['nama_icd10'] ?? '')),
                        'verification_status' => $row['verification_status'] ?? 'confirmed',
                        'user_id' => $request->user()->id,
                    ]);
                }
            }
        }

        if (Schema::hasTable('asesmen_igds')) {
            $td = (! empty($data['sistole']) || ! empty($data['diastole']))
                ? trim(($data['sistole'] ?? '').'/'.($data['diastole'] ?? ''), '/')
                : null;
            AsesmenIgd::updateOrCreate(
                ['kunjungan_id' => $kunjungan->id],
                [
                    'kodekunjungan' => $kunjungan->kode,
                    'sistole' => $data['sistole'] ?? null,
                    'diastole' => $data['diastole'] ?? null,
                    'tekanan_darah' => $td,
                    'nadi' => $data['nadi'] ?? null,
                    'pernafasan' => $data['pernafasan'] ?? null,
                    'suhu' => $data['suhu'] ?? null,
                    'gcs_e' => $data['gcs_e'] ?? null,
                    'gcs_v' => $data['gcs_v'] ?? null,
                    'gcs_m' => $data['gcs_m'] ?? null,
                    'rencana_asuhan' => $data['rencana_asuhan'] ?? null,
                    'instruksi' => $data['instruksi'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Perubahan Rekam Medis IGD berhasil disimpan.');
    }

    /**
     * Halaman daftar Rekam Medis Rawat Jalan.
     */
    public function rajal(Request $request): Response
    {
        $hasTanggalParam = $request->query->has('tanggalperiksa');
        $tanggal = $hasTanggalParam
            ? trim((string) $request->query('tanggalperiksa', ''))
            : now()->format('Y-m-d');
        $search = trim((string) $request->query('search', ''));
        $jenisPasien = (string) $request->query('jenispasien', '');
        $sync = (string) $request->query('sync', '');
        $taskid = (string) $request->query('taskid', '');
        $filterJadwal = (string) $request->query('jadwal_id', '');
        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, [10, 15, 25, 50], true)) {
            $perPage = 15;
        }

        $hasDate = $tanggal !== '';
        $summary = [
            'total' => 0,
            'jkn' => 0,
            'non_jkn' => 0,
            'synced' => 0,
        ];
        $jadwals = [];

        if ($hasDate) {
            try {
                $jadwals = JadwalDokter::where('hari', Carbon::parse($tanggal)->dayOfWeek)
                    ->orderBy('namapoli')
                    ->orderBy('namadokter')
                    ->orderBy('jampraktek')
                    ->get(['id', 'namadokter', 'namapoli', 'jampraktek'])
                    ->map(fn (JadwalDokter $j) => [
                        'id' => (string) $j->id,
                        'label' => "{$j->namadokter} - {$j->namapoli} ({$j->jampraktek})",
                    ])
                    ->values()
                    ->all();
            } catch (\Throwable $e) {
                $jadwals = [];
            }
        }

        if ($hasDate || $search !== '') {
            $baseQuery = Antrian::query()
                ->where('antrians.taskid', '>=', 3)
                ->where('antrians.taskid', '!=', 99)
                ->when($hasDate, fn ($q) => $q->where('antrians.tanggalperiksa', $tanggal));

            $statRow = (clone $baseQuery)
                ->selectRaw('COUNT(*) AS total')
                ->selectRaw("SUM(CASE WHEN antrians.jenispasien = 'JKN' THEN 1 ELSE 0 END) AS jkn")
                ->selectRaw("SUM(CASE WHEN antrians.jenispasien = 'NON-JKN' THEN 1 ELSE 0 END) AS non_jkn")
                ->selectRaw('SUM(CASE WHEN antrians.sync_antrian = 1 THEN 1 ELSE 0 END) AS synced')
                ->first();

            $summary = [
                'total' => (int) ($statRow->total ?? 0),
                'jkn' => (int) ($statRow->jkn ?? 0),
                'non_jkn' => (int) ($statRow->non_jkn ?? 0),
                'synced' => (int) ($statRow->synced ?? 0),
            ];

            $query = (clone $baseQuery)
                ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
                ->select('antrians.*')
                ->with([
                    'kunjungan:id,kode,sep,unit,dokter',
                    'kunjungan.units:kode,nama',
                    'kunjungan.dokters:kode,nama',
                    'kunjungan.resepobat:id,kode,kodebooking,kunjungan_id,status',
                    'kunjungan.resepfarmasi:id,kode,kodebooking,kunjungan_id',
                    'resepobat:id,kode,kodebooking,kunjungan_id,status',
                    'resepfarmasi:id,kode,kodebooking,kunjungan_id',
                    'asesmenrajal:id,antrian_id,status_asesmen_perawat,status_asesmen_dokter,icd1',
                    'pic1:id,name',
                ])
                ->withSum('layanans', 'subtotal')
                ->withSum('layanans', 'harga');

            if ($search !== '') {
                $like = '%'.$search.'%';
                $query->where(function ($q) use ($search, $like) {
                    $q->filterSearchKeyword($search)
                        ->orWhereHas('kunjungan', fn ($k) => $k->where('sep', 'like', $like));
                });
            }

            if ($jenisPasien !== '') {
                $query->where('antrians.jenispasien', $jenisPasien);
            }

            if ($sync === 'synced') {
                $query->where('antrians.sync_antrian', 1);
            } elseif ($sync === 'unsynced') {
                $query->where(fn ($sub) => $sub->whereNull('antrians.sync_antrian')->orWhere('antrians.sync_antrian', 0));
            }

            if ($taskid === '7') {
                $query->where('antrians.taskid', 7);
            } elseif ($taskid === 'proses') {
                $query->whereBetween('antrians.taskid', [3, 6]);
            }

            if ($filterJadwal !== '') {
                $query->where('antrians.jadwal_id', $filterJadwal);
            }

            $rows = $query
                ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
                ->orderByDesc('antrians.tanggalperiksa')
                ->orderBy('antrians.angkaantrean', 'asc')
                ->paginate($perPage)
                ->withQueryString()
                ->through(function (Antrian $a) {
                    $asesmen = $a->asesmenrajal;
                    $hasResep = ($a->resepobat ?? $a->kunjungan?->resepobat ?? $a->resepfarmasi ?? $a->kunjungan?->resepfarmasi) !== null;
                    $totalLayanan = (float) ($a->layanans_sum_subtotal ?? $a->layanans_sum_harga ?? 0);

                    return [
                        'id' => $a->id,
                        'kodebooking' => $a->kodebooking,
                        'nomorantrean' => $a->nomorantrean,
                        'angkaantrean' => $a->angkaantrean,
                        'tanggalperiksa' => $a->tanggalperiksa,
                        'norm' => $a->norm,
                        'nama' => $a->nama,
                        'jenispasien' => $a->jenispasien,
                        'sep' => $a->kunjungan?->sep,
                        'unit' => $a->kunjungan?->units?->nama ?? $a->namapoli ?? $a->kodepoli,
                        'dokter' => $a->kunjungan?->dokters?->nama ?? $a->namadokter,
                        'jampraktek' => $a->jampraktek,
                        'taskid' => (int) $a->taskid,
                        'sync_antrian' => (bool) $a->sync_antrian,
                        'asesmen_perawat' => $asesmen?->status_asesmen_perawat,
                        'asesmen_dokter' => $asesmen?->status_asesmen_dokter,
                        'icd1' => $asesmen?->icd1,
                        'total_layanan' => $totalLayanan,
                        'pic1_name' => $a->pic1?->name ?? 'Belum Didaftarkan',
                        'has_resep' => $hasResep,
                        'print_rm_url' => route('rekammedis.rajal.print', $a->kodebooking),
                        'taskid1' => $a->taskid1 ? Carbon::parse($a->taskid1)->format('Y-m-d\TH:i:s') : '',
                        'taskid2' => $a->taskid2 ? Carbon::parse($a->taskid2)->format('Y-m-d\TH:i:s') : '',
                        'taskid3' => $a->taskid3 ? Carbon::parse($a->taskid3)->format('Y-m-d\TH:i:s') : '',
                        'taskid4' => $a->taskid4 ? Carbon::parse($a->taskid4)->format('Y-m-d\TH:i:s') : '',
                        'taskid5' => $a->taskid5 ? Carbon::parse($a->taskid5)->format('Y-m-d\TH:i:s') : '',
                        'taskid6' => $a->taskid6 ? Carbon::parse($a->taskid6)->format('Y-m-d\TH:i:s') : '',
                        'taskid7' => $a->taskid7 ? Carbon::parse($a->taskid7)->format('Y-m-d\TH:i:s') : '',
                        'keterangan' => $a->keterangan ?? '',
                    ];
                });
        } else {
            $rows = Antrian::whereRaw('1 = 0')->paginate($perPage)->withQueryString();
        }

        return Inertia::render('rekammedis/RekamMedisRajal', [
            'rows' => $rows,
            'summary' => $summary,
            'jadwals' => $jadwals,
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'search' => $search,
                'jenispasien' => $jenisPasien,
                'sync' => $sync,
                'taskid' => $taskid,
                'jadwal_id' => $filterJadwal,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * API JSON detail preview resep dokter & realisasi farmasi untuk modal RILT Rajal.
     */
    public function rajalResepPreview(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with([
            'resepobat',
            'resepfarmasi',
            'kunjungan.resepobat',
            'kunjungan.resepfarmasi',
        ])->where('kodebooking', $kodebooking)->first();

        if (! $antrian) {
            return response()->json(['message' => 'Data antrian tidak ditemukan.'], 404);
        }

        $resep = $antrian->resepobat ?? $antrian->kunjungan?->resepobat;
        $resepFarmasiOnly = false;
        if ($resep) {
            $resep->load([
                'resepobatdetails',
                'resepfarmasi.resepfarmasidetails',
                'resepfarmasidetails',
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.jaminans',
                'kunjungan.pasien',
            ]);
            $target = $resep;
        } else {
            $resepFarmasi = $antrian->resepfarmasi ?? $antrian->kunjungan?->resepfarmasi;
            if (! $resepFarmasi) {
                return response()->json(['message' => 'Pasien ini belum memiliki data resep obat.'], 404);
            }
            $resepFarmasi->load([
                'resepfarmasidetails',
                'kunjungan.dokters',
                'kunjungan.units',
                'kunjungan.jaminans',
                'kunjungan.pasien',
            ]);
            $target = $resepFarmasi;
            $resepFarmasiOnly = true;
        }

        $prevFarmasi = $resepFarmasiOnly ? $target : $target->resepfarmasi;
        $prevFarmasiDetails = $prevFarmasi?->resepfarmasidetails ?? ($target->resepfarmasidetails ?? collect());
        $prevDokterDetails = $resepFarmasiOnly ? collect() : ($target->resepobatdetails ?? collect());
        $prevKunj = $target->kunjungan;

        $dokterMapByName = $prevDokterDetails->keyBy(fn ($item) => mb_strtolower(trim((string) $item->nama)));
        $adaPenyesuaian = $prevFarmasiDetails->isNotEmpty() && (
            $prevFarmasiDetails->count() !== $prevDokterDetails->count()
            || $prevFarmasiDetails->contains(function ($fd) use ($dokterMapByName) {
                $st = $fd->status_serah ?: ResepFarmasiDetail::STATUS_DIBERIKAN;
                if ($st !== ResepFarmasiDetail::STATUS_DIBERIKAN) {
                    return true;
                }
                $dokItem = $dokterMapByName->get(mb_strtolower(trim((string) $fd->nama)));
                if (! $dokItem) {
                    return true;
                }

                return (int) $fd->jumlah !== (int) $dokItem->jumlah;
            })
        );

        $waktu = '-';
        if (! empty($target->waktu)) {
            try {
                $waktu = Carbon::parse($target->waktu)->format('d/m/Y H:i');
            } catch (\Throwable $e) {
                $waktu = (string) $target->waktu;
            }
        }

        $totalFarmasi = 0.0;
        $farmasiDetails = $prevFarmasiDetails->map(function ($fd) use ($dokterMapByName, &$totalFarmasi) {
            $stSerah = $fd->status_serah ?: ResepFarmasiDetail::STATUS_DIBERIKAN;
            $hargaSatuan = (float) ($fd->harga ?? 0);
            $qtySerah = (int) ($fd->jumlah ?? 0);
            $subtotal = (float) ($fd->subtotal ?? $hargaSatuan * $qtySerah);
            if ($stSerah !== ResepFarmasiDetail::STATUS_TEBUS_LUAR) {
                $totalFarmasi += $subtotal;
            }
            $dokMatch = $dokterMapByName->get(mb_strtolower(trim((string) $fd->nama)));
            $isAdjusted = $stSerah !== ResepFarmasiDetail::STATUS_DIBERIKAN
                || ! $dokMatch
                || (int) $qtySerah !== (int) $dokMatch->jumlah;

            return [
                'nama' => (string) $fd->nama,
                'status_serah' => (string) $stSerah,
                'frekuensi' => $fd->frekuensi ?: '-',
                'waktu' => $fd->waktu ?: '-',
                'harga' => $hargaSatuan,
                'jumlah' => $qtySerah,
                'jumlah_diminta' => $fd->jumlah_diminta ? (int) $fd->jumlah_diminta : null,
                'subtotal' => $subtotal,
                'is_racikan' => (bool) ($fd->is_racikan ?? false),
                'kelompok_racikan' => $fd->kelompok_racikan ?: 'R1',
                'nama_racikan' => $fd->nama_racikan ?: 'Racikan',
                'alasan_tidak_diberikan' => $fd->alasan_tidak_diberikan ?: null,
                'keterangan' => $fd->keterangan ?: '-',
                'is_adjusted' => $isAdjusted,
            ];
        })->values()->all();

        $dokterDetails = $prevDokterDetails->map(fn ($d) => [
            'nama' => (string) $d->nama,
            'frekuensi' => $d->frekuensi ?: '-',
            'waktu' => $d->waktu ?: '-',
            'jumlah' => (int) ($d->jumlah ?? 0),
            'is_racikan' => (bool) ($d->is_racikan ?? false),
            'kelompok_racikan' => $d->kelompok_racikan ?: 'R1',
            'nama_racikan' => $d->nama_racikan ?: 'Racikan',
            'bentuk_racikan' => $d->bentuk_racikan ?: null,
            'jumlah_racikan' => $d->jumlah_racikan ?: null,
            'keterangan' => $d->keterangan ?: '-',
        ])->values()->all();

        $hasCopyResep = $prevFarmasiDetails->contains(function ($fd) {
            $st = $fd->status_serah ?: ResepFarmasiDetail::STATUS_DIBERIKAN;

            return in_array($st, [
                ResepFarmasiDetail::STATUS_TEBUS_LUAR,
                ResepFarmasiDetail::STATUS_SEBAGIAN,
            ], true);
        });

        $kodeResep = (string) $target->kode;
        $waktuSerah = null;
        if (! empty($prevFarmasi?->waktu_serah)) {
            try {
                $waktuSerah = Carbon::parse($prevFarmasi->waktu_serah)->format('d/m/Y H:i');
            } catch (\Throwable $e) {
                $waktuSerah = (string) $prevFarmasi->waktu_serah;
            }
        }

        return response()->json([
            'kode' => $kodeResep,
            'kodebooking' => $target->kodebooking ?: $antrian->kodebooking,
            'norm' => $target->norm ?: '-',
            'nama' => (string) $target->nama,
            'waktu' => $waktu,
            'unit' => $target->namaunit ?: ($prevKunj?->units?->nama ?? '-'),
            'dokter' => $target->namadokter ?: ($prevKunj?->dokters?->nama ?? '-'),
            'jaminan' => $prevKunj?->jaminans?->nama ?? null,
            'jenis_resep' => $target->jenis_resep ?? 'Non Racikan',
            'iterasi' => (int) ($target->iterasi ?? 0),
            'iterasi_ke' => $target->iterasi_ke ?? null,
            'status' => (string) ($target->status ?? ''),
            'catatan_resep' => $resepFarmasiOnly ? null : ($target->catatan_resep ?? null),
            'ada_penyesuaian_farmasi' => $adaPenyesuaian,
            'dokter_details' => $dokterDetails,
            'farmasi_info' => [
                'nama_apoteker' => $prevFarmasi?->nama_apoteker ?: '-',
                'waktu_serah' => $waktuSerah,
                'penerima_obat' => $prevFarmasi?->penerima_obat ?: null,
                'catatan_pio' => $prevFarmasi?->catatan_pio ?: null,
            ],
            'farmasi_details' => $farmasiDetails,
            'total_farmasi' => $totalFarmasi,
            'has_copy_resep' => $hasCopyResep,
            'print_urls' => [
                'etiket_dokter' => route('print.etiket').'?kode='.urlencode($kodeResep).'&sumber=dokter',
                'resep_dokter' => route('print.resep', $kodeResep),
                'etiket_farmasi' => route('print.etiket').'?kode='.urlencode($kodeResep).'&sumber=farmasi',
                'resep_farmasi' => route('print.resepfarmasi', $kodeResep),
                'copy_resep' => route('print.copy_resep', $kodeResep),
                'nota' => route('print.notarajalf', $target->kodebooking ?: $antrian->kodebooking),
                'berkas_rajal' => route('print.berkas.rajal', $target->kodebooking ?: $antrian->kodebooking),
            ],
        ]);
    }

    /**
     * API JSON data monitoring TaskId BPJS & tracking petugas 6 tahap.
     */
    public function rajalTaskMonitor(string $kodebooking): JsonResponse
    {
        $tm = Antrian::with([
            'kunjungan.units:kode,nama',
            'kunjungan.dokters:kode,nama',
            'kunjungan.jaminans:kode,nama',
            'kunjungan.pic1:id,name',
            'kunjungan.pic4:id,name',
            'kunjungan.layanans',
            'kunjungan.resepobat',
            'kunjungan.resepfarmasi',
            'asesmenrajal',
            'resepobat',
            'resepfarmasi',
            'pic1:id,name',
            'pic2:id,name',
            'pic3:id,name',
            'pic4:id,name',
            'pic5:id,name',
            'pic6:id,name',
        ])->where('kodebooking', $kodebooking)->first();

        if (! $tm) {
            return response()->json(['message' => 'Data antrian tidak ditemukan.'], 404);
        }

        $fmt = static function ($val): string {
            if (empty($val)) {
                return '';
            }
            try {
                return Carbon::parse($val)->format('Y-m-d\TH:i:s');
            } catch (\Throwable $e) {
                return '';
            }
        };

        $tmKunj = $tm->kunjungan;
        $tmAsesmen = $tm->asesmenrajal;
        $tmResepDokter = $tm->resepobat ?? $tmKunj?->resepobat;
        $tmResepFarmasi = $tm->resepfarmasi ?? $tmKunj?->resepfarmasi;
        $tmLayanans = $tmKunj?->layanans ?? collect();
        $tmPicKasir = $tmKunj?->pic4?->name ?: ($tmLayanans->pluck('pic')->filter()->unique()->implode(', ') ?: '-');
        $tmTotalLayanan = (float) ($tmLayanans->sum('subtotal') ?: $tmLayanans->sum('harga'));

        return response()->json([
            'info' => [
                'id' => $tm->id,
                'kodebooking' => $tm->kodebooking,
                'norm' => $tm->norm,
                'nama' => $tm->nama,
                'tanggalperiksa' => $tm->tanggalperiksa,
                'poli' => ($tmKunj?->units?->nama ?? $tm->namapoli ?? '-').' ('.($tm->kodepoli ?: '-').')',
                'dokter' => ($tmKunj?->dokters?->nama ?? $tm->namadokter ?? '-').' ('.($tm->kodedokter ?: '-').')',
                'nomorantrean' => $tm->nomorantrean ?: ('#'.$tm->angkaantrean),
                'method' => $tm->method ?: '-',
                'bridgingantrian' => (bool) $tm->bridgingantrian,
                'jenisresep' => $tm->jenisresep ?: '-',
                'sync_antrian' => (bool) $tm->sync_antrian,
                'taskid' => (int) $tm->taskid,
                'kodekunjungan' => $tmKunj?->kode ?? $tm->kodekunjungan ?? '-',
                'kunjungan_id' => $tmKunj?->id ?? $tm->kunjungan_id,
                'counter' => $tmKunj?->counter ?? '-',
                'jenispasien' => $tm->jenispasien,
                'nomorkartu' => $tm->nomorkartu ?: '-',
                'sep' => $tmKunj?->sep ?: ($tm->sep ?: '-'),
                'nomorreferensi' => $tm->nomorreferensi ?: null,
            ],
            'stages' => [
                'pendaftaran' => [
                    'done' => (bool) ($tm->user1 || $tmKunj),
                    'pic' => $tm->pic1?->name ?? $tmKunj?->pic1?->name ?? '-',
                    'method' => $tm->method ?? '-',
                    'waktu' => (string) ($tmKunj?->tgl_masuk ?? $tm->taskid3 ?? '-'),
                ],
                'keperawatan' => [
                    'done' => ! empty($tmAsesmen?->status_asesmen_perawat),
                    'pic' => $tmAsesmen?->pic_perawat ?: ($tm->pic2?->name ?? '-'),
                    'waktu' => (string) ($tmAsesmen?->waktu_asesmen_perawat ?? $tm->taskid4 ?? '-'),
                ],
                'dokter' => [
                    'done' => ! empty($tmAsesmen?->status_asesmen_dokter),
                    'pic' => $tmAsesmen?->pic_dokter ?: ($tm->pic3?->name ?? '-'),
                    'waktu' => (string) ($tmAsesmen?->waktu_asesmen_dokter ?? $tm->taskid5 ?? '-'),
                    'icd1' => $tmAsesmen?->icd1 ?: null,
                    'resep_kode' => $tmResepDokter?->kode ?? null,
                    'resep_waktu' => $tmResepDokter?->waktu ?? null,
                ],
                'farmasi' => [
                    'status' => ($tmResepFarmasi || ($tmResepDokter && (int) $tmResepDokter->status === 3))
                        ? ((int) ($tmResepDokter?->status ?? $tmResepFarmasi?->status ?? 0) === 3 ? 'Diserahkan' : 'Proses')
                        : ($tmResepDokter ? 'Order Baru' : 'Tanpa Resep'),
                    'pic' => $tmResepFarmasi?->nama_apoteker ?: ($tmResepFarmasi?->pic ?: ($tm->pic4?->name ?? '-')),
                    'waktu_terima' => (string) ($tmResepFarmasi?->waktu_terima ?? $tm->taskid6 ?? '-'),
                    'waktu_serah' => (string) ($tmResepFarmasi?->waktu_serah ?? $tm->taskid7 ?? '-'),
                ],
                'kasir' => [
                    'done' => (int) ($tmKunj?->status ?? 0) === 2,
                    'pic' => $tmPicKasir,
                    'jumlah_tindakan' => $tmLayanans->count(),
                    'total_layanan' => $tmTotalLayanan,
                    'tgl_pulang' => $tmKunj?->tgl_pulang ? (string) $tmKunj->tgl_pulang : null,
                ],
                'rekammedis' => [
                    'synced' => (bool) $tm->sync_antrian,
                    'teraudit' => ! empty($tmAsesmen?->auditor_name),
                    'pic' => $tmAsesmen?->auditor_name ?: ($tm->pic5?->name ?? '-'),
                    'sync_by' => $tm->pic5?->name ?? '-',
                    'updated_at' => $tm->updated_at ? $tm->updated_at->format('d/m/Y H:i') : '-',
                    'audit_history' => (is_array($tmAsesmen?->audit_history)) ? array_reverse($tmAsesmen->audit_history) : [],
                ],
            ],
            'task_form' => [
                'taskid' => (int) ($tm->taskid ?? 0),
                'taskid1' => $fmt($tm->taskid1),
                'taskid2' => $fmt($tm->taskid2),
                'taskid3' => $fmt($tm->taskid3),
                'taskid4' => $fmt($tm->taskid4),
                'taskid5' => $fmt($tm->taskid5),
                'taskid6' => $fmt($tm->taskid6),
                'taskid7' => $fmt($tm->taskid7),
                'keterangan' => (string) ($tm->keterangan ?? ''),
            ],
            'anchors' => [
                'resep_waktu' => $fmt($tmResepDokter?->waktu),
                'tgl_masuk' => $fmt($tmKunj?->tgl_masuk),
            ],
        ]);
    }

    /**
     * API JSON Cek List TaskId live dari server BPJS (antrean/getlisttask).
     */
    public function rajalCekListTaskIdBpjs(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->first();
        if (! $antrian) {
            return response()->json(['code' => 404, 'message' => 'Data antrian tidak ditemukan.', 'tasks' => []], 404);
        }

        try {
            $api = new AntrianController;
            $res = $api->taskid_antrean(new Request([
                'kodebooking' => $antrian->kodebooking,
            ]));

            $code = (int) ($res->metadata->code ?? 500);
            $message = (string) ($res->metadata->message ?? 'Tidak ada respons dari BPJS.');
            $tasks = [];

            if ($code === 200 && isset($res->response)) {
                $raw = json_decode(json_encode($res->response), true);
                $tasks = is_array($raw) ? array_values($raw) : [];
            }

            return response()->json([
                'code' => $code,
                'message' => $message,
                'tasks' => $tasks,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'code' => 500,
                'message' => $e->getMessage(),
                'tasks' => [],
            ]);
        }
    }

    /**
     * Halaman detail & proses Rekam Medis Rawat Jalan.
     */
    public function rajalEdit(string $kodebooking): Response
    {
        $pasiencount = (int) Cache::remember('pasien_total_count', 300, fn () => Pasien::count());

        $antrian = Antrian::with([
            'kunjungan.jaminans',
            'kunjungan.units',
            'kunjungan.dokters',
            'kunjungan.spriAsal',
            'kunjungan.suratKontrol',
            'kunjungan.penunjangOrders',
            'kunjungan.resepobat',
            'kunjungan.resepfarmasi',
            'pasien' => fn ($q) => $q->withCount('kunjungans'),
            'asesmenrajal',
            'spri',
            'layanans',
            'resepobat',
            'resepobatdetails',
            'resepfarmasi',
            'pic1:id,name',
        ])->withCount('layanans')->firstWhere('kodebooking', $kodebooking);

        abort_if(! $antrian, 404, 'Antrian tidak ditemukan.');

        $kunjungan = $antrian->kunjungan;
        $pasien = $antrian->pasien;
        $asesmen = $antrian->asesmenrajal;
        $sk = $kunjungan?->suratKontrol;
        $spri = $antrian->spri ?? $kunjungan?->spriAsal;

        $orgId = trim((string) (PengaturanSatuSehat::first()?->kode ?: (Pengaturan::first()?->idorganization ?? '')));
        $tglMasuk = $kunjungan?->tgl_masuk ?? $antrian->taskid3 ?? null;
        $tglPulang = $kunjungan?->tgl_pulang ?? $asesmen?->waktu_pulang ?? null;
        $classCode = match ((string) ($kunjungan?->jeniskunjungan ?? '')) {
            '5' => 'EMER',
            '6' => 'IMP',
            default => 'AMB',
        };
        $encounterId = (string) ($kunjungan?->idencounter ?? '');

        $cppts = [];
        if ($pasien) {
            $kunjunganHistory = Kunjungan::with([
                'units:kode,nama',
                'dokters:kode,nama',
                'jaminans:kode,nama',
            ])
                ->where('norm', $pasien->norm)
                ->orderByDesc('tgl_masuk')
                ->limit(25)
                ->get();

            $kunjunganIds = $kunjunganHistory
                ->pluck('id')
                ->map(fn ($id): string => (string) $id)
                ->all();

            $asesmenMap = collect();
            $resepObatMap = collect();
            $resepObatDetailMap = collect();
            $resepFarmasiMap = collect();
            $resepFarmasiDetailMap = collect();

            if (! empty($kunjunganIds)) {
                $asesmenMap = AsesmenRajal::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item): string => (string) $item->kunjungan_id);
                $resepObatMap = ResepObat::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item): string => (string) $item->kunjungan_id);
                $resepObatDetailMap = ResepObatDetail::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->groupBy(fn ($item): string => (string) $item->kunjungan_id);
                $resepFarmasiMap = ResepFarmasi::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->keyBy(fn ($item): string => (string) $item->kunjungan_id);
                $resepFarmasiDetailMap = ResepFarmasiDetail::whereIn('kunjungan_id', $kunjunganIds)
                    ->get()
                    ->groupBy(fn ($item): string => (string) $item->kunjungan_id);
            }

            $formatResepDetail = static fn ($item): array => [
                'id' => (int) $item->id,
                'nama' => (string) ($item->nama ?? '-'),
                'jumlah' => $item->jumlah,
                'frekuensi' => $item->frekuensi ?: null,
                'waktu' => $item->waktu ?: null,
                'keterangan' => $item->keterangan ?: null,
            ];

            $cppts = $kunjunganHistory
                ->map(function (Kunjungan $k) use (
                    $kunjungan,
                    $asesmenMap,
                    $resepObatMap,
                    $resepObatDetailMap,
                    $resepFarmasiMap,
                    $resepFarmasiDetailMap,
                    $formatResepDetail
                ): array {
                    $key = (string) $k->id;
                    $a = $asesmenMap->get($key);
                    $ro = $resepObatMap->get($key);
                    $roDetails = $resepObatDetailMap->get($key, collect());
                    $rf = $resepFarmasiMap->get($key);
                    $rfDetails = $resepFarmasiDetailMap->get($key, collect());

                    return [
                        'id' => $k->id,
                        'kode' => $k->kode,
                        'counter' => $k->counter,
                        'is_current' => $kunjungan && $k->id === $kunjungan->id,
                        'status' => (int) ($k->status ?? 0),
                        'tgl_masuk' => $k->tgl_masuk ? Carbon::parse($k->tgl_masuk)->format('d/m/Y H:i') : '-',
                        'unit' => $k->units?->nama ?? $k->unit ?? '-',
                        'dokter' => $k->dokters?->nama ?? $k->dokter ?? '-',
                        'jaminan' => $k->jaminans?->nama ?? $k->jaminan ?? '-',
                        'sep' => $k->sep ?: null,
                        'diagnosa_awal' => $k->diagnosa_awal ?: null,
                        // Perawat
                        'keluhan_utama' => $a?->keluhan_utama ?: null,
                        'riwayat_pengobatan' => $a?->riwayat_pengobatan ?: null,
                        'riwayat_penyakit' => $a?->riwayat_penyakit ?: null,
                        'riwayat_alergi' => $a?->riwayat_alergi ?: null,
                        'denyut_jantung' => $a?->denyut_jantung ?: null,
                        'pernapasan' => $a?->pernapasan ?: null,
                        'sistole' => $a?->sistole ?: null,
                        'distole' => $a?->distole ?: null,
                        'suhu' => $a?->suhu ?: null,
                        'berat_badan' => $a?->berat_badan ?: null,
                        'tinggi_badan' => $a?->tinggi_badan ?: null,
                        'bsa' => $a?->bsa ?: null,
                        'tingkat_kesadaran' => $a?->tingkat_kesadaran ?: null,
                        'pemeriksaan_fisik_perawat' => $a?->pemeriksaan_fisik_perawat ?: null,
                        'diagnosa_keperawatan' => $a?->diagnosa_keperawatan ?: null,
                        'rencana_keperawatan' => $a?->rencana_keperawatan ?: null,
                        'tindakan_keperawatan' => $a?->tindakan_keperawatan ?: null,
                        'evaluasi_keperawatan' => $a?->evaluasi_keperawatan ?: null,
                        'pic_perawat' => $a?->pic_perawat ?: null,
                        'waktu_asesmen_perawat' => $a?->waktu_asesmen_perawat ?: null,
                        // Dokter
                        'pemeriksaan_fisik_dokter' => $a?->pemeriksaan_fisik_dokter ?: null,
                        'diagnosa' => $a?->diagnosa ?: null,
                        'icd1' => $a?->icd1 ?: null,
                        'icd2' => $a?->icd2 ?: null,
                        'icd9' => $a?->icd9 ?: null,
                        'diagnosa_dokter' => $a?->diagnosa_dokter ?: null,
                        'rencana_medis' => $a?->rencana_medis ?: null,
                        'tindakan_medis' => $a?->tindakan_medis ?: null,
                        'instruksi_medis' => $a?->instruksi_medis ?: null,
                        'pic_dokter' => $a?->pic_dokter ?: null,
                        'waktu_asesmen_dokter' => $a?->waktu_asesmen_dokter ?: null,
                        'resep_obat_kode' => $ro?->kode ?: null,
                        'resep_obat_details' => $roDetails->map($formatResepDetail)->values()->all(),
                        // Penunjang
                        'pemeriksaan_lab' => $a?->pemeriksaan_lab ?: null,
                        'pemeriksaan_rad' => $a?->pemeriksaan_rad ?: null,
                        'pemeriksaan_penunjang' => $a?->pemeriksaan_penunjang ?: null,
                        // Farmasi
                        'resep_farmasi_kode' => $rf?->kode ?: ($ro?->kode ?: null),
                        'resep_farmasi_details' => $rfDetails->map($formatResepDetail)->values()->all(),
                    ];
                })
                ->values()
                ->all();
        }

        $episodeLayanans = $kunjungan
            ? $this->serializeEpisodeLayanans($kunjungan)
            : $antrian->layanans->map(fn ($l) => [
                'id' => $l->id,
                'kode' => $l->kode ?? null,
                'nama' => $l->nama,
                'klasifikasi' => $l->klasifikasi ?? null,
                'tarif' => (float) ($l->harga ?? 0),
                'jumlah' => (int) ($l->jumlah ?? 1),
                'subtotal' => (float) ($l->subtotal ?? ((float) ($l->harga ?? 0) * (int) ($l->jumlah ?? 1))),
                'pic' => $l->pic ?? null,
            ])->values()->all();

        $resepHeader = $antrian->resepobat ?? $kunjungan?->resepobat;
        $resepFarmasi = $antrian->resepfarmasi ?? $kunjungan?->resepfarmasi;

        $splitSemi = static function (?string $val): array {
            if ($val === null || trim($val) === '') {
                return [];
            }

            return array_values(array_filter(array_map('trim', explode(';', $val)), fn ($s) => $s !== ''));
        };

        $surkonStatus = 'belum';
        $surkonLabel = 'Surkon';
        if ($sk) {
            if (method_exists($sk, 'isDibuat') && $sk->isDibuat()) {
                $surkonStatus = 'dibuat';
                $surkonLabel = 'Surkon';
            } elseif (method_exists($sk, 'isTidakKontrol') && $sk->isTidakKontrol()) {
                $surkonStatus = 'tidak_kontrol';
                $surkonLabel = 'Tidak Kontrol';
            }
        }

        $umur = null;
        if ($pasien?->tgl_lahir) {
            try {
                $umur = Carbon::parse($pasien->tgl_lahir)->age;
            } catch (\Throwable $e) {
                $umur = null;
            }
        }

        $provinsis = Cache::remember('wilayah:provinsis', 3600, fn () => Provinsi::orderBy('name')->get(['code', 'name'])
            ->map(fn ($p) => ['code' => (string) $p->code, 'name' => (string) $p->name])
            ->values()
            ->all());

        $regAdmin = $pasien
            ? PatientController::resolveAdministrativeCodes(
                $pasien->provinsi_id,
                $pasien->kabupaten_id,
                $pasien->kecamatan_id,
                $pasien->desa_id
            )
            : ['province' => '', 'city' => '', 'district' => '', 'village' => ''];

        $regNik = (string) ($pasien?->nik ?? $antrian->nik ?? '');
        $nikDigits = preg_replace('/\D/', '', $regNik) ?? '';
        $regProv = (string) ($regAdmin['province'] ?? '');
        $regCity = (string) ($regAdmin['city'] ?? '');
        $regDist = (string) ($regAdmin['district'] ?? '');
        $regVill = (string) ($regAdmin['village'] ?? '');

        if ($regProv === '' && strlen($nikDigits) >= 2) {
            $nikProv = substr($nikDigits, 0, 2);
            if (Provinsi::where('code', $nikProv)->exists()) {
                $regProv = $nikProv;
            }
        }
        if ($regCity === '' && strlen($nikDigits) >= 4) {
            $nikCity = substr($nikDigits, 0, 4);
            if (Kabupaten::where('code', $nikCity)->exists()) {
                $regCity = $nikCity;
            }
        }
        if ($regDist === '' && strlen($nikDigits) >= 6) {
            $nikDist = substr($nikDigits, 0, 6);
            if (Kecamatan::where('code', $nikDist)->exists()) {
                $regDist = $nikDist;
            }
        }

        return Inertia::render('rekammedis/RekamMedisRajalEdit', [
            'pasiencount' => $pasiencount,
            'antrian' => [
                'id' => $antrian->id,
                'kodebooking' => $antrian->kodebooking,
                'nomorantrean' => $antrian->nomorantrean,
                'angkaantrean' => $antrian->angkaantrean,
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'method' => $antrian->method,
                'norm' => $antrian->norm,
                'nama' => $antrian->nama,
                'nik' => $antrian->nik,
                'nomorkartu' => $antrian->nomorkartu,
                'nohp' => $antrian->nohp,
                'jenispasien' => $antrian->jenispasien,
                'jeniskunjungan' => $antrian->jeniskunjungan,
                'nomorreferensi' => $antrian->nomorreferensi,
                'nomorrujukan' => $antrian->nomorrujukan,
                'nomorsuratkontrol' => $antrian->nomorsuratkontrol,
                'kodepoli' => $antrian->kodepoli,
                'namapoli' => $antrian->namapoli,
                'kodedokter' => $antrian->kodedokter,
                'namadokter' => $antrian->namadokter,
                'jampraktek' => $antrian->jampraktek,
                'status' => (int) ($antrian->status ?? 0),
                'taskid' => (int) $antrian->taskid,
                'sync_antrian' => (bool) $antrian->sync_antrian,
                'bridgingantrian' => (bool) $antrian->bridgingantrian,
                'keterangan' => $antrian->keterangan,
                'pic1_name' => $antrian->pic1?->name,
                'sep' => $antrian->sep ?: $kunjungan?->sep,
                'unit' => $kunjungan?->units?->nama ?? $antrian->namapoli ?? $antrian->kodepoli,
                'dokter' => $kunjungan?->dokters?->nama ?? $antrian->namadokter,
                'jaminan' => $kunjungan?->jaminans?->nama ?? $kunjungan?->jaminan,
                'layanans_count' => count($episodeLayanans),
            ],
            'pasien' => $pasien ? [
                'id' => $pasien->id,
                'norm' => $pasien->norm,
                'nama' => $pasien->nama,
                'nik' => $pasien->nik,
                'nomorkartu' => $pasien->nomorkartu,
                'nohp' => $pasien->nohp,
                'gender' => $pasien->gender,
                'tgl_lahir' => $pasien->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->format('d/m/Y') : null,
                'umur' => $umur,
                'tempat_lahir' => $pasien->tempat_lahir,
                'alamat' => $pasien->alamat,
                'hakkelas' => $pasien->hakkelas,
                'jenispeserta' => $pasien->jenispeserta,
                'idpatient' => $pasien->idpatient,
                'kunjungans_count' => (int) ($pasien->kunjungans_count ?? 0),
            ] : null,
            'kunjungan' => $kunjungan ? [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'counter' => $kunjungan->counter,
                'status' => (int) ($kunjungan->status ?? 0),
                'tgl_masuk' => $kunjungan->tgl_masuk ? Carbon::parse($kunjungan->tgl_masuk)->format('d/m/Y H:i') : null,
                'tgl_pulang' => $kunjungan->tgl_pulang ? Carbon::parse($kunjungan->tgl_pulang)->format('d/m/Y H:i') : null,
                'unit' => $kunjungan->units?->nama ?? $kunjungan->unit,
                'dokter' => $kunjungan->dokters?->nama ?? $kunjungan->dokter,
                'jaminan' => $kunjungan->jaminans?->nama ?? $kunjungan->jaminan,
                'cara_masuk' => $kunjungan->cara_masuk,
                'diagnosa_awal' => $kunjungan->diagnosa_awal,
                'sep' => $kunjungan->sep,
                'idencounter' => $kunjungan->idencounter,
            ] : null,
            'berkasBpjs' => [
                'sep' => $antrian->sep ?: $kunjungan?->sep,
                'nomorreferensi' => $antrian->nomorreferensi,
                'nomorrujukan' => $antrian->nomorrujukan,
                'surkon_status' => $surkonStatus,
                'surkon_label' => $surkonLabel,
                'no_surat_kontrol' => $sk?->no_surat_kontrol ?? $antrian->nomorsuratkontrol,
                'tgl_rencana_kontrol' => $sk?->tgl_rencana_kontrol ? Carbon::parse($sk->tgl_rencana_kontrol)->format('d/m/Y') : null,
                'alasan_tidak_kontrol' => $sk?->alasan_tidak_kontrol ?? null,
            ],
            'cppts' => $cppts,
            'layanans' => $episodeLayanans,
            'penunjangs' => ($kunjungan?->penunjangOrders ?? collect())->map(fn ($o) => [
                'id' => $o->id,
                'jenis' => $o->jenis ?? '-',
                'nama_pemeriksaan' => $o->nama_pemeriksaan ?? '-',
                'nilai_hasil' => $o->nilai_hasil ?? null,
                'interpretasi' => $o->interpretasi ?? null,
                'status' => $o->status ?? null,
                'created_at' => $o->created_at ? $o->created_at->format('d/m/Y H:i') : null,
            ])->values()->all(),
            'penunjangBerkas' => $this->serializePenunjangBerkas($antrian),
            'penunjangExpertise' => $this->serializePenunjangExpertise($antrian),
            'reseps' => $antrian->resepobatdetails->map(fn ($r) => [
                'id' => $r->id,
                'nama' => $r->nama,
                'jumlah' => $r->jumlah,
                'aturan_pakai' => trim(($r->frekuensi ?? '').' '.($r->waktu ?? '')),
                'keterangan' => $r->keterangan ?? null,
                'is_racikan' => (bool) ($r->is_racikan ?? false),
                'nama_racikan' => $r->nama_racikan ?? null,
            ])->values()->all(),
            'resepInfo' => $resepHeader ? [
                'kode' => $resepHeader->kode,
                'status' => (string) ($resepHeader->status ?? ''),
                'waktu' => $resepHeader->waktu ? Carbon::parse($resepHeader->waktu)->format('d/m/Y H:i') : null,
                'nama_apoteker' => $resepFarmasi?->nama_apoteker ?? null,
                'waktu_serah' => $resepFarmasi?->waktu_serah ? Carbon::parse($resepFarmasi->waktu_serah)->format('d/m/Y H:i') : null,
                'print_resep_url' => route('print.resep', $resepHeader->kode),
            ] : null,
            'spri' => $spri ? [
                'id' => $spri->id,
                'no_spri' => $spri->no_spri ?? $spri->kode ?? null,
                'diagnosa' => $spri->diagnosa ?? null,
                'tanggal' => $spri->tgl_rencana_kontrol ?? $spri->created_at?->format('d/m/Y'),
                'status' => $spri->status ?? 'Sudah',
            ] : null,
            'asesmen' => [
                'sudah_diisi' => (bool) ($asesmen?->status_asesmen_dokter || $asesmen?->waktu_asesmen_dokter),
                'status_asesmen_perawat' => $asesmen?->status_asesmen_perawat,
                'pic_perawat' => $asesmen?->pic_perawat,
                'waktu_asesmen_perawat' => $asesmen?->waktu_asesmen_perawat ? Carbon::parse($asesmen->waktu_asesmen_perawat)->format('d/m/Y H:i') : null,
                'status_asesmen_dokter' => $asesmen?->status_asesmen_dokter,
                'pic_dokter' => $asesmen?->pic_dokter,
                'waktu_asesmen_dokter' => $asesmen?->waktu_asesmen_dokter ? Carbon::parse($asesmen->waktu_asesmen_dokter)->format('d/m/Y H:i') : null,
                'sumber_data' => (string) ($asesmen?->sumber_data ?? ''),
                'pernah_berobat' => (string) ($asesmen?->pernah_berobat ?? ''),
                'keluhan_utama' => (string) ($asesmen?->keluhan_utama ?? ''),
                'keluhan_utama_snomed_code' => (string) ($asesmen?->keluhan_utama_snomed_code ?? ''),
                'keluhan_utama_snomed_term' => (string) ($asesmen?->keluhan_utama_snomed_term ?? ''),
                'keluhan_penyerta_snomed_code' => (string) ($asesmen?->keluhan_penyerta_snomed_code ?? ''),
                'keluhan_penyerta_snomed_term' => (string) ($asesmen?->keluhan_penyerta_snomed_term ?? ''),
                'keluhan_penyerta_snomed_items' => (function () use ($asesmen): array {
                    $items = is_array($asesmen?->keluhan_penyerta_snomed_items)
                        ? collect($asesmen->keluhan_penyerta_snomed_items)
                            ->map(fn ($item) => [
                                'code' => trim((string) ($item['code'] ?? '')),
                                'term' => trim((string) ($item['term'] ?? '')),
                            ])
                            ->filter(fn ($item) => $item['code'] !== '')
                            ->unique('code')
                            ->values()
                            ->all()
                        : [];

                    if (empty($items) && filled($asesmen?->keluhan_penyerta_snomed_code)) {
                        $items[] = [
                            'code' => trim((string) $asesmen->keluhan_penyerta_snomed_code),
                            'term' => trim((string) ($asesmen->keluhan_penyerta_snomed_term ?: $asesmen->keluhan_penyerta_snomed_code)),
                        ];
                    }

                    return $items;
                })(),
                'riwayat_perjalanan_penyakit' => (string) ($asesmen?->riwayat_perjalanan_penyakit ?? ''),
                'riwayat_alergi' => (string) ($asesmen?->riwayat_alergi ?? ''),
                'alergi_makanan' => (bool) ($asesmen?->alergi_makanan ?? false),
                'alergi_makanan_snomed_code' => (string) ($asesmen?->alergi_makanan_snomed_code ?? ''),
                'alergi_makanan_snomed_term' => (string) ($asesmen?->alergi_makanan_snomed_term ?? ''),
                'alergi_makanan_reaksi' => (string) ($asesmen?->alergi_makanan_reaksi ?? ''),
                'alergi_obat' => (bool) ($asesmen?->alergi_obat ?? false),
                'alergi_obat_snomed_code' => (string) ($asesmen?->alergi_obat_snomed_code ?? ''),
                'alergi_obat_snomed_term' => (string) ($asesmen?->alergi_obat_snomed_term ?? ''),
                'alergi_obat_reaksi' => (string) ($asesmen?->alergi_obat_reaksi ?? ''),
                'alergi_lingkungan' => (bool) ($asesmen?->alergi_lingkungan ?? false),
                'alergi_lingkungan_snomed_code' => (string) ($asesmen?->alergi_lingkungan_snomed_code ?? ''),
                'alergi_lingkungan_snomed_term' => (string) ($asesmen?->alergi_lingkungan_snomed_term ?? ''),
                'alergi_lingkungan_reaksi' => (string) ($asesmen?->alergi_lingkungan_reaksi ?? ''),
                'ada_riwayat_penyakit' => (bool) ($asesmen?->ada_riwayat_penyakit ?? false),
                'riwayat_penyakit' => (string) ($asesmen?->riwayat_penyakit ?? ''),
                'riwayat_penyakit_jenis' => (string) ($asesmen?->riwayat_penyakit_jenis ?? ''),
                'riwayat_penyakit_snomed_code' => (string) ($asesmen?->riwayat_penyakit_snomed_code ?? ''),
                'riwayat_penyakit_snomed_term' => (string) ($asesmen?->riwayat_penyakit_snomed_term ?? ''),
                'ada_riwayat_penyakit_keluarga' => (bool) ($asesmen?->ada_riwayat_penyakit_keluarga ?? false),
                'riwayat_penyakit_keluarga' => (string) ($asesmen?->riwayat_penyakit_keluarga ?? ''),
                'riwayat_penyakit_keluarga_hubungan' => (string) ($asesmen?->riwayat_penyakit_keluarga_hubungan ?? ''),
                'riwayat_penyakit_keluarga_snomed_code' => (string) ($asesmen?->riwayat_penyakit_keluarga_snomed_code ?? ''),
                'riwayat_penyakit_keluarga_snomed_term' => (string) ($asesmen?->riwayat_penyakit_keluarga_snomed_term ?? ''),
                'riwayat_pengobatan' => (string) ($asesmen?->riwayat_pengobatan ?? ''),
                'ada_status_psikologis' => (bool) ($asesmen?->ada_status_psikologis ?? false),
                'status_psikologi' => (string) ($asesmen?->status_psikologi ?? ''),
                'status_psikologi_snomed_code' => (string) ($asesmen?->status_psikologi_snomed_code ?? ''),
                'status_psikologi_snomed_term' => (string) ($asesmen?->status_psikologi_snomed_term ?? ''),
                'tujuan_perawatan_status' => (string) ($asesmen?->tujuan_perawatan_status ?? ''),
                'tujuan_perawatan_deskripsi' => (string) ($asesmen?->tujuan_perawatan_deskripsi ?? ''),
                'sistole' => (string) ($asesmen?->sistole ?? ''),
                'distole' => (string) ($asesmen?->distole ?? ''),
                'denyut_jantung' => (string) ($asesmen?->denyut_jantung ?? ''),
                'pernapasan' => (string) ($asesmen?->pernapasan ?? ''),
                'spo2' => (string) ($asesmen?->spo2 ?? ''),
                'suhu' => (string) ($asesmen?->suhu ?? ''),
                'berat_badan' => (string) ($asesmen?->berat_badan ?? ''),
                'tinggi_badan' => (string) ($asesmen?->tinggi_badan ?? ''),
                'bmi' => (string) ($asesmen?->bmi ?? ''),
                'tingkat_kesadaran' => (string) ($asesmen?->tingkat_kesadaran ?? ''),
                'pemeriksaan_fisik_dokter' => (string) ($asesmen?->pemeriksaan_fisik_dokter ?? ''),
                'diagnosa' => $splitSemi($asesmen?->diagnosa),
                'diagnosa_dokter' => (string) ($asesmen?->diagnosa_dokter ?? ''),
                'icd1' => (string) ($asesmen?->icd1 ?? ''),
                'icd2' => $splitSemi($asesmen?->icd2),
                'icd9' => $splitSemi($asesmen?->icd9),
                'rasional_klinis' => (string) ($asesmen?->rasional_klinis ?? ''),
                'prognosis' => (string) ($asesmen?->prognosis ?? ''),
                'rencana_medis' => (string) ($asesmen?->rencana_medis ?? ''),
                'rencana_keperawatan' => (string) ($asesmen?->rencana_keperawatan ?? ''),
                'tindakan_medis' => (string) ($asesmen?->tindakan_medis ?? ''),
                'instruksi_medis' => (string) ($asesmen?->instruksi_medis ?? ''),
                'instruksi_keperawatan' => (string) ($asesmen?->instruksi_keperawatan ?? ''),
                'ada_diet' => (bool) ($asesmen?->ada_diet ?? false),
                'diet_snomed_code' => (string) ($asesmen?->diet_snomed_code ?? ''),
                'diet_snomed_term' => (string) ($asesmen?->diet_snomed_term ?? ''),
                'diet_instruksi' => (string) ($asesmen?->diet_instruksi ?? ''),
                'ada_edukasi' => (bool) ($asesmen?->ada_edukasi ?? false),
                'edukasi_snomed_code' => (string) ($asesmen?->edukasi_snomed_code ?? ''),
                'edukasi_snomed_term' => (string) ($asesmen?->edukasi_snomed_term ?? ''),
                'edukasi' => (string) ($asesmen?->edukasi ?? ''),
                'ada_rencana_tindak_lanjut' => (bool) ($asesmen?->ada_rencana_tindak_lanjut ?? false),
                'jadwal_kontrol' => $asesmen?->jadwal_kontrol ? Carbon::parse($asesmen->jadwal_kontrol)->format('Y-m-d\TH:i') : '',
                'uraian_tindak_lanjut' => (string) ($asesmen?->uraian_tindak_lanjut ?? ''),
                'poli_tujuan_kontrol' => (string) ($asesmen?->poli_tujuan_kontrol ?? ''),
                'instruksi_tindak_lanjut' => (string) ($asesmen?->instruksi_tindak_lanjut ?? ''),
                'ada_rujukan_faskes' => (bool) ($asesmen?->ada_rujukan_faskes ?? false),
                'rujukan_jenis_faskes' => (string) ($asesmen?->rujukan_jenis_faskes ?? ''),
                'rujukan_snomed_code' => (string) ($asesmen?->rujukan_snomed_code ?? ''),
                'rujukan_snomed_term' => (string) ($asesmen?->rujukan_snomed_term ?? ''),
                'rujukan_uraian' => (string) ($asesmen?->rujukan_uraian ?? ''),
                'rujukan_instruksi' => (string) ($asesmen?->rujukan_instruksi ?? ''),
                'kondisi_saat_keluar' => (string) ($asesmen?->kondisi_saat_keluar ?? ''),
                'waktu_pulang' => $asesmen?->waktu_pulang ? Carbon::parse($asesmen->waktu_pulang)->format('Y-m-d\TH:i') : '',
                'cara_pulang' => (string) ($asesmen?->cara_pulang ?? ''),
                'keterangan_pulang' => (string) ($asesmen?->keterangan_pulang ?? ''),
                'auditor_name' => $asesmen?->auditor_name ?? null,
            ],
            'encounter' => [
                'organization_id' => $orgId,
                'encounter_id' => $encounterId,
                'class_code' => $classCode,
                'status' => $tglPulang ? 'finished' : ($encounterId !== '' ? 'in-progress' : 'arrived'),
                'patient_id' => (string) ($pasien?->idpatient ?? ''),
                'patient_name' => (string) ($pasien?->nama ?? $antrian->nama ?? ''),
                'practitioner_id' => (string) ($kunjungan?->dokters?->idpractitioner ?? ''),
                'practitioner_name' => (string) ($kunjungan?->dokters?->nama ?? $antrian->namadokter ?? ''),
                'location_id' => (string) ($kunjungan?->units?->idlocation ?? ''),
                'location_name' => (string) ($kunjungan?->units?->nama ?? $antrian->namapoli ?? ''),
                'period_start' => $tglMasuk ? Carbon::parse($tglMasuk)->format('Y-m-d\TH:i') : '',
                'period_end' => $tglPulang ? Carbon::parse($tglPulang)->format('Y-m-d\TH:i') : '',
            ],
            'provinsis' => $provinsis,
            'diagnosaOptions' => Cache::remember(
                'modal_dokter_rajal:diagnosas',
                300,
                fn () => DataDiagnosa::pluck('nama')->values()->all(),
            ),
            'regPatient' => [
                'nik' => $regNik,
                'nama' => (string) ($pasien?->nama ?? $antrian->nama ?? ''),
                'gender' => (string) ($pasien?->gender ?: 'L'),
                'tgl_lahir' => $pasien?->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->format('Y-m-d') : '',
                'alamat' => (string) ($pasien?->alamat ?? ''),
                'province_code' => $regProv,
                'city_code' => $regCity,
                'district_code' => $regDist,
                'village_code' => $regVill,
            ],
            'urls' => [
                'back' => route('rilt.rekammedis.rajal').'?tanggalperiksa='.urlencode((string) $antrian->tanggalperiksa),
                'print_nota' => route('print.notarajalf', $antrian->kodebooking),
                'print_asesmen_medis' => route('print.asesmen.medis.rajal', $antrian->kodebooking),
                'print_rm' => route('rekammedis.rajal.print', $antrian->kodebooking),
                'print_berkas_rajal' => route('print.berkas.rajal', $antrian->kodebooking),
                'livewire' => route('rekammedis.rajal.edit', $antrian->kodebooking),
            ],
        ]);
    }

    /**
     * Simpan perubahan Asesmen Rekam Medis Rajal (ICD-10, ICD-9, TTV, Anamnesa, Rencana, Encounter).
     */
    public function rajalSaveAsesmen(Request $request, string $kodebooking): RedirectResponse
    {
        $antrian = Antrian::with(['kunjungan.pasien', 'kunjungan.dokters', 'kunjungan.units'])->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;

        $data = $request->validate([
            'sumber_data' => ['nullable', 'string', 'max:255'],
            'pernah_berobat' => ['nullable', 'string', 'max:20'],
            'keluhan_utama' => ['nullable', 'string'],
            'keluhan_utama_snomed_code' => ['nullable', 'string', 'max:100'],
            'keluhan_utama_snomed_term' => ['nullable', 'string', 'max:255'],
            'keluhan_penyerta_snomed_code' => ['nullable', 'string', 'max:100'],
            'keluhan_penyerta_snomed_term' => ['nullable', 'string'],
            'keluhan_penyerta_snomed_items' => ['nullable', 'array'],
            'keluhan_penyerta_snomed_items.*.code' => ['nullable', 'string', 'max:100'],
            'keluhan_penyerta_snomed_items.*.term' => ['nullable', 'string', 'max:255'],
            'riwayat_perjalanan_penyakit' => ['nullable', 'string'],
            'riwayat_alergi' => ['nullable', 'string'],
            'alergi_makanan' => ['nullable', 'boolean'],
            'alergi_makanan_snomed_code' => ['nullable', 'string', 'max:100'],
            'alergi_makanan_snomed_term' => ['nullable', 'string', 'max:255'],
            'alergi_makanan_reaksi' => ['nullable', 'string', 'max:255'],
            'alergi_obat' => ['nullable', 'boolean'],
            'alergi_obat_snomed_code' => ['nullable', 'string', 'max:100'],
            'alergi_obat_snomed_term' => ['nullable', 'string', 'max:255'],
            'alergi_obat_reaksi' => ['nullable', 'string', 'max:255'],
            'alergi_lingkungan' => ['nullable', 'boolean'],
            'alergi_lingkungan_snomed_code' => ['nullable', 'string', 'max:100'],
            'alergi_lingkungan_snomed_term' => ['nullable', 'string', 'max:255'],
            'alergi_lingkungan_reaksi' => ['nullable', 'string', 'max:255'],
            'ada_riwayat_penyakit' => ['nullable', 'boolean'],
            'riwayat_penyakit' => ['nullable', 'string'],
            'riwayat_penyakit_jenis' => ['nullable', 'string', 'max:100'],
            'riwayat_penyakit_snomed_code' => ['nullable', 'string', 'max:100'],
            'riwayat_penyakit_snomed_term' => ['nullable', 'string', 'max:255'],
            'ada_riwayat_penyakit_keluarga' => ['nullable', 'boolean'],
            'riwayat_penyakit_keluarga' => ['nullable', 'string'],
            'riwayat_penyakit_keluarga_hubungan' => ['nullable', 'string', 'max:100'],
            'riwayat_penyakit_keluarga_snomed_code' => ['nullable', 'string', 'max:100'],
            'riwayat_penyakit_keluarga_snomed_term' => ['nullable', 'string', 'max:255'],
            'riwayat_pengobatan' => ['nullable', 'string'],
            'ada_status_psikologis' => ['nullable', 'boolean'],
            'status_psikologi' => ['nullable', 'string', 'max:255'],
            'status_psikologi_snomed_code' => ['nullable', 'string', 'max:100'],
            'status_psikologi_snomed_term' => ['nullable', 'string', 'max:255'],
            'tujuan_perawatan_status' => ['nullable', 'string', 'max:100'],
            'tujuan_perawatan_deskripsi' => ['nullable', 'string'],
            'sistole' => ['nullable', 'string', 'max:20'],
            'distole' => ['nullable', 'string', 'max:20'],
            'denyut_jantung' => ['nullable', 'string', 'max:20'],
            'pernapasan' => ['nullable', 'string', 'max:20'],
            'spo2' => ['nullable', 'string', 'max:20'],
            'suhu' => ['nullable', 'string', 'max:20'],
            'berat_badan' => ['nullable', 'string', 'max:20'],
            'tinggi_badan' => ['nullable', 'string', 'max:20'],
            'bmi' => ['nullable', 'string', 'max:20'],
            'tingkat_kesadaran' => ['nullable', 'string', 'max:100'],
            'pemeriksaan_fisik_dokter' => ['nullable', 'string'],
            'diagnosa' => ['nullable', 'array'],
            'diagnosa.*' => ['nullable', 'string'],
            'diagnosa_dokter' => ['nullable', 'string'],
            'icd1' => ['nullable', 'string', 'max:255'],
            'icd2' => ['nullable', 'array'],
            'icd9' => ['nullable', 'array'],
            'rasional_klinis' => ['nullable', 'string'],
            'prognosis' => ['nullable', 'string'],
            'rencana_medis' => ['nullable', 'string'],
            'rencana_keperawatan' => ['nullable', 'string'],
            'tindakan_medis' => ['nullable', 'string'],
            'instruksi_medis' => ['nullable', 'string'],
            'instruksi_keperawatan' => ['nullable', 'string'],
            'ada_diet' => ['nullable', 'boolean'],
            'diet_snomed_code' => ['nullable', 'string', 'max:100'],
            'diet_snomed_term' => ['nullable', 'string', 'max:255'],
            'diet_instruksi' => ['nullable', 'string'],
            'ada_edukasi' => ['nullable', 'boolean'],
            'edukasi_snomed_code' => ['nullable', 'string', 'max:100'],
            'edukasi_snomed_term' => ['nullable', 'string', 'max:255'],
            'edukasi' => ['nullable', 'string'],
            'ada_rencana_tindak_lanjut' => ['nullable', 'boolean'],
            'jadwal_kontrol' => ['nullable', 'date'],
            'uraian_tindak_lanjut' => ['nullable', 'string'],
            'poli_tujuan_kontrol' => ['nullable', 'string', 'max:255'],
            'instruksi_tindak_lanjut' => ['nullable', 'string'],
            'ada_rujukan_faskes' => ['nullable', 'boolean'],
            'rujukan_jenis_faskes' => ['nullable', 'string', 'max:100'],
            'rujukan_snomed_code' => ['nullable', 'string', 'max:100'],
            'rujukan_snomed_term' => ['nullable', 'string', 'max:255'],
            'rujukan_uraian' => ['nullable', 'string'],
            'rujukan_instruksi' => ['nullable', 'string'],
            'kondisi_saat_keluar' => ['nullable', 'string', 'max:255'],
            'waktu_pulang' => ['nullable', 'date'],
            'cara_pulang' => ['nullable', 'string', 'max:255'],
            'keterangan_pulang' => ['nullable', 'string'],
            'ss_patient_id' => ['nullable', 'string', 'max:100'],
            'ss_practitioner_id' => ['nullable', 'string', 'max:100'],
            'ss_location_id' => ['nullable', 'string', 'max:100'],
            'ss_period_start' => ['nullable', 'date'],
            'ss_period_end' => ['nullable', 'date'],
        ]);

        $diagnosaClean = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $data['diagnosa'] ?? []), fn ($v) => $v !== ''));
        $icd2Clean = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $data['icd2'] ?? []), fn ($v) => $v !== ''));
        $icd9Clean = array_values(array_filter(array_map(fn ($v) => trim((string) $v), $data['icd9'] ?? []), fn ($v) => $v !== ''));

        $penyertaItemsClean = collect($data['keluhan_penyerta_snomed_items'] ?? [])
            ->map(fn ($item) => [
                'code' => trim((string) ($item['code'] ?? '')),
                'term' => trim((string) ($item['term'] ?? '')),
            ])
            ->filter(fn ($item) => $item['code'] !== '')
            ->unique('code')
            ->values()
            ->all();

        if (empty($penyertaItemsClean) && filled($data['keluhan_penyerta_snomed_code'] ?? null)) {
            $penyertaCode = trim((string) $data['keluhan_penyerta_snomed_code']);
            $penyertaItemsClean[] = [
                'code' => $penyertaCode,
                'term' => trim((string) ($data['keluhan_penyerta_snomed_term'] ?: $penyertaCode)),
            ];
        }

        $penyertaCodeSynced = ! empty($penyertaItemsClean) ? $penyertaItemsClean[0]['code'] : null;
        $penyertaTermSynced = ! empty($penyertaItemsClean)
            ? collect($penyertaItemsClean)
                ->map(fn ($item) => $item['term'] !== '' ? $item['term'] : $item['code'])
                ->implode(', ')
            : null;

        $user = $request->user();
        $existing = AsesmenRajal::where('kodebooking', $antrian->kodebooking)
            ->where('antrian_id', (string) $antrian->id)
            ->first();

        $payload = [
            'sumber_data' => $data['sumber_data'] ?? null,
            'pernah_berobat' => $data['pernah_berobat'] ?? null,
            'keluhan_utama' => $data['keluhan_utama'] ?? null,
            'keluhan_utama_snomed_code' => $data['keluhan_utama_snomed_code'] ?: null,
            'keluhan_utama_snomed_term' => $data['keluhan_utama_snomed_term'] ?: null,
            'keluhan_penyerta_snomed_code' => $penyertaCodeSynced,
            'keluhan_penyerta_snomed_term' => $penyertaTermSynced,
            'keluhan_penyerta_snomed_items' => ! empty($penyertaItemsClean) ? $penyertaItemsClean : null,
            'riwayat_perjalanan_penyakit' => $data['riwayat_perjalanan_penyakit'] ?? null,
            'riwayat_alergi' => $data['riwayat_alergi'] ?? null,
            'alergi_makanan' => (bool) ($data['alergi_makanan'] ?? false),
            'alergi_makanan_snomed_code' => ! empty($data['alergi_makanan']) ? ($data['alergi_makanan_snomed_code'] ?: null) : null,
            'alergi_makanan_snomed_term' => ! empty($data['alergi_makanan']) ? ($data['alergi_makanan_snomed_term'] ?: null) : null,
            'alergi_makanan_reaksi' => ! empty($data['alergi_makanan']) ? ($data['alergi_makanan_reaksi'] ?: null) : null,
            'alergi_obat' => (bool) ($data['alergi_obat'] ?? false),
            'alergi_obat_snomed_code' => ! empty($data['alergi_obat']) ? ($data['alergi_obat_snomed_code'] ?: null) : null,
            'alergi_obat_snomed_term' => ! empty($data['alergi_obat']) ? ($data['alergi_obat_snomed_term'] ?: null) : null,
            'alergi_obat_reaksi' => ! empty($data['alergi_obat']) ? ($data['alergi_obat_reaksi'] ?: null) : null,
            'alergi_lingkungan' => (bool) ($data['alergi_lingkungan'] ?? false),
            'alergi_lingkungan_snomed_code' => ! empty($data['alergi_lingkungan']) ? ($data['alergi_lingkungan_snomed_code'] ?: null) : null,
            'alergi_lingkungan_snomed_term' => ! empty($data['alergi_lingkungan']) ? ($data['alergi_lingkungan_snomed_term'] ?: null) : null,
            'alergi_lingkungan_reaksi' => ! empty($data['alergi_lingkungan']) ? ($data['alergi_lingkungan_reaksi'] ?: null) : null,
            'ada_riwayat_penyakit' => (bool) ($data['ada_riwayat_penyakit'] ?? false),
            'riwayat_penyakit' => $data['riwayat_penyakit'] ?? null,
            'riwayat_penyakit_jenis' => ! empty($data['ada_riwayat_penyakit']) ? ($data['riwayat_penyakit_jenis'] ?: null) : null,
            'riwayat_penyakit_snomed_code' => ! empty($data['ada_riwayat_penyakit']) ? ($data['riwayat_penyakit_snomed_code'] ?: null) : null,
            'riwayat_penyakit_snomed_term' => ! empty($data['ada_riwayat_penyakit']) ? ($data['riwayat_penyakit_snomed_term'] ?: null) : null,
            'ada_riwayat_penyakit_keluarga' => (bool) ($data['ada_riwayat_penyakit_keluarga'] ?? false),
            'riwayat_penyakit_keluarga' => $data['riwayat_penyakit_keluarga'] ?? null,
            'riwayat_penyakit_keluarga_hubungan' => ! empty($data['ada_riwayat_penyakit_keluarga']) ? ($data['riwayat_penyakit_keluarga_hubungan'] ?: null) : null,
            'riwayat_penyakit_keluarga_snomed_code' => ! empty($data['ada_riwayat_penyakit_keluarga']) ? ($data['riwayat_penyakit_keluarga_snomed_code'] ?: null) : null,
            'riwayat_penyakit_keluarga_snomed_term' => ! empty($data['ada_riwayat_penyakit_keluarga']) ? ($data['riwayat_penyakit_keluarga_snomed_term'] ?: null) : null,
            'riwayat_pengobatan' => $data['riwayat_pengobatan'] ?? null,
            'ada_status_psikologis' => (bool) ($data['ada_status_psikologis'] ?? false),
            'status_psikologi' => ! empty($data['ada_status_psikologis']) ? ($data['status_psikologi'] ?: null) : null,
            'status_psikologi_snomed_code' => ! empty($data['ada_status_psikologis']) ? ($data['status_psikologi_snomed_code'] ?: null) : null,
            'status_psikologi_snomed_term' => ! empty($data['ada_status_psikologis']) ? ($data['status_psikologi_snomed_term'] ?: null) : null,
            'tujuan_perawatan_status' => $data['tujuan_perawatan_status'] ?? null,
            'tujuan_perawatan_deskripsi' => $data['tujuan_perawatan_deskripsi'] ?? null,
            'sistole' => $data['sistole'] ?? null,
            'distole' => $data['distole'] ?? null,
            'denyut_jantung' => $data['denyut_jantung'] ?? null,
            'pernapasan' => $data['pernapasan'] ?? null,
            'spo2' => isset($data['spo2']) && $data['spo2'] !== '' ? (float) $data['spo2'] : null,
            'suhu' => $data['suhu'] ?? null,
            'berat_badan' => $data['berat_badan'] ?? null,
            'tinggi_badan' => $data['tinggi_badan'] ?? null,
            'bmi' => $data['bmi'] ?? null,
            'tingkat_kesadaran' => $data['tingkat_kesadaran'] ?? null,
            'pemeriksaan_fisik_dokter' => $data['pemeriksaan_fisik_dokter'] ?? null,
            'diagnosa' => array_key_exists('diagnosa', $data) ? (! empty($diagnosaClean) ? implode(';', $diagnosaClean) : null) : $existing?->diagnosa,
            'diagnosa_dokter' => $data['diagnosa_dokter'] ?? null,
            'icd1' => isset($data['icd1']) && trim($data['icd1']) !== '' ? trim($data['icd1']) : null,
            'icd2' => ! empty($icd2Clean) ? implode(';', $icd2Clean) : null,
            'icd9' => ! empty($icd9Clean) ? implode(';', $icd9Clean) : null,
            'rasional_klinis' => $data['rasional_klinis'] ?? null,
            'prognosis' => $data['prognosis'] ?? null,
            'rencana_medis' => $data['rencana_medis'] ?? null,
            'rencana_keperawatan' => $data['rencana_keperawatan'] ?? null,
            'tindakan_medis' => $data['tindakan_medis'] ?? null,
            'instruksi_medis' => $data['instruksi_medis'] ?? null,
            'instruksi_keperawatan' => $data['instruksi_keperawatan'] ?? null,
            'ada_diet' => (bool) ($data['ada_diet'] ?? false),
            'diet_snomed_code' => ! empty($data['ada_diet']) ? ($data['diet_snomed_code'] ?: null) : null,
            'diet_snomed_term' => ! empty($data['ada_diet']) ? ($data['diet_snomed_term'] ?: null) : null,
            'diet_instruksi' => ! empty($data['ada_diet']) ? ($data['diet_instruksi'] ?? null) : null,
            'ada_edukasi' => (bool) ($data['ada_edukasi'] ?? false),
            'edukasi_snomed_code' => ! empty($data['ada_edukasi']) ? ($data['edukasi_snomed_code'] ?: null) : null,
            'edukasi_snomed_term' => ! empty($data['ada_edukasi']) ? ($data['edukasi_snomed_term'] ?: null) : null,
            'edukasi' => ! empty($data['ada_edukasi']) ? ($data['edukasi'] ?? null) : null,
            'ada_rencana_tindak_lanjut' => (bool) ($data['ada_rencana_tindak_lanjut'] ?? false),
            'jadwal_kontrol' => ! empty($data['ada_rencana_tindak_lanjut']) && ! empty($data['jadwal_kontrol']) ? Carbon::parse($data['jadwal_kontrol']) : null,
            'uraian_tindak_lanjut' => ! empty($data['ada_rencana_tindak_lanjut']) ? ($data['uraian_tindak_lanjut'] ?? null) : null,
            'poli_tujuan_kontrol' => ! empty($data['ada_rencana_tindak_lanjut']) ? ($data['poli_tujuan_kontrol'] ?? null) : null,
            'instruksi_tindak_lanjut' => ! empty($data['ada_rencana_tindak_lanjut']) ? ($data['instruksi_tindak_lanjut'] ?? null) : null,
            'ada_rujukan_faskes' => (bool) ($data['ada_rujukan_faskes'] ?? false),
            'rujukan_jenis_faskes' => ! empty($data['ada_rujukan_faskes']) ? ($data['rujukan_jenis_faskes'] ?? null) : null,
            'rujukan_snomed_code' => ! empty($data['ada_rujukan_faskes']) ? ($data['rujukan_snomed_code'] ?: null) : null,
            'rujukan_snomed_term' => ! empty($data['ada_rujukan_faskes']) ? ($data['rujukan_snomed_term'] ?: null) : null,
            'rujukan_uraian' => ! empty($data['ada_rujukan_faskes']) ? ($data['rujukan_uraian'] ?? null) : null,
            'rujukan_instruksi' => ! empty($data['ada_rujukan_faskes']) ? ($data['rujukan_instruksi'] ?? null) : null,
            'kondisi_saat_keluar' => $data['kondisi_saat_keluar'] ?? null,
            'waktu_pulang' => ! empty($data['waktu_pulang']) ? Carbon::parse($data['waktu_pulang']) : null,
            'cara_pulang' => $data['cara_pulang'] ?? null,
            'keterangan_pulang' => $data['keterangan_pulang'] ?? null,
        ];

        $isAuditor = AsesmenRajal::isAuditorEdit($user, $existing, 'dokter');
        if ($isAuditor) {
            $changed = [];
            $stringifyAuditValue = static fn (mixed $val): string => is_array($val)
                ? (json_encode($val, JSON_UNESCAPED_UNICODE) ?: '')
                : (string) ($val ?? '');

            foreach ($payload as $k => $v) {
                if (! $existing || $stringifyAuditValue($existing->{$k} ?? null) !== $stringifyAuditValue($v)) {
                    $changed[] = $k;
                }
            }
            $payload['auditor_id'] = $user?->id;
            $payload['auditor_name'] = $user?->name;
            $payload['audited_at'] = now();
            $payload['audit_history'] = AsesmenRajal::buildNextAuditHistory($existing, $user, 'dokter', $changed);
        } else {
            $payload['status_asesmen_dokter'] = $existing?->status_asesmen_dokter ?: 'Sudah';
            $payload['waktu_asesmen_dokter'] = $existing?->waktu_asesmen_dokter ?: now();
            $payload['pic_dokter'] = $existing?->pic_dokter ?: ($user?->name ?? 'Dokter');
            $payload['user_dokter'] = $existing?->user_dokter ?: (string) ($user?->id ?? '');
        }

        if ($existing) {
            $existing->update($payload);
        } else {
            $pasien = $kunjungan?->pasien;
            AsesmenRajal::create(array_merge($payload, [
                'kunjungan_id' => (string) ($kunjungan?->id ?? ''),
                'kodekunjungan' => (string) ($kunjungan?->kode ?? ''),
                'antrian_id' => (string) $antrian->id,
                'kodebooking' => (string) $antrian->kodebooking,
                'counter' => (string) ($kunjungan?->counter ?? 1),
                'norm' => (string) ($antrian->norm ?? ''),
                'nama' => (string) ($antrian->nama ?? ''),
                'tgl_lahir' => $pasien?->tgl_lahir ? Carbon::parse($pasien->tgl_lahir)->format('Y-m-d') : '',
                'gender' => (string) ($pasien?->gender ?? ''),
            ]));
        }

        if (! empty($diagnosaClean)) {
            $hasNewDiagnosa = false;
            foreach ($diagnosaClean as $diag) {
                $record = DataDiagnosa::updateOrCreate(['nama' => $diag]);
                if ($record->wasRecentlyCreated) {
                    $hasNewDiagnosa = true;
                }
            }
            if ($hasNewDiagnosa) {
                Cache::forget('modal_dokter_rajal:diagnosas');
            }
        }

        if ($kunjungan) {
            if ($kunjungan->pasien && ! empty($data['ss_patient_id'])) {
                $kunjungan->pasien->update(['idpatient' => trim($data['ss_patient_id'])]);
            }
            if ($kunjungan->dokters && ! empty($data['ss_practitioner_id'])) {
                $kunjungan->dokters->update(['idpractitioner' => trim($data['ss_practitioner_id'])]);
            }
            if ($kunjungan->units && ! empty($data['ss_location_id'])) {
                $kunjungan->units->update(['idlocation' => trim($data['ss_location_id'])]);
            }
            $kunjUpdates = [];
            if (! empty($data['ss_period_start'])) {
                $kunjUpdates['tgl_masuk'] = Carbon::parse($data['ss_period_start']);
            }
            if (! empty($data['ss_period_end'])) {
                $kunjUpdates['tgl_pulang'] = Carbon::parse($data['ss_period_end']);
            }
            if ($kunjUpdates !== []) {
                $kunjungan->update($kunjUpdates);
            }
        }

        return back()->with('success', 'Asesmen Rekam Medis Rajal berhasil disimpan.');
    }

    /**
     * Sync Patient IHS Number dari SatuSehat berdasarkan NIK pasien.
     */
    public function rajalSyncPatientIhs(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan.pasien', 'pasien')->where('kodebooking', $kodebooking)->first();
        $pasien = $antrian?->kunjungan?->pasien ?? $antrian?->pasien;

        if (! $pasien || empty($pasien->nik)) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pasien tidak ditemukan atau pasien belum memiliki NIK.',
            ], 422);
        }

        try {
            $api = new PatientController;
            $res = $api->get_patient_id(new Request(['nik' => $pasien->nik]));

            if (($res->metadata->code ?? null) == 200) {
                $pasien->refresh();

                return response()->json([
                    'ok' => true,
                    'patient_id' => (string) ($pasien->idpatient ?? ''),
                    'message' => 'Patient IHS Number berhasil disinkronkan.',
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => (string) ($res->metadata->message ?? 'Patient tidak ditemukan di SatuSehat.'),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal sync Patient IHS: '.$th->getMessage(),
            ], 500);
        }
    }

    /**
     * Ambil daftar wilayah bertingkat untuk form pendaftaran Patient SatuSehat.
     */
    public function rajalWilayah(Request $request): JsonResponse
    {
        $type = (string) $request->query('type', '');
        $parent = (string) $request->query('parent', '');

        $items = match ($type) {
            'city' => $parent !== '' ? Kabupaten::where('province_code', $parent)->orderBy('name')->get(['code', 'name']) : collect(),
            'district' => $parent !== '' ? Kecamatan::where('city_code', $parent)->orderBy('name')->get(['code', 'name']) : collect(),
            'village' => $parent !== '' ? Kelurahan::where('district_code', $parent)->orderBy('name')->get(['code', 'name']) : collect(),
            default => collect(),
        };

        return response()->json(
            $items->map(fn ($r) => ['code' => (string) $r->code, 'name' => (string) $r->name])->values()->all()
        );
    }

    /**
     * Daftarkan (Create) Patient baru ke SatuSehat dari halaman RM Rajal Edit.
     */
    public function rajalRegisterPatientSatusehat(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan.pasien', 'pasien')->where('kodebooking', $kodebooking)->first();
        $pasien = $antrian?->kunjungan?->pasien ?? $antrian?->pasien;

        if (! $pasien) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pasien tidak ditemukan.',
            ], 422);
        }

        $data = $request->validate([
            'nik' => ['required', 'string', 'max:30'],
            'nama' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'tgl_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:500'],
            'province_code' => ['required', 'string', 'max:20'],
            'city_code' => ['required', 'string', 'max:20'],
            'district_code' => ['required', 'string', 'max:20'],
            'village_code' => ['required', 'string', 'max:20'],
        ], [
            'nik.required' => 'NIK pasien wajib diisi.',
            'nama.required' => 'Nama pasien wajib diisi.',
            'tgl_lahir.required' => 'Tanggal lahir pasien wajib diisi.',
            'alamat.required' => 'Alamat pasien wajib diisi.',
            'province_code.required' => 'Provinsi pasien wajib dipilih.',
            'city_code.required' => 'Kabupaten/Kota pasien wajib dipilih.',
            'district_code.required' => 'Kecamatan pasien wajib dipilih.',
            'village_code.required' => 'Kelurahan/Desa pasien wajib dipilih.',
        ]);

        try {
            $cityName = Kabupaten::where('code', $data['city_code'])->value('name') ?: $data['city_code'];

            $pasien->update([
                'nik' => trim($data['nik']),
                'nama' => trim($data['nama']),
                'gender' => $data['gender'],
                'tgl_lahir' => Carbon::parse($data['tgl_lahir'])->format('Y-m-d'),
                'alamat' => trim($data['alamat']),
                'provinsi_id' => $data['province_code'],
                'kabupaten_id' => $data['city_code'],
                'kecamatan_id' => $data['district_code'],
                'desa_id' => $data['village_code'],
            ]);

            $payloadRequest = new Request([
                'norm' => $pasien->norm,
                'nik' => trim($data['nik']),
                'nama' => trim($data['nama']),
                'gender' => $data['gender'],
                'tgl_lahir' => Carbon::parse($data['tgl_lahir'])->format('Y-m-d'),
                'alamat' => trim($data['alamat']),
                'city_name' => $cityName,
                'province_code' => $data['province_code'],
                'city_code' => $data['city_code'],
                'district_code' => $data['district_code'],
                'village_code' => $data['village_code'],
                'marital_status' => 'U',
                'multiple_birth' => 0,
                'deceased' => false,
            ]);

            $api = new PatientController;
            $res = $api->patient_create($payloadRequest);

            if (($res->metadata->code ?? null) == 200) {
                $newId = (string) ($res->response->id ?? $res->response->data->patient_id ?? '');
                if ($newId !== '') {
                    $pasien->update(['idpatient' => $newId]);
                }
                activity('Daftar Patient SatuSehat')
                    ->log(($request->user()?->name ?? 'System').' mendaftarkan pasien RM '.$pasien->norm.' ke SatuSehat');

                return response()->json([
                    'ok' => true,
                    'patient_id' => $newId,
                    'message' => "Pasien {$pasien->nama} berhasil didaftarkan ke SatuSehat".($newId !== '' ? " ({$newId})." : '.'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => (string) ($res->metadata->message ?? 'Gagal mendaftarkan pasien ke SatuSehat.'),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'ok' => false,
                'message' => 'Terjadi kesalahan saat mendaftarkan pasien: '.$th->getMessage(),
            ], 500);
        }
    }

    /**
     * Kirim Bundle Rawat Jalan ke SatuSehat.
     */
    public function rajalKirimBundleSatusehat(Request $request, string $kodebooking): RedirectResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;

        if (! $kunjungan) {
            return back()->with('error', 'Data kunjungan pasien tidak ditemukan.');
        }

        try {
            $service = new SatusehatRajalBundleService;
            $result = $service->sendBundle($kunjungan->fresh());

            if ($result['ok']) {
                return back()->with('success', $result['message']);
            }

            return back()->with('error', $result['message']);
        } catch (\Throwable $th) {
            return back()->with('error', 'Gagal mengirim Bundle SatuSehat: '.$th->getMessage());
        }
    }

    /**
     * Cari referensi prosedur ICD-9 dari VClaim BPJS.
     */
    public function rajalCariIcd9(Request $request, string $kodebooking): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        if (mb_strlen($keyword) < 3) {
            return response()->json([
                'results' => [],
                'error' => 'Masukkan minimal 3 huruf atau kode untuk mencari prosedur ICD-9.',
            ]);
        }

        try {
            $api = new VclaimController;
            $res = $api->ref_procedure(new Request(['procedure' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                $results = collect($res->response->procedure ?? [])->map(fn ($p) => [
                    'kode' => (string) ($p->kode ?? ''),
                    'nama' => (string) ($p->nama ?? ''),
                ])->values()->all();

                return response()->json([
                    'results' => $results,
                    'error' => empty($results) ? 'Prosedur ICD-9 tidak ditemukan.' : null,
                ]);
            }

            return response()->json([
                'results' => [],
                'error' => (string) ($res->metadata->message ?? 'Pencarian prosedur ICD-9 gagal.'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'results' => [],
                'error' => 'Pencarian prosedur ICD-9 gagal: '.$th->getMessage(),
            ]);
        }
    }

    /**
     * Cari referensi diagnosa ICD-10 dari VClaim BPJS.
     */
    public function rajalCariIcd10(Request $request, string $kodebooking): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        if (mb_strlen($keyword) < 3) {
            return response()->json([
                'results' => [],
                'error' => 'Masukkan minimal 3 huruf atau kode untuk mencari diagnosa ICD-10.',
            ]);
        }

        try {
            $api = new VclaimController;
            $res = $api->ref_diagnosa(new Request(['diagnosa' => $keyword]));
            if (($res->metadata->code ?? null) == 200) {
                $results = collect($res->response->diagnosa ?? [])->map(fn ($d) => [
                    'kode' => (string) ($d->kode ?? ''),
                    'nama' => (string) ($d->nama ?? ''),
                ])->values()->all();

                return response()->json([
                    'results' => $results,
                    'error' => empty($results) ? 'Diagnosa ICD-10 tidak ditemukan.' : null,
                ]);
            }

            return response()->json([
                'results' => [],
                'error' => (string) ($res->metadata->message ?? 'Pencarian diagnosa ICD-10 gagal.'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'results' => [],
                'error' => 'Pencarian diagnosa ICD-10 gagal: '.$th->getMessage(),
            ]);
        }
    }

    /**
     * Cari terminologi SNOMED CT atau KFA menggunakan TerminologiService.
     */
    public function rajalCariTerminologi(Request $request, string $kodebooking): JsonResponse
    {
        $type = strtolower(trim((string) $request->query('type', 'snomed')));
        if (! in_array($type, ['snomed', 'kfa'], true)) {
            $type = 'snomed';
        }
        $keyword = trim((string) $request->query('q', ''));
        if (mb_strlen($keyword) < 3) {
            return response()->json([
                'results' => [],
                'error' => 'Masukkan minimal 3 huruf untuk mencari '.$type.'.',
            ]);
        }

        try {
            $service = app(TerminologiService::class);
            $query = $type === 'kfa'
                ? ['q' => $keyword, 'source' => 'all', 'product_type' => 'farmasi', 'page' => 1, 'size' => 25]
                : ['q' => $keyword, 'source' => 'all', 'domain' => (string) $request->query('domain', 'all'), 'count' => 25, 'offset' => 0];

            $res = $service->search($type, $query);
            if (! ($res['ok'] ?? false)) {
                return response()->json([
                    'results' => [],
                    'error' => (string) ($res['message'] ?? 'Gagal mengambil data terminologi.'),
                ]);
            }

            $items = $service->extractItems($res['data']);
            $results = array_values(array_map(static function (array $row) use ($type): array {
                if ($type === 'kfa') {
                    return [
                        'code' => (string) ($row['kfa_code'] ?? $row['code'] ?? ''),
                        'term' => (string) ($row['name'] ?? $row['display'] ?? ''),
                        'term_id' => (string) ($row['name'] ?? $row['display'] ?? ''),
                        'tag' => (string) ($row['dosage_form']['name'] ?? 'KFA'),
                    ];
                }

                return [
                    'code' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                    'term' => (string) ($row['display'] ?? $row['term'] ?? $row['fsn'] ?? ''),
                    'term_id' => (string) ($row['display_id'] ?? $row['term_id'] ?? ''),
                    'tag' => (string) ($row['semantic_tag'] ?? $row['domain'] ?? '-'),
                ];
            }, $items));

            return response()->json([
                'results' => $results,
                'error' => empty($results) ? 'Data terminologi tidak ditemukan.' : null,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'results' => [],
                'error' => 'Gagal mencari terminologi: '.$th->getMessage(),
            ]);
        }
    }

    /**
     * Simpan perubahan TaskId antrian Rawat Jalan.
     */
    public function rajalSaveTaskId(Request $request, string $kodebooking): RedirectResponse
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->firstOrFail();

        $data = $request->validate([
            'taskid' => ['required', 'integer', 'in:0,1,2,3,4,5,6,7,99'],
            'taskid1' => ['nullable', 'date'],
            'taskid2' => ['nullable', 'date'],
            'taskid3' => ['nullable', 'date'],
            'taskid4' => ['nullable', 'date'],
            'taskid5' => ['nullable', 'date'],
            'taskid6' => ['nullable', 'date'],
            'taskid7' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'sync_after' => ['nullable', 'boolean'],
        ]);

        $antrian->taskid = (int) $data['taskid'];
        foreach ([1, 2, 3, 4, 5, 6, 7] as $num) {
            $field = 'taskid'.$num;
            $antrian->{$field} = ! empty($data[$field]) ? Carbon::parse($data[$field]) : null;
        }
        $antrian->keterangan = $data['keterangan'] ?: null;
        $antrian->user5 = $request->user()->id;
        $antrian->save();

        if (! empty($data['sync_after'])) {
            return $this->syncAntrian($request, $kodebooking);
        }

        return back()->with('success', "Data TaskId BPJS untuk pasien {$antrian->nama} berhasil diperbarui.");
    }

    /**
     * Aksi panggil, selesai pendaftaran, atau batal pada Rekam Medis Rajal.
     */
    public function rajalAction(Request $request, string $kodebooking): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:panggil,selesai,batal'],
        ]);

        $antrian = Antrian::where('kodebooking', $kodebooking)->firstOrFail();
        $actorId = $request->user()->id;

        if ($data['action'] === 'batal') {
            $antrian->update(['taskid' => 99, 'user1' => $actorId]);
            if ($antrian->kunjungan) {
                $antrian->kunjungan->update(['status' => 0, 'user1' => $actorId]);
            }

            return back()->with('success', "Antrian {$antrian->nomorantrean} dibatalkan.");
        }

        if ((int) $antrian->taskid > 2) {
            return back()->with('error', "Antrian {$antrian->nomorantrean} sudah melewati tahap pendaftaran.");
        }

        if ($data['action'] === 'panggil') {
            $antrian->update(['taskid' => 2, 'taskid2' => now(), 'panggil' => 0, 'user1' => $actorId]);

            return back()->with('success', "Antrian {$antrian->nomorantrean} dipanggil.");
        }

        $antrian->update(['taskid' => 3, 'taskid3' => now(), 'panggil' => 0, 'user1' => $actorId]);

        return back()->with('success', "Antrian {$antrian->nomorantrean} selesai pendaftaran.");
    }

    /**
     * Validasi & ambil URL iframe I-Care JKN (cached 5 menit, setara Livewire ModalIcare).
     */
    public function rajalIcare(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('pasien:id,norm,nomorkartu')->where('kodebooking', $kodebooking)->firstOrFail();

        if (! config('bpjs.icare_jkn')) {
            return response()->json([
                'ok' => false,
                'message' => 'Fitur I-Care JKN sedang dinonaktifkan pada konfigurasi BPJS.',
            ], 422);
        }

        if ($antrian->jenispasien !== 'JKN') {
            return response()->json([
                'ok' => false,
                'message' => 'I-Care JKN hanya tersedia untuk pasien dengan jenis jaminan JKN.',
            ], 422);
        }

        $nomorkartu = trim((string) ($antrian->nomorkartu ?: $antrian->pasien?->nomorkartu));
        $kodedokter = trim((string) ($antrian->kodedokter ?? ''));

        if ($nomorkartu === '' || $kodedokter === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Nomor kartu BPJS atau kode dokter BPJS belum lengkap pada antrian ini.',
            ], 422);
        }

        $force = $request->boolean('force');
        $cacheKey = 'icare_jkn:'.md5($nomorkartu.'|'.$kodedokter);

        if (! $force) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ! empty($cached['url'])) {
                return response()->json([
                    'ok' => true,
                    'url' => (string) $cached['url'],
                    'cached' => true,
                ]);
            }
        }

        try {
            $api = new IcareController;
            $res = $api->icare(new Request([
                'nomorkartu' => $nomorkartu,
                'kodedokter' => $kodedokter,
            ]));

            if (($res->metadata->code ?? null) == 200 && ! empty($res->response->url)) {
                $url = (string) $res->response->url;
                Cache::put($cacheKey, ['url' => $url], now()->addMinutes(5));

                return response()->json([
                    'ok' => true,
                    'url' => $url,
                    'cached' => false,
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => (string) ($res->metadata->message ?? 'Gagal memuat I-Care JKN.'),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Terjadi kesalahan saat menghubungi layanan I-Care JKN.',
            ], 500);
        }
    }

    /**
     * Daftar klasifikasi standar E-Klaim untuk layanan/tindakan.
     *
     * @return array<int, string>
     */
    protected function layananKlasifikasiOptions(): array
    {
        return [
            'Prosedur Non Bedah',
            'Prosedur Bedah',
            'Konsultasi',
            'Tenaga Ahli',
            'Keperawatan',
            'Penunjang',
            'Radiologi',
            'Laboratorium',
            'Pelayanan Darah',
            'Rehabilitasi',
            'Kamar',
            'Akomodasi',
            'Rawat Intensif',
            'Obat',
            'Obat Kronis',
            'Obat Kemoterapi',
            'Alkes',
            'BMHP',
            'Sewa Alat',
        ];
    }

    protected function userHasPrivilegedLayananRole(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        $privilegedRoles = [
            'admin super',
            'super admin',
            'superadmin',
            'casemix',
            'rekam medis',
            'rekammedis',
        ];

        return $user->getRoleNames()
            ->map(fn ($role) => strtolower(trim((string) $role)))
            ->intersect($privilegedRoles)
            ->isNotEmpty();
    }

    protected function userCanEditKeuanganLayanan(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        $keuanganRoles = [
            'keuangan',
            'casemix',
            'rekam medis',
            'rekammedis',
            'admin super',
            'super admin',
            'superadmin',
        ];

        return $user->getRoleNames()
            ->map(fn ($role) => strtolower(trim((string) $role)))
            ->intersect($keuanganRoles)
            ->isNotEmpty();
    }

    protected function canModifyLayanan(?Layanan $layanan): bool
    {
        if (! $layanan || ! auth()->check()) {
            return false;
        }

        if ($this->userHasPrivilegedLayananRole()) {
            return true;
        }

        return (string) $layanan->user === (string) auth()->id();
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveDefaultPelaksana(Kunjungan $kunjungan): array
    {
        $userId = auth()->id();

        if ($userId) {
            $perawat = Perawat::where('status', 1)->where('user_id', $userId)->first();
            if ($perawat) {
                return [
                    'type' => 'perawat',
                    'id' => $perawat->id,
                    'user_id' => $perawat->user_id,
                    'nama' => $perawat->nama,
                ];
            }

            $dokter = Dokter::where('status', 1)->where('user_id', $userId)->first();
            if ($dokter) {
                return [
                    'type' => 'dokter',
                    'id' => $dokter->id,
                    'user_id' => $dokter->user_id,
                    'nama' => $dokter->nama,
                ];
            }
        }

        if (! empty($kunjungan->dokter)) {
            $dokterKunjungan = Dokter::where('status', 1)
                ->where('kode', $kunjungan->dokter)
                ->first();
            if ($dokterKunjungan) {
                return [
                    'type' => 'dokter',
                    'id' => $dokterKunjungan->id,
                    'user_id' => $dokterKunjungan->user_id,
                    'nama' => $dokterKunjungan->nama,
                ];
            }
        }

        return [
            'type' => null,
            'id' => null,
            'user_id' => $userId,
            'nama' => auth()->user()?->name,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function serializeEpisodeLayanans(Kunjungan $kunjungan): array
    {
        $isPrivileged = $this->userHasPrivilegedLayananRole();
        $canEditKeuangan = $this->userCanEditKeuanganLayanan();
        $currentUserId = auth()->check() ? (string) auth()->id() : null;

        return $kunjungan->episodeLayanans()->map(function (Layanan $value) use ($isPrivileged, $canEditKeuangan, $currentUserId) {
            $pelaksanaKey = '';
            if (! empty($value->pelaksana_type) && ! empty($value->pelaksana_id)) {
                $pelaksanaKey = $value->pelaksana_type.':'.$value->pelaksana_id;
            }
            $asalUnit = $value->kunjungan?->units?->nama;
            if (! $asalUnit) {
                $asalUnit = match ((string) $value->kunjungan?->jeniskunjungan) {
                    '5' => 'IGD',
                    '6' => 'Rawat Inap',
                    default => 'Rawat Jalan',
                };
            }

            return [
                'id' => $value->id,
                'kode' => $value->kode ?? null,
                'kunjungan_id' => $value->kunjungan_id,
                'asal_unit' => $asalUnit,
                'nama' => (string) ($value->nama ?? ''),
                'tarif_id' => $value->tarif_id,
                'klasifikasi' => (string) ($value->klasifikasi ?: 'Prosedur Non Bedah'),
                'kode_icd9' => (string) ($value->kode_icd9 ?? ''),
                'tarif' => (float) ($value->harga ?? 0),
                'jumlah' => (int) ($value->jumlah ?? 1),
                'diskon' => (float) ($value->diskon ?? 0),
                'subtotal' => (float) ($value->subtotal ?? ((float) ($value->harga ?? 0) * (int) ($value->jumlah ?? 1))),
                'pelaksana' => (string) ($value->pelaksana ?? ''),
                'pelaksana_key' => $pelaksanaKey,
                'pic' => (string) ($value->pic ?? ''),
                'bmhp_ditelaah' => ! empty($value->bmhp_ditelaah_at),
                'can_edit' => $currentUserId !== null && ($isPrivileged || (string) $value->user === $currentUserId),
                'can_edit_keuangan' => $canEditKeuangan,
            ];
        })->values()->all();
    }

    /**
     * Ambil daftar layanan & tindakan episode + opsi klasifikasi/pelaksana.
     */
    public function rajalLayananList(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        if (! $kunjungan) {
            return response()->json([
                'ok' => true,
                'layanans' => [],
                'klasifikasiOptions' => $this->layananKlasifikasiOptions(),
                'pelaksanaOptions' => [],
                'canEditKeuangan' => $this->userCanEditKeuanganLayanan(),
            ]);
        }

        $pelaksanaOptions = Cache::remember('rilt:layanan_pelaksana_options', 300, function () {
            $dokters = Dokter::where('status', 1)
                ->orderBy('nama')
                ->get(['id', 'nama'])
                ->map(fn ($d) => ['value' => 'dokter:'.$d->id, 'label' => $d->nama, 'group' => 'Dokter']);
            $perawats = Perawat::where('status', 1)
                ->orderBy('nama')
                ->get(['id', 'nama'])
                ->map(fn ($p) => ['value' => 'perawat:'.$p->id, 'label' => $p->nama, 'group' => 'Perawat']);

            return $dokters->concat($perawats)->values()->all();
        });

        return response()->json([
            'ok' => true,
            'layanans' => $this->serializeEpisodeLayanans($kunjungan),
            'klasifikasiOptions' => $this->layananKlasifikasiOptions(),
            'pelaksanaOptions' => $pelaksanaOptions,
            'canEditKeuangan' => $this->userCanEditKeuanganLayanan(),
        ]);
    }

    /**
     * Cari master Tindakan / Tarif untuk input layanan.
     */
    public function rajalCariTindakan(Request $request, string $kodebooking): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $items = Tindakan::query()
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->limit(25)
            ->get(['id', 'nama', 'klasifikasi', 'jenispasien', 'harga', 'kode_icd9'])
            ->map(fn ($t) => [
                'id' => $t->id,
                'nama' => (string) $t->nama,
                'klasifikasi' => (string) ($t->klasifikasi ?: 'Prosedur Non Bedah'),
                'jenispasien' => (string) ($t->jenispasien ?? ''),
                'harga' => (float) ($t->harga ?? 0),
                'kode_icd9' => (string) ($t->kode_icd9 ?? ''),
            ])
            ->values()
            ->all();

        return response()->json(['items' => $items]);
    }

    /**
     * Cari master BMHP / Alkes dari tabel obats.
     */
    public function rajalCariBmhp(Request $request, string $kodebooking): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $items = Obat::where('status', 1)
            ->whereIn('jenisobat', ['BMHP', 'Alkes'])
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderBy('nama')
            ->limit(30)
            ->get(['id', 'nama', 'satuan', 'stok_aktual', 'harga_jual', 'harga_bpjs'])
            ->map(fn ($o) => [
                'id' => $o->id,
                'nama' => (string) $o->nama,
                'satuan' => (string) ($o->satuan ?? ''),
                'stok_aktual' => (int) ($o->stok_aktual ?? 0),
                'harga_jual' => (float) ($o->harga_jual ?? 0),
                'harga_bpjs' => (float) ($o->harga_bpjs ?? 0),
            ])
            ->values()
            ->all();

        return response()->json(['items' => $items]);
    }

    /**
     * Tambah tindakan / layanan baru atau pemakaian BMHP pada kunjungan.
     */
    public function rajalLayananStore(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        if (! $kunjungan) {
            return response()->json(['ok' => false, 'message' => 'Kunjungan belum dibuat untuk antrian ini.'], 422);
        }

        $jenis = (string) $request->input('jenis', 'tindakan');
        $hasPelaksanaType = Schema::hasColumn('layanans', 'pelaksana_type');
        $default = $this->resolveDefaultPelaksana($kunjungan);

        if ($jenis === 'bmhp') {
            $data = $request->validate([
                'obat_id' => ['required', 'integer', 'exists:obats,id'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'depo' => ['required', 'string', 'max:50'],
            ]);

            DB::transaction(function () use ($data, $kunjungan, $antrian, $default, $hasPelaksanaType): void {
                $obat = Obat::findOrFail($data['obat_id']);
                $isBpjs = in_array((string) $kunjungan->jaminan, ['00002', 'BPJS', 'JKN'], true);
                $harga = (float) ($isBpjs && $obat->harga_bpjs ? $obat->harga_bpjs : ($obat->harga_jual ?? 0));
                $qty = (int) $data['jumlah'];

                $payload = [
                    'kodekunjungan' => $kunjungan->kode,
                    'kunjungan_id' => $kunjungan->id,
                    'kodebooking' => $antrian->kodebooking,
                    'antrian_id' => $antrian->id,
                    'obat_id' => $obat->id,
                    'depo' => $data['depo'],
                    'nama' => $obat->nama,
                    'harga' => $harga,
                    'jumlah' => $qty,
                    'diskon' => 0,
                    'subtotal' => $harga * $qty,
                    'klasifikasi' => 'BMHP',
                    'jaminan' => $kunjungan->jaminan,
                    'status' => '1',
                    'pelaksana' => $default['nama'],
                    'pic' => auth()->user()?->name ?? 'System',
                    'user' => (string) (auth()->id() ?? '0'),
                    'keterangan' => 'Pemakaian BMHP ('.$data['depo'].')',
                    'tgl_input' => now(),
                    'waktu_mulai' => now(),
                    'waktu_selesai' => now(),
                ];

                if ($hasPelaksanaType) {
                    $payload['pelaksana_type'] = $default['type'];
                    $payload['pelaksana_id'] = $default['id'];
                    $payload['pelaksana_user_id'] = $default['user_id'];
                }

                Layanan::create($payload);
            });

            return response()->json([
                'ok' => true,
                'message' => 'Pemakaian BMHP berhasil dicatat & dikirim ke Farmasi untuk ditelaah.',
                'layanans' => $this->serializeEpisodeLayanans($kunjungan),
            ]);
        }

        $data = $request->validate([
            'tarif_id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'nama' => ['nullable', 'string', 'max:255'],
            'klasifikasi' => ['nullable', 'string', 'max:100'],
            'kode_icd9' => ['nullable', 'string', 'max:30'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'diskon' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $klasifikasiOptions = $this->layananKlasifikasiOptions();
        $tarif = ! empty($data['tarif_id']) ? Tindakan::find($data['tarif_id']) : null;
        $nama = trim((string) ($tarif?->nama ?? $data['nama'] ?? ''));
        if ($nama === '') {
            return response()->json(['ok' => false, 'message' => 'Pilih tindakan atau isi nama layanan terlebih dahulu.'], 422);
        }

        $klasifikasiRaw = (string) ($tarif?->klasifikasi ?? $data['klasifikasi'] ?? 'Prosedur Non Bedah');
        $klasifikasi = in_array($klasifikasiRaw, $klasifikasiOptions, true) ? $klasifikasiRaw : 'Prosedur Non Bedah';
        $harga = (float) ($tarif?->harga ?? ($this->userCanEditKeuanganLayanan() ? ($data['harga'] ?? 0) : 0));
        $jumlah = max(1, (int) ($data['jumlah'] ?? 1));
        $diskon = min(100, max(0, (float) ($data['diskon'] ?? 0)));
        $subtotal = ($harga * $jumlah) * (1 - ($diskon / 100));

        $payload = [
            'kodekunjungan' => $kunjungan->kode,
            'kunjungan_id' => $kunjungan->id,
            'kodebooking' => $antrian->kodebooking,
            'antrian_id' => $antrian->id,
            'tarif_id' => $tarif?->id,
            'nama' => $nama,
            'klasifikasi' => $klasifikasi,
            'kode_icd9' => $tarif?->kode_icd9 ?? ($data['kode_icd9'] ?? null),
            'kode_snomed' => $tarif?->kode_snomed ?? null,
            'harga' => $harga,
            'jumlah' => $jumlah,
            'diskon' => $diskon,
            'subtotal' => $subtotal,
            'jaminan' => $kunjungan->jaminan,
            'pelaksana' => $default['nama'],
            'pic' => auth()->user()?->name ?? 'System',
            'user' => auth()->id(),
            'tgl_input' => now(),
            'waktu_mulai' => now(),
            'waktu_selesai' => now(),
        ];

        if ($hasPelaksanaType) {
            $payload['pelaksana_type'] = $default['type'];
            $payload['pelaksana_id'] = $default['id'];
            $payload['pelaksana_user_id'] = $default['user_id'];
        }

        Layanan::create($payload);

        return response()->json([
            'ok' => true,
            'message' => 'Tindakan atau layanan berhasil ditambahkan.',
            'layanans' => $this->serializeEpisodeLayanans($kunjungan),
        ]);
    }

    /**
     * Perbarui layanan / tindakan pada kunjungan.
     */
    public function rajalLayananUpdate(Request $request, string $kodebooking, Layanan $layanan): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        if (! $kunjungan) {
            return response()->json(['ok' => false, 'message' => 'Kunjungan tidak ditemukan.'], 404);
        }

        if (! $this->canModifyLayanan($layanan)) {
            return response()->json([
                'ok' => false,
                'message' => 'Hanya user yang menambahkan layanan ini (atau role Admin Super, Casemix, dan Rekam Medis) yang dapat mengubahnya.',
            ], 403);
        }

        $data = $request->validate([
            'nama' => ['sometimes', 'string', 'max:255'],
            'klasifikasi' => ['sometimes', 'string', 'max:100'],
            'kode_icd9' => ['nullable', 'string', 'max:30'],
            'harga' => ['sometimes', 'numeric', 'min:0'],
            'jumlah' => ['sometimes', 'integer', 'min:1'],
            'diskon' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'pelaksana_key' => ['nullable', 'string', 'max:50'],
        ]);

        if (array_key_exists('nama', $data) && trim((string) $data['nama']) !== '') {
            $layanan->nama = trim((string) $data['nama']);
        }
        if (array_key_exists('klasifikasi', $data)) {
            $layanan->klasifikasi = in_array($data['klasifikasi'], $this->layananKlasifikasiOptions(), true)
                ? $data['klasifikasi']
                : 'Prosedur Non Bedah';
        }
        if (array_key_exists('kode_icd9', $data)) {
            $layanan->kode_icd9 = trim((string) ($data['kode_icd9'] ?? '')) ?: null;
        }
        if (array_key_exists('harga', $data) && $this->userCanEditKeuanganLayanan()) {
            $layanan->harga = (float) $data['harga'];
        }
        if (array_key_exists('jumlah', $data)) {
            $layanan->jumlah = max(1, (int) $data['jumlah']);
        }
        if (array_key_exists('diskon', $data)) {
            $layanan->diskon = min(100, max(0, (float) $data['diskon']));
        }
        if (array_key_exists('pelaksana_key', $data) && str_contains((string) $data['pelaksana_key'], ':')) {
            [$pType, $pId] = explode(':', (string) $data['pelaksana_key'], 2);
            if ($pType === 'dokter') {
                $doc = Dokter::find((int) $pId);
                if ($doc) {
                    $layanan->pelaksana = $doc->nama;
                    if (Schema::hasColumn('layanans', 'pelaksana_type')) {
                        $layanan->pelaksana_type = 'dokter';
                        $layanan->pelaksana_id = $doc->id;
                        $layanan->pelaksana_user_id = $doc->user_id;
                    }
                }
            } elseif ($pType === 'perawat') {
                $nurse = Perawat::find((int) $pId);
                if ($nurse) {
                    $layanan->pelaksana = $nurse->nama;
                    if (Schema::hasColumn('layanans', 'pelaksana_type')) {
                        $layanan->pelaksana_type = 'perawat';
                        $layanan->pelaksana_id = $nurse->id;
                        $layanan->pelaksana_user_id = $nurse->user_id;
                    }
                }
            }
        }

        $harga = (float) ($layanan->harga ?? 0);
        $jumlah = max(1, (int) ($layanan->jumlah ?? 1));
        $diskon = min(100, max(0, (float) ($layanan->diskon ?? 0)));
        $layanan->subtotal = ($harga * $jumlah) * (1 - ($diskon / 100));
        if (empty($layanan->user) || (string) $layanan->user === (string) auth()->id()) {
            $layanan->pic = auth()->user()?->name;
            $layanan->user = auth()->id();
        }
        $layanan->save();

        return response()->json([
            'ok' => true,
            'message' => 'Layanan berhasil diperbarui.',
            'layanans' => $this->serializeEpisodeLayanans($kunjungan),
        ]);
    }

    /**
     * Hapus layanan / tindakan (termasuk koreksi stok bila BMHP sudah ditelaah).
     */
    public function rajalLayananDestroy(string $kodebooking, Layanan $layanan): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        if (! $kunjungan) {
            return response()->json(['ok' => false, 'message' => 'Kunjungan tidak ditemukan.'], 404);
        }

        if (! $this->canModifyLayanan($layanan)) {
            return response()->json([
                'ok' => false,
                'message' => 'Hanya user yang menambahkan layanan ini (atau role Admin Super, Casemix, dan Rekam Medis) yang dapat menghapusnya.',
            ], 403);
        }

        try {
            DB::transaction(function () use ($layanan): void {
                if (! empty($layanan->bmhp_ditelaah_at) && ! empty($layanan->obat_id) && (int) $layanan->jumlah > 0) {
                    app(KartuStokService::class)->catatMutasi(
                        obatId: (int) $layanan->obat_id,
                        jenisMutasi: 'KOREKSI',
                        masuk: (int) $layanan->jumlah,
                        stokObatId: $layanan->stok_obat_id ? (int) $layanan->stok_obat_id : null,
                        referensiTipe: 'Layanan',
                        referensiId: $layanan->id,
                        referensiKode: $layanan->kodekunjungan,
                        depo: $layanan->depo ?: 'FARMASI UTAMA',
                        keterangan: 'Batal pemakaian BMHP ('.$layanan->nama.')',
                        enforceNonNegative: false,
                        adjustBatchSisa: true
                    );
                }

                $layanan->delete();
            });
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal menghapus layanan/BMHP: '.$e->getMessage(),
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Tindakan atau layanan berhasil dihapus.',
            'layanans' => $this->serializeEpisodeLayanans($kunjungan),
        ]);
    }

    /**
     * Ambil detail live SEP & Surat Kontrol dari BPJS VClaim.
     */
    public function rajalBerkasBpjsDetail(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with(['kunjungan.suratKontrol', 'pasien'])->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        $api = new VclaimController;

        $noSep = trim((string) ($kunjungan?->sep ?: ($antrian->sep ?? '')));
        $sepDetail = null;
        $sepDetailError = null;

        if ($noSep !== '') {
            try {
                $resSep = $api->sep_nomor(new Request(['noSep' => $noSep]));
                if (($resSep->metadata->code ?? null) == '200' && isset($resSep->response)) {
                    $sepDetail = json_decode(json_encode($resSep->response), true);
                } else {
                    $sepDetailError = (string) ($resSep->metadata->message ?? 'Gagal mengambil detail SEP dari VClaim.');
                }
            } catch (\Throwable $e) {
                $sepDetailError = 'Gagal memuat detail SEP dari VClaim.';
            }
        }

        $sk = $kunjungan?->suratKontrol;
        $surkonNomor = null;
        $surkonSumber = null;
        if ($sk && method_exists($sk, 'isDibuat') && $sk->isDibuat() && ! empty($sk->noSuratKontrol)) {
            $surkonNomor = trim((string) $sk->noSuratKontrol);
            $surkonSumber = 'Surat Kontrol Kunjungan';
        } elseif (! empty($sepDetail['kontrol']['noSurat'])) {
            $surkonNomor = trim((string) $sepDetail['kontrol']['noSurat']);
            $surkonSumber = 'Kontrol / SPRI di SEP';
        } elseif (! empty($antrian->nomorsuratkontrol)) {
            $surkonNomor = trim((string) $antrian->nomorsuratkontrol);
            $surkonSumber = 'Antrian';
        }

        $surkonDetail = null;
        $surkonDetailError = null;
        if ($surkonNomor) {
            try {
                $resSurkon = $api->suratkontrol_nomor(new Request(['noSuratKontrol' => $surkonNomor]));
                if (($resSurkon->metadata->code ?? null) == '200' && isset($resSurkon->response)) {
                    $surkonDetail = json_decode(json_encode($resSurkon->response), true);
                } else {
                    $surkonDetailError = (string) ($resSurkon->metadata->message ?? 'Gagal mengambil detail Surat Kontrol dari VClaim.');
                }
            } catch (\Throwable $e) {
                $surkonDetailError = 'Gagal memuat detail Surat Kontrol dari VClaim.';
            }
        }

        return response()->json([
            'ok' => true,
            'sep_detail' => $sepDetail,
            'sep_detail_error' => $sepDetailError,
            'surkon_nomor' => $surkonNomor,
            'surkon_sumber' => $surkonSumber,
            'surkon_detail' => $surkonDetail,
            'surkon_detail_error' => $surkonDetailError,
        ]);
    }

    /**
     * Cek data kepesertaan BPJS dari VClaim.
     */
    public function rajalBpjsPeserta(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('pasien')->where('kodebooking', $kodebooking)->firstOrFail();
        $noBpjs = trim((string) ($antrian->pasien?->nomorkartu ?: $antrian->nomorkartu));
        if ($noBpjs === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor kartu BPJS pasien tidak ditemukan.'], 422);
        }

        try {
            $api = new VclaimController;
            $res = $api->peserta_nomorkartu(new Request([
                'nomorkartu' => $noBpjs,
                'tanggal' => now()->format('Y-m-d'),
            ]));

            if (($res->metadata->code ?? null) == '200' && isset($res->response->peserta)) {
                return response()->json([
                    'ok' => true,
                    'peserta' => json_decode(json_encode($res->response->peserta), true),
                    'message' => (string) ($res->metadata->message ?? 'Data peserta berhasil dimuat.'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => (string) ($res->metadata->message ?? 'Gagal mengambil data peserta.'),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Gagal menghubungi layanan VClaim BPJS.'], 500);
        }
    }

    /**
     * Ambil histori rujukan FKTP & RS peserta dari VClaim.
     */
    public function rajalBpjsRujukan(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('pasien')->where('kodebooking', $kodebooking)->firstOrFail();
        $noBpjs = trim((string) ($antrian->pasien?->nomorkartu ?: $antrian->nomorkartu));
        if ($noBpjs === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor kartu BPJS pasien tidak ditemukan.'], 422);
        }

        try {
            $api = new VclaimController;
            $req = new Request(['nomorkartu' => $noBpjs]);

            $rujukans = [];
            $rujukanrs = [];

            $resFktp = $api->rujukan_peserta($req);
            if (($resFktp->metadata->code ?? null) == '200') {
                $rujukans = json_decode(json_encode((array) ($resFktp->response->rujukan ?? [])), true) ?? [];
            }

            $resRs = $api->rujukan_rs_peserta($req);
            if (($resRs->metadata->code ?? null) == '200') {
                $rujukanrs = json_decode(json_encode((array) ($resRs->response->rujukan ?? [])), true) ?? [];
            }

            if (count($rujukans) === 0 && count($rujukanrs) === 0) {
                return response()->json([
                    'ok' => false,
                    'rujukans' => [],
                    'rujukanrs' => [],
                    'message' => (string) ($resFktp->metadata->message ?? $resRs->metadata->message ?? 'Data rujukan tidak ditemukan.'),
                ]);
            }

            return response()->json([
                'ok' => true,
                'rujukans' => $rujukans,
                'rujukanrs' => $rujukanrs,
                'message' => 'Data rujukan peserta berhasil dimuat.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Gagal menghubungi layanan VClaim BPJS.'], 500);
        }
    }

    /**
     * Ambil histori SEP peserta (90 hari terakhir) dari VClaim.
     */
    public function rajalBpjsSepHistori(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('pasien')->where('kodebooking', $kodebooking)->firstOrFail();
        $noBpjs = trim((string) ($antrian->pasien?->nomorkartu ?: $antrian->nomorkartu));
        if ($noBpjs === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor kartu BPJS pasien tidak ditemukan.'], 422);
        }

        try {
            $api = new VclaimController;
            $res = $api->monitoring_pelayanan_peserta(new Request([
                'nomorkartu' => $noBpjs,
                'tanggalMulai' => now()->subDays(90)->format('Y-m-d'),
                'tanggalAkhir' => now()->format('Y-m-d'),
            ]));

            if (($res->metadata->code ?? null) == '200') {
                $seps = json_decode(json_encode((array) ($res->response->histori ?? [])), true) ?? [];

                return response()->json([
                    'ok' => true,
                    'seps' => $seps,
                    'message' => count($seps) > 0 ? 'Data histori SEP berhasil dimuat.' : 'Tidak ada data SEP dalam 90 hari terakhir.',
                ]);
            }

            return response()->json([
                'ok' => false,
                'seps' => [],
                'message' => (string) ($res->metadata->message ?? 'Gagal mengambil histori SEP peserta.'),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Gagal menghubungi layanan VClaim BPJS.'], 500);
        }
    }

    /**
     * Hapus SEP BPJS melalui VClaim dan sinkronkan status kunjungan/antrian.
     */
    public function rajalBpjsHapusSep(Request $request, string $kodebooking): JsonResponse
    {
        $data = $request->validate([
            'noSep' => ['required', 'string', 'max:50'],
        ]);

        $noSep = trim($data['noSep']);
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();

        try {
            $api = new VclaimController;
            $res = $api->sep_delete(new Request([
                'noSep' => $noSep,
                'user' => auth()->user()?->name ?? 'system',
            ]));

            if (($res->metadata->code ?? null) == '200') {
                if ($antrian->kunjungan && $antrian->kunjungan->sep === $noSep) {
                    $antrian->kunjungan->update([
                        'sep' => null,
                        'nomorreferensi' => null,
                    ]);
                }
                if ($antrian->sep === $noSep) {
                    $antrian->update([
                        'sep' => null,
                        'nomorreferensi' => null,
                        'nomorsuratkontrol' => null,
                        'nomorrujukan' => null,
                    ]);
                }

                activity('sep_delete')->log('Menghapus SEP BPJS pada modul Rekam Medis RILT.');

                return response()->json([
                    'ok' => true,
                    'message' => (string) ($res->metadata->message ?? 'SEP berhasil dihapus.'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => (string) ($res->metadata->message ?? 'Gagal menghapus SEP.'),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Gagal menghubungi layanan VClaim BPJS.'], 500);
        }
    }

    /**
     * Halaman daftar Rekam Medis Rawat Inap.
     */
    public function ranap(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $beds = Bed::select(['id', 'status'])->get();

        $query = Kunjungan::with([
            'pasien', 'units', 'dokters', 'beds', 'asesmenranap',
            'cppt_ranap', 'resume_ranap', 'resume_keperawatan_ranap',
            'layanans', 'resepfarmasidetails',
        ])->where('jeniskunjungan', 6);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('norm', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhereHas('pasien', fn ($p) => $p->where('nik', 'like', "%{$search}%"));
            })->limit(100);
        } elseif ($tanggal !== '') {
            $query->where(function ($q) use ($tanggal) {
                $q->where(function ($sub) use ($tanggal) {
                    $sub->whereDate('tgl_masuk', '<=', $tanggal)
                        ->where(fn ($p) => $p->whereDate('tgl_pulang', '>=', $tanggal)->orWhereNull('tgl_pulang'));
                })->orWhere('status', 1);
            });
        }

        $rows = $query->orderByDesc('tgl_masuk')->get()->map(fn (Kunjungan $k) => [
            'id' => $k->id,
            'kode' => $k->kode,
            'norm' => $k->norm,
            'nama' => $k->nama,
            'tgl_masuk' => $k->tgl_masuk?->format('Y-m-d H:i'),
            'tgl_pulang' => $k->tgl_pulang?->format('Y-m-d H:i'),
            'unit' => $k->units?->nama ?? $k->unit,
            'dokter' => $k->dokters?->nama ?? $k->dokter,
            'bed' => $k->beds?->nama ?? $k->bed_id,
            'status' => (string) $k->status,
            'has_asesmen' => $k->asesmenranap !== null,
            'cppt_count' => $k->cppt_ranap->count(),
            'has_resume' => $k->resume_ranap !== null,
            'layanans_count' => $k->layanans->count(),
        ]);

        return Inertia::render('rekammedis/RekamMedisRanap', [
            'rows' => $rows,
            'filters' => ['tanggal' => $tanggal, 'search' => $search],
            'bedStats' => [
                'total' => $beds->count(),
                'terisi' => $beds->where('status', 1)->count(),
                'kosong' => $beds->where('status', 0)->count(),
            ],
        ]);
    }

    /**
     * Halaman detail Rekam Medis Rawat Inap.
     */
    public function ranapEdit(string $kodebooking): Response
    {
        $kunjungan = Kunjungan::with([
            'pasien', 'jaminans', 'units', 'dokters', 'beds',
            'asesmenranap', 'cppt_ranap', 'resume_keperawatan_ranap',
            'resume_ranap', 'penunjangOrders', 'layanans', 'resepfarmasidetails',
        ])->where('kode', $kodebooking)->firstOrFail();

        return Inertia::render('rekammedis/RekamMedisRanapEdit', [
            'kunjungan' => [
                'id' => $kunjungan->id,
                'kode' => $kunjungan->kode,
                'norm' => $kunjungan->norm,
                'nama' => $kunjungan->nama,
                'nik' => $kunjungan->pasien?->nik,
                'tgl_masuk' => $kunjungan->tgl_masuk?->format('Y-m-d H:i'),
                'tgl_pulang' => $kunjungan->tgl_pulang?->format('Y-m-d H:i'),
                'unit' => $kunjungan->units?->nama ?? $kunjungan->unit,
                'dokter' => $kunjungan->dokters?->nama ?? $kunjungan->dokter,
                'jaminan' => $kunjungan->jaminans?->nama ?? $kunjungan->jaminan,
                'bed' => $kunjungan->beds?->nama ?? $kunjungan->bed_id,
                'sep' => $kunjungan->sep,
                'status' => (string) $kunjungan->status,
            ],
            'cppts' => $kunjungan->cppt_ranap->map(fn ($c) => [
                'id' => $c->id,
                'tanggal' => $c->created_at?->format('Y-m-d H:i'),
                'profesi' => $c->profesi ?? $c->jenis ?? '—',
                'catatan' => $c->soap ?? $c->catatan ?? $c->assesment ?? '—',
            ]),
            'layanans' => $kunjungan->layanans->map(fn ($l) => [
                'id' => $l->id,
                'nama' => $l->nama,
                'jumlah' => (int) ($l->jumlah ?? 1),
                'harga' => (float) ($l->harga ?? 0),
            ]),
            'penunjangs' => $kunjungan->penunjangOrders->map(fn ($o) => [
                'id' => $o->id,
                'jenis' => $o->jenis,
                'nama_pemeriksaan' => $o->nama_pemeriksaan,
                'nilai_hasil' => $o->nilai_hasil,
            ]),
            'obats' => $kunjungan->resepfarmasidetails->map(fn ($r) => [
                'id' => $r->id,
                'nama' => $r->nama,
                'jumlah' => $r->jumlah,
                'aturan' => trim(($r->frekuensi ?? '').' '.($r->waktu ?? '')),
            ]),
        ]);
    }

    /**
     * Batalkan kunjungan Rawat Inap.
     */
    public function ranapBatal(Request $request, string $kodebooking): RedirectResponse
    {
        $kunjungan = Kunjungan::where('kode', $kodebooking)->firstOrFail();
        $kunjungan->update([
            'status' => 99,
            'user1' => $request->user()->id,
        ]);

        return redirect()->route('rilt.rekammedis.ranap')
            ->with('success', "Kunjungan pasien {$kunjungan->nama} telah dibatalkan.");
    }

    /**
     * Halaman Data Casemix (mapping dari CasemixRajal).
     */
    public function casemix(Request $request): Response
    {
        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $filterStatus = (string) $request->query('status', 'semua');

        $query = Antrian::where('taskid', '>=', 3)
            ->where('taskid', '!=', 99)
            ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
            ->with(['kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal'])
            ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
            ->select('antrians.*');

        if ($search !== '' && $tanggal === '') {
            $query->where(fn ($q) => $q->where('antrians.nama', 'like', "%{$search}%")->orWhere('antrians.norm', 'like', "%{$search}%")->orWhere('antrians.kodebooking', 'like', "%{$search}%"))->limit(100);
        } else {
            $query->where('tanggalperiksa', $tanggal)
                ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('antrians.nama', 'like', "%{$search}%")->orWhere('antrians.norm', 'like', "%{$search}%")->orWhere('antrians.kodebooking', 'like', "%{$search}%")));
        }

        $allRows = $query->get()->map(function (Antrian $a) {
            $sep = $a->kunjungan?->sep ?: $a->sep;
            $hasSep = ! empty($sep);
            $hasDokter = ! empty($a->asesmenrajal?->status_asesmen_dokter);
            $isSynced = (bool) $a->sync_antrian;
            $isLengkap = ($a->jenispasien !== 'JKN' || $hasSep) && $hasDokter && $isSynced;

            return [
                'id' => $a->id,
                'kodebooking' => $a->kodebooking,
                'nomorantrean' => $a->nomorantrean,
                'tanggalperiksa' => $a->tanggalperiksa,
                'jenispasien' => $a->jenispasien,
                'norm' => $a->norm,
                'nama' => $a->nama,
                'unit' => $a->kunjungan?->units?->nama ?? $a->kodepoli,
                'dokter' => $a->kunjungan?->dokters?->nama ?? $a->namadokter,
                'sep' => $sep ?: null,
                'icd1' => $a->asesmenrajal?->icd1 ?: null,
                'diagnosa_dokter' => $a->asesmenrajal?->diagnosa_dokter ?: null,
                'taskid' => (int) $a->taskid,
                'sync_antrian' => $isSynced,
                'asesmen_perawat' => $a->asesmenrajal?->status_asesmen_perawat,
                'asesmen_dokter' => $a->asesmenrajal?->status_asesmen_dokter,
                'layanans_count' => $a->layanans->count(),
                'is_lengkap' => $isLengkap,
                'print_berkas_url' => route('print.berkas.rajal', $a->kodebooking),
                'print_nota_url' => route('print.notarajalf', $a->kodebooking),
                'print_rm_url' => route('rekammedis.rajal.print', $a->kodebooking),
            ];
        });

        $summary = [
            'total' => $allRows->count(),
            'jkn' => $allRows->where('jenispasien', 'JKN')->count(),
            'has_sep' => $allRows->filter(fn ($r) => ! empty($r['sep']))->count(),
            'synced' => $allRows->where('sync_antrian', true)->count(),
            'asesmen_dokter' => $allRows->filter(fn ($r) => ! empty($r['asesmen_dokter']))->count(),
            'lengkap' => $allRows->where('is_lengkap', true)->count(),
        ];

        $rows = match ($filterStatus) {
            'belum_sep' => $allRows->filter(fn ($r) => $r['jenispasien'] === 'JKN' && empty($r['sep']))->values(),
            'belum_sync' => $allRows->where('sync_antrian', false)->values(),
            'belum_asesmen' => $allRows->filter(fn ($r) => empty($r['asesmen_dokter']))->values(),
            'lengkap' => $allRows->where('is_lengkap', true)->values(),
            default => $allRows->values(),
        };

        return Inertia::render('rekammedis/CasemixIndex', [
            'rows' => $rows,
            'summary' => $summary,
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'search' => $search,
                'status' => $filterStatus,
            ],
            'livewireUrl' => route('casemix.rajal'),
        ]);
    }

    /**
     * Sinkronisasi TaskId antrian ke BPJS (dipakai bersama oleh RM Rajal & Casemix).
     */
    public function syncAntrian(Request $request, string $kodebooking): RedirectResponse
    {
        $antrian = Antrian::where('kodebooking', $kodebooking)->firstOrFail();
        $api = new AntrianController;
        $hasResep = $antrian->resepobat()->exists() || $antrian->resepobatdetails()->exists();
        $hasRacikan = $antrian->resepobatdetails()->where('is_racikan', true)->exists();
        $jenisResepBpjs = $antrian->jenisresep ?: (! $hasResep ? 'Tidak ada' : ($hasRacikan ? 'Racikan' : 'Non racikan'));

        $steps = [
            1 => $antrian->taskid1,
            2 => $antrian->taskid2,
            3 => $antrian->taskid3,
            4 => $antrian->taskid4,
            5 => $antrian->taskid5,
        ];
        if ($jenisResepBpjs !== 'Tidak ada') {
            $steps[6] = $antrian->taskid6;
            $steps[7] = $antrian->taskid7;
        }

        $lastRes = null;
        foreach ($steps as $taskId => $waktu) {
            if (empty($waktu)) {
                continue;
            }
            $payload = [
                'kodebooking' => $antrian->kodebooking,
                'taskid' => $taskId,
                'waktu' => Carbon::parse($waktu, 'Asia/Jakarta'),
            ];
            if ($taskId === 5) {
                $payload['jenisresep'] = $jenisResepBpjs;
            }
            $lastRes = $api->update_antrean(new Request($payload));
        }

        $code = (int) ($lastRes->metadata->code ?? 500);
        $msg = (string) ($lastRes->metadata->message ?? '');
        $isTask7AlreadyExists = $lastRes && str_contains(strtolower(trim($msg)), 'taskid=7 sudah ada');
        if ($lastRes && ($code === 200 || $isTask7AlreadyExists || str_contains(strtolower($msg), 'sudah ada'))) {
            $antrian->sync_antrian = 1;
            $antrian->user5 = $request->user()->id;
            $antrian->save();

            $successMsg = $isTask7AlreadyExists
                ? "Sync antrian BPJS untuk pasien {$antrian->nama} berhasil (TaskId=7 sudah ada di BPJS, status diubah menjadi sudah sync)."
                : "Sinkronisasi Task ID antrian {$antrian->kodebooking} berhasil.";

            return back()->with('success', $successMsg);
        }

        return back()->with('error', $msg ?: 'Gagal sinkronisasi Task ID ke BPJS.');
    }

    /**
     * Ambil data Pemeriksaan Penunjang (upload berkas + expertise + riwayat).
     */
    public function rajalPenunjangShow(string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();

        return response()->json([
            'ok' => true,
            'berkas_pasiens' => $this->serializePenunjangBerkas($antrian),
            'expertise' => $this->serializePenunjangExpertise($antrian),
        ]);
    }

    /**
     * Simpan expertise laboratorium, radiologi, & penunjang lainnya ke AsesmenRajal.
     */
    public function rajalPenunjangSaveExpertise(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $kunjungan = $antrian->kunjungan;
        if (! $kunjungan) {
            return response()->json([
                'ok' => false,
                'message' => 'Kunjungan pasien belum tersedia.',
            ], 422);
        }

        $validated = $request->validate([
            'pemeriksaan_lab' => ['nullable', 'string'],
            'pemeriksaan_rad' => ['nullable', 'string'],
            'pemeriksaan_penunjang' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        AsesmenRajal::updateOrCreate([
            'antrian_id' => $antrian->id,
            'kodebooking' => $antrian->kodebooking,
            'kunjungan_id' => $kunjungan->id,
            'kodekunjungan' => $kunjungan->kode,
        ], [
            'pemeriksaan_lab' => filled($validated['pemeriksaan_lab'] ?? null) ? trim((string) $validated['pemeriksaan_lab']) : null,
            'pemeriksaan_rad' => filled($validated['pemeriksaan_rad'] ?? null) ? trim((string) $validated['pemeriksaan_rad']) : null,
            'pemeriksaan_penunjang' => filled($validated['pemeriksaan_penunjang'] ?? null) ? trim((string) $validated['pemeriksaan_penunjang']) : null,
            'waktu_asesmen_penunjang' => now(),
            'pic_penunjang' => $user?->name,
            'user_penunjang' => $user?->id,
            'counter' => $kunjungan->counter,
            'norm' => $kunjungan->norm,
            'nama' => $kunjungan->nama,
            'tgl_lahir' => $kunjungan->tgl_lahir,
            'gender' => $kunjungan->gender,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Expertise laboratorium, radiologi, & penunjang lainnya berhasil disimpan.',
            'expertise' => $this->serializePenunjangExpertise($antrian),
        ]);
    }

    /**
     * Unggah berkas penunjang pasien (FileUploadPasien).
     */
    public function rajalPenunjangUploadBerkas(Request $request, string $kodebooking): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:100'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:10240'],
        ], [
            'nama.required' => 'Nama berkas wajib diisi.',
            'file.required' => 'File berkas wajib dipilih.',
            'file.mimes' => 'Format file harus PDF, JPG, JPEG, PNG, WEBP, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $kunjungan = $antrian->kunjungan;
        $norm = trim((string) ($antrian->norm ?: $kunjungan?->norm ?: ''));
        $uploadedFile = $request->file('file');
        $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'file');
        $safeName = Str::slug(pathinfo($validated['nama'], PATHINFO_FILENAME)) ?: 'berkas';
        $filename = now()->format('YmdHis').'_'.Str::random(6).'_'.$safeName.'.'.$ext;
        $storedPath = $uploadedFile->storeAs('file-upload-pasien', $filename, 'public');

        $label = trim((string) ($validated['label'] ?? ''));

        FileUploadPasien::create([
            'kunjungan_id' => $kunjungan?->id,
            'kodekunjungan' => $kunjungan?->kode ?: null,
            'kodebooking' => $antrian->kodebooking ?: ($kunjungan?->kode ?: null),
            'antrian_id' => $antrian->id,
            'norm' => $norm !== '' ? $norm : null,
            'namapasien' => $kunjungan?->nama ?: ($antrian->nama ?: '-'),
            'nama' => $validated['nama'],
            'label' => $label !== '' ? $label : null,
            'type' => $ext,
            'fileurl' => $storedPath,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Berkas penunjang pasien berhasil diunggah.',
            'berkas_pasiens' => $this->serializePenunjangBerkas($antrian),
        ], 201);
    }

    /**
     * Hapus berkas penunjang pasien (FileUploadPasien).
     */
    public function rajalPenunjangDeleteBerkas(string $kodebooking, int $berkas): JsonResponse
    {
        $antrian = Antrian::with('kunjungan')->where('kodebooking', $kodebooking)->firstOrFail();
        $item = FileUploadPasien::findOrFail($berkas);

        if (! $this->berkasMilikAntrian($antrian, $item)) {
            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus berkas ini.',
            ], 403);
        }

        if ($item->fileurl && ! Str::startsWith((string) $item->fileurl, ['http://', 'https://'])) {
            Storage::disk('public')->delete($item->fileurl);
        }
        $item->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Berkas pasien berhasil dihapus.',
            'berkas_pasiens' => $this->serializePenunjangBerkas($antrian),
        ]);
    }

    /**
     * Ambil daftar riwayat Hasil Laboratorium / Radiologi / Penunjang Lainnya.
     */
    public function rajalPenunjangHasilIndex(Request $request, string $kodebooking, string $jenis): JsonResponse
    {
        $antrian = Antrian::with(['kunjungan.pasien', 'pasien'])->where('kodebooking', $kodebooking)->firstOrFail();
        $config = $this->resolveHasilPenunjangConfig($jenis);
        $modelClass = $config['model'];
        $folder = $config['folder'];

        $identity = $this->resolvePenunjangPatientIdentity($antrian);
        $normVariants = $identity['norm_variants'];
        $nik = $identity['nik'];
        $nomorkartu = $identity['nomorkartu'];

        if (empty($normVariants) && ($nik === '' || $nik === '-') && ($nomorkartu === '' || $nomorkartu === '-')) {
            return response()->json([
                'ok' => true,
                'items' => [],
                'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 0],
                'defaults' => [
                    'norm' => $identity['norm'],
                    'nama' => $identity['nama'],
                    'nik' => $nik,
                    'nomorkartu' => $nomorkartu,
                ],
            ]);
        }

        $page = max(1, (int) $request->query('page', 1));
        $paginator = $modelClass::where(function ($query) use ($normVariants, $nik, $nomorkartu) {
            if (! empty($normVariants)) {
                $query->whereIn('norm', $normVariants);
            }
            if ($nik !== '' && $nik !== '-') {
                $query->orWhere('nik', $nik);
            }
            if ($nomorkartu !== '' && $nomorkartu !== '-') {
                $query->orWhere('nomorkartu', $nomorkartu);
            }
        })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'page', $page);

        $items = collect($paginator->items())->map(function ($item) use ($request, $folder) {
            $resolvedUrl = $this->resolveHasilPenunjangFileUrl($item, $folder, $request);
            $source = (string) ($item->filename ?: parse_url((string) $resolvedUrl, PHP_URL_PATH));
            $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);

            return [
                'id' => $item->id,
                'norm' => (string) ($item->norm ?? ''),
                'nama' => (string) ($item->nama ?? ''),
                'nik' => (string) ($item->nik ?? ''),
                'nomorkartu' => (string) ($item->nomorkartu ?? ''),
                'tanggal' => $item->tanggal instanceof Carbon
                    ? $item->tanggal->format('Y-m-d')
                    : (string) ($item->tanggal ?? ''),
                'pemeriksaan' => (string) ($item->pemeriksaan ?? ''),
                'hasil' => (string) ($item->hasil ?? ''),
                'filename' => (string) ($item->filename ?? ''),
                'fileurl' => $resolvedUrl,
                'is_image' => $isImage,
                'pic' => (string) ($item->pic ?? ''),
            ];
        })->values()->all();

        return response()->json([
            'ok' => true,
            'items' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
            ],
            'defaults' => [
                'norm' => $identity['norm'],
                'nama' => $identity['nama'],
                'nik' => $nik,
                'nomorkartu' => $nomorkartu,
            ],
        ]);
    }

    /**
     * Simpan atau perbarui Hasil Laboratorium / Radiologi / Penunjang Lainnya.
     */
    public function rajalPenunjangHasilStore(Request $request, string $kodebooking, string $jenis): JsonResponse
    {
        $antrian = Antrian::with(['kunjungan.pasien', 'pasien'])->where('kodebooking', $kodebooking)->firstOrFail();
        $config = $this->resolveHasilPenunjangConfig($jenis);
        $modelClass = $config['model'];
        $folder = $config['folder'];
        $prefix = $config['prefix'];

        $validated = $request->validate([
            'id' => ['nullable', 'integer'],
            'tanggal' => ['required', 'date'],
            'norm' => ['nullable', 'string', 'max:50'],
            'nama' => ['nullable', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:50'],
            'nomorkartu' => ['nullable', 'string', 'max:50'],
            'pemeriksaan' => ['required', 'string'],
            'hasil' => ['required', 'string'],
            'file' => ['nullable', 'file', 'max:10240'],
        ], [
            'tanggal.required' => 'Tanggal periksa wajib diisi.',
            'pemeriksaan.required' => 'Pemeriksaan wajib diisi.',
            'hasil.required' => 'Hasil/Expertise wajib diisi.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $identity = $this->resolvePenunjangPatientIdentity($antrian);
        $record = null;
        if (! empty($validated['id'])) {
            $record = $modelClass::find($validated['id']);
            if (! $record) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Data tidak ditemukan.',
                ], 404);
            }
            if (! $this->hasilMilikPasien($record, $identity)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengubah data ini.',
                ], 403);
            }
        }

        $norm = trim((string) ($validated['norm'] ?? $identity['norm']));
        $nama = trim((string) ($validated['nama'] ?? $identity['nama']));
        $nik = trim((string) ($validated['nik'] ?? $identity['nik']));
        $nomorkartu = trim((string) ($validated['nomorkartu'] ?? $identity['nomorkartu']));

        $filename = $record?->filename ?? '';
        $fileurl = $record?->fileurl ?? '';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $safeNama = str_replace(['/', '\\', '?', '#', '%'], '_', $nama);
            $ext = $file->getClientOriginalExtension();
            $filename = $norm.'_'.$safeNama.'_'.$prefix.'_'.$validated['tanggal'].now()->format('dmY_His').($ext ? '.'.$ext : '');
            $file->storeAs($folder, $filename, 'public');
            $fileurl = asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        $user = $request->user();
        $payload = [
            'nama' => $nama,
            'norm' => $norm,
            'nik' => $nik,
            'nomorkartu' => $nomorkartu,
            'tanggal' => $validated['tanggal'],
            'filename' => $filename,
            'fileurl' => $fileurl,
            'pemeriksaan' => $validated['pemeriksaan'],
            'hasil' => $validated['hasil'],
            'user' => (string) $user->id,
            'pic' => (string) $user->name,
        ];

        if ($record) {
            $record->update($payload);
        } else {
            $modelClass::create($payload);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Data berhasil disimpan.',
        ]);
    }

    /**
     * Hapus Hasil Laboratorium / Radiologi / Penunjang Lainnya.
     */
    public function rajalPenunjangHasilDestroy(string $kodebooking, string $jenis, int $id): JsonResponse
    {
        $antrian = Antrian::with(['kunjungan.pasien', 'pasien'])->where('kodebooking', $kodebooking)->firstOrFail();
        $config = $this->resolveHasilPenunjangConfig($jenis);
        $modelClass = $config['model'];
        $record = $modelClass::find($id);

        if (! $record) {
            return response()->json([
                'ok' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        $identity = $this->resolvePenunjangPatientIdentity($antrian);
        if (! $this->hasilMilikPasien($record, $identity)) {
            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus data ini.',
            ], 403);
        }

        $record->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Data berhasil dihapus.',
        ]);
    }

    /**
     * @return array{model: class-string, folder: string, prefix: string}
     */
    private function resolveHasilPenunjangConfig(string $jenis): array
    {
        return match ($jenis) {
            'laboratorium' => [
                'model' => HasilLaboratorium::class,
                'folder' => 'laboratorium',
                'prefix' => 'LAB',
            ],
            'radiologi' => [
                'model' => HasilRadiologi::class,
                'folder' => 'radiologi',
                'prefix' => 'RAD',
            ],
            default => [
                'model' => HasilPenunjang::class,
                'folder' => 'penunjang',
                'prefix' => 'FILE',
            ],
        };
    }

    /**
     * @return array{norm: string, nama: string, nik: string, nomorkartu: string, norm_variants: array<int, string>}
     */
    private function resolvePenunjangPatientIdentity(Antrian $antrian): array
    {
        $kunjungan = $antrian->kunjungan;
        $pasien = $kunjungan?->pasien ?? $antrian->pasien;

        $norm = trim((string) ($pasien?->norm ?? $kunjungan?->norm ?? $antrian->norm ?? ''));
        $nik = trim((string) ($pasien?->nik ?? $kunjungan?->nik ?? $antrian->nik ?? ''));
        $nomorkartu = trim((string) ($pasien?->nomorkartu ?? $kunjungan?->nomorkartu ?? $antrian->nomorkartu ?? ''));
        $nama = trim((string) ($pasien?->nama ?? $kunjungan?->nama ?? $antrian->nama ?? ''));

        $normVariants = [];
        if ($norm !== '' && $norm !== '-') {
            $normVariants[] = $norm;
            if (ctype_digit($norm)) {
                $unpadded = ltrim($norm, '0') ?: '0';
                $normVariants[] = $unpadded;
                $normVariants[] = str_pad($unpadded, 6, '0', STR_PAD_LEFT);
            }
            $normVariants = array_values(array_unique($normVariants));
        }

        return [
            'norm' => $norm,
            'nama' => $nama,
            'nik' => $nik,
            'nomorkartu' => $nomorkartu,
            'norm_variants' => $normVariants,
        ];
    }

    /**
     * @param  array{norm_variants: array<int, string>, nik: string, nomorkartu: string}  $identity
     */
    private function hasilMilikPasien(object $record, array $identity): bool
    {
        $recordNorm = trim((string) ($record->norm ?? ''));
        if ($recordNorm !== '' && in_array($recordNorm, $identity['norm_variants'], true)) {
            return true;
        }
        $recordNik = trim((string) ($record->nik ?? ''));
        if ($recordNik !== '' && $identity['nik'] !== '' && $identity['nik'] !== '-' && $recordNik === $identity['nik']) {
            return true;
        }
        $recordNoka = trim((string) ($record->nomorkartu ?? ''));

        return $recordNoka !== '' && $identity['nomorkartu'] !== '' && $identity['nomorkartu'] !== '-' && $recordNoka === $identity['nomorkartu'];
    }

    private function resolveHasilPenunjangFileUrl(object $item, string $folder, Request $request): ?string
    {
        $filename = ltrim(trim((string) ($item->filename ?? '')), '/');
        $rawFileUrl = trim((string) ($item->fileurl ?? ''));

        if ($filename !== '' && Storage::disk('public')->exists($folder.'/'.$filename)) {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        if ($filename !== '' && Storage::disk('public')->exists('public/'.$folder.'/'.$filename)) {
            return asset('storage/public/'.$folder.'/'.rawurlencode($filename));
        }

        if ($rawFileUrl !== '') {
            $normalizedUrl = str_replace('/public/storage/', '/storage/', $rawFileUrl);
            $normalizedUrl = str_replace(' ', '%20', $normalizedUrl);
            $parsed = parse_url($normalizedUrl);
            $reqHost = preg_replace('/^www\./i', '', (string) $request->getHost());
            $urlHost = preg_replace('/^www\./i', '', (string) ($parsed['host'] ?? ''));

            if ($urlHost !== '' && strcasecmp($reqHost, $urlHost) === 0) {
                $path = $parsed['path'] ?? '';
                $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                return $request->getSchemeAndHttpHost().$path.$query;
            }

            return $normalizedUrl;
        }

        if ($filename !== '') {
            return asset('storage/'.$folder.'/'.rawurlencode($filename));
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function serializePenunjangBerkas(Antrian $antrian): array
    {
        $norm = trim((string) ($antrian->norm ?: $antrian->kunjungan?->norm ?: ''));
        $kunjunganId = $antrian->kunjungan_id ?? $antrian->kunjungan?->id;
        $kodeKunjungan = $antrian->kunjungan?->kode;
        $kodeBooking = $antrian->kodebooking;

        return FileUploadPasien::query()
            ->where(function ($q) use ($norm, $kunjunganId, $kodeKunjungan, $kodeBooking) {
                $hasCondition = false;
                if ($norm !== '') {
                    $q->where('norm', $norm);
                    $hasCondition = true;
                }
                if ($kunjunganId) {
                    $hasCondition ? $q->orWhere('kunjungan_id', $kunjunganId) : $q->where('kunjungan_id', $kunjunganId);
                    $hasCondition = true;
                }
                if ($kodeKunjungan) {
                    $hasCondition ? $q->orWhere('kodekunjungan', $kodeKunjungan) : $q->where('kodekunjungan', $kodeKunjungan);
                    $hasCondition = true;
                }
                if ($kodeBooking) {
                    $hasCondition ? $q->orWhere('kodebooking', $kodeBooking) : $q->where('kodebooking', $kodeBooking);
                    $hasCondition = true;
                }
                if (! $hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->orderByDesc('created_at')
            ->get()
            ->map(function (FileUploadPasien $berkas) use ($antrian) {
                $typeLower = strtolower((string) ($berkas->type ?? ''));
                $isKunjunganIni = ($antrian->kunjungan_id && (int) $berkas->kunjungan_id === (int) $antrian->kunjungan_id)
                    || ($antrian->id && (int) $berkas->antrian_id === (int) $antrian->id);

                return [
                    'id' => $berkas->id,
                    'nama' => (string) $berkas->nama,
                    'label' => $berkas->label ? (string) $berkas->label : null,
                    'type' => $typeLower ?: 'file',
                    'is_image' => in_array($typeLower, ['jpg', 'jpeg', 'png', 'webp'], true),
                    'is_pdf' => $typeLower === 'pdf',
                    'is_kunjungan_ini' => $isKunjunganIni,
                    'kode_kunjungan' => $berkas->kodekunjungan ?: ($berkas->kodebooking ?: null),
                    'fileurl' => $berkas->resolvedFileUrl() ?: null,
                    'created_at' => $berkas->created_at?->format('d/m/Y H:i'),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializePenunjangExpertise(Antrian $antrian): array
    {
        $currentAsesmen = AsesmenRajal::where('antrian_id', (string) $antrian->id)->first();
        $sudahDiisi = filled($currentAsesmen?->pemeriksaan_lab)
            || filled($currentAsesmen?->pemeriksaan_rad)
            || filled($currentAsesmen?->pemeriksaan_penunjang)
            || ! empty($currentAsesmen?->waktu_asesmen_penunjang);

        $norm = trim((string) ($antrian->norm ?: $antrian->kunjungan?->norm ?: ''));
        $lastAsesmen = null;
        if ($norm !== '') {
            $lastAsesmen = AsesmenRajal::where('norm', $norm)
                ->where('antrian_id', '!=', (string) $antrian->id)
                ->when($antrian->kodebooking, function ($query) use ($antrian) {
                    $query->where(function ($q) use ($antrian) {
                        $q->whereNull('kodebooking')
                            ->orWhere('kodebooking', '!=', $antrian->kodebooking);
                    });
                })
                ->where(function ($query) {
                    $query->where(fn ($q) => $q->whereNotNull('pemeriksaan_lab')->where('pemeriksaan_lab', '!=', ''))
                        ->orWhere(fn ($q) => $q->whereNotNull('pemeriksaan_rad')->where('pemeriksaan_rad', '!=', ''))
                        ->orWhere(fn ($q) => $q->whereNotNull('pemeriksaan_penunjang')->where('pemeriksaan_penunjang', '!=', ''));
                })
                ->orderByDesc('id')
                ->first();
        }

        $riwayatSumberTanggal = null;
        $riwayatSumberPetugas = null;
        if ($lastAsesmen) {
            $waktuSumber = $lastAsesmen->waktu_asesmen_penunjang
                ?? $lastAsesmen->waktu_asesmen_dokter
                ?? $lastAsesmen->waktu_asesmen_perawat
                ?? $lastAsesmen->updated_at
                ?? $lastAsesmen->created_at;
            $riwayatSumberTanggal = $waktuSumber
                ? Carbon::parse($waktuSumber)->format('d-m-Y H:i').' WIB'
                : null;
            $riwayatSumberPetugas = $lastAsesmen->pic_penunjang
                ?: ($lastAsesmen->pic_dokter ?: ($lastAsesmen->pic_perawat ?: null));
        }

        $waktuSimpan = $currentAsesmen?->waktu_asesmen_penunjang
            ? Carbon::parse($currentAsesmen->waktu_asesmen_penunjang)->format('d-m-Y H:i').' WIB'
            : null;
        $picSimpan = $currentAsesmen?->pic_penunjang
            ?: ($sudahDiisi ? ($currentAsesmen?->pic_perawat ?: $currentAsesmen?->pic_dokter) : null);

        $terisiDariRiwayat = ! $sudahDiisi && $lastAsesmen !== null;
        $source = $sudahDiisi ? $currentAsesmen : ($lastAsesmen ?: null);

        return [
            'sudah_diisi' => $sudahDiisi,
            'waktu_simpan' => $waktuSimpan,
            'pic_simpan' => $picSimpan,
            'pemeriksaan_lab' => (string) ($source?->pemeriksaan_lab ?? ''),
            'pemeriksaan_rad' => (string) ($source?->pemeriksaan_rad ?? ''),
            'pemeriksaan_penunjang' => (string) ($source?->pemeriksaan_penunjang ?? ''),
            'terisi_dari_riwayat' => $terisiDariRiwayat,
            'last_asesmen_id' => $lastAsesmen?->id,
            'riwayat_sumber_tanggal' => $riwayatSumberTanggal,
            'riwayat_sumber_petugas' => $riwayatSumberPetugas,
            'riwayat_expertise' => $lastAsesmen ? [
                'pemeriksaan_lab' => (string) ($lastAsesmen->pemeriksaan_lab ?? ''),
                'pemeriksaan_rad' => (string) ($lastAsesmen->pemeriksaan_rad ?? ''),
                'pemeriksaan_penunjang' => (string) ($lastAsesmen->pemeriksaan_penunjang ?? ''),
            ] : null,
        ];
    }

    private function berkasMilikAntrian(Antrian $antrian, FileUploadPasien $item): bool
    {
        $norm = trim((string) ($antrian->norm ?: $antrian->kunjungan?->norm ?: ''));
        if ($norm !== '' && (string) $item->norm === $norm) {
            return true;
        }

        $kunjunganId = $antrian->kunjungan_id ?? $antrian->kunjungan?->id;
        if ($kunjunganId && (int) $item->kunjungan_id === (int) $kunjunganId) {
            return true;
        }

        if ($antrian->id && (int) $item->antrian_id === (int) $antrian->id) {
            return true;
        }

        return (bool) ($antrian->kodebooking && (string) $item->kodebooking === (string) $antrian->kodebooking);
    }
}
