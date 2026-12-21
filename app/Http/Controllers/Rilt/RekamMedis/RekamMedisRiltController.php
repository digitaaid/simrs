<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\RekamMedis;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\AsesmenIgd;
use App\Models\Bed;
use App\Models\Dokter;
use App\Models\Jaminan;
use App\Models\Kunjungan;
use App\Models\KunjunganDiagnosa;
use App\Models\Unit;
use App\Services\SatusehatIgdBundleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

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
        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $jenisPasien = (string) $request->query('jenispasien', '');
        $sync = (string) $request->query('sync', '');
        $taskid = (string) $request->query('taskid', '');

        $rows = Antrian::with(['kunjungan.units', 'kunjungan.dokters', 'asesmenrajal', 'pic1'])
            ->when($tanggal !== '', fn ($q) => $q->where('tanggalperiksa', $tanggal))
            ->when($search !== '', fn ($q) => $q->filterSearchKeyword($search))
            ->when($jenisPasien !== '', fn ($q) => $q->where('jenispasien', $jenisPasien))
            ->when($sync === 'synced', fn ($q) => $q->where('sync_antrian', 1))
            ->when($sync === 'unsynced', fn ($q) => $q->where(fn ($sub) => $sub->whereNull('sync_antrian')->orWhere('sync_antrian', 0)))
            ->when($taskid === '7', fn ($q) => $q->where('taskid', 7))
            ->when($taskid === 'proses', fn ($q) => $q->whereBetween('taskid', [1, 6]))
            ->orderByDesc('tanggalperiksa')
            ->orderBy('nomorantrean')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Antrian $a) => [
                'id' => $a->id,
                'kodebooking' => $a->kodebooking,
                'nomorantrean' => $a->nomorantrean,
                'tanggalperiksa' => $a->tanggalperiksa,
                'norm' => $a->norm,
                'nama' => $a->nama,
                'jenispasien' => $a->jenispasien,
                'unit' => $a->kunjungan?->units?->nama ?? $a->kodepoli,
                'dokter' => $a->kunjungan?->dokters?->nama ?? $a->namadokter,
                'taskid' => (int) $a->taskid,
                'sync_antrian' => (bool) $a->sync_antrian,
                'asesmen_perawat' => $a->asesmenrajal?->status_asesmen_perawat,
                'asesmen_dokter' => $a->asesmenrajal?->status_asesmen_dokter,
                'taskid1' => $a->taskid1 ? Carbon::parse($a->taskid1)->format('Y-m-d\TH:i') : '',
                'taskid2' => $a->taskid2 ? Carbon::parse($a->taskid2)->format('Y-m-d\TH:i') : '',
                'taskid3' => $a->taskid3 ? Carbon::parse($a->taskid3)->format('Y-m-d\TH:i') : '',
                'taskid4' => $a->taskid4 ? Carbon::parse($a->taskid4)->format('Y-m-d\TH:i') : '',
                'taskid5' => $a->taskid5 ? Carbon::parse($a->taskid5)->format('Y-m-d\TH:i') : '',
                'taskid6' => $a->taskid6 ? Carbon::parse($a->taskid6)->format('Y-m-d\TH:i') : '',
                'taskid7' => $a->taskid7 ? Carbon::parse($a->taskid7)->format('Y-m-d\TH:i') : '',
                'keterangan' => $a->keterangan ?? '',
            ]);

        return Inertia::render('rekammedis/RekamMedisRajal', [
            'rows' => $rows,
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'search' => $search,
                'jenispasien' => $jenisPasien,
                'sync' => $sync,
                'taskid' => $taskid,
            ],
        ]);
    }

    /**
     * Halaman detail & proses Rekam Medis Rawat Jalan.
     */
    public function rajalEdit(string $kodebooking): Response
    {
        $antrian = Antrian::with([
            'kunjungan.jaminans', 'kunjungan.units', 'kunjungan.dokters',
            'pasien', 'asesmenrajal', 'layanans', 'resepobatdetails',
        ])->firstWhere('kodebooking', $kodebooking);

        abort_if(! $antrian, 404, 'Antrian tidak ditemukan.');

        return Inertia::render('rekammedis/RekamMedisRajalEdit', [
            'antrian' => [
                'id' => $antrian->id,
                'kodebooking' => $antrian->kodebooking,
                'nomorantrean' => $antrian->nomorantrean,
                'tanggalperiksa' => $antrian->tanggalperiksa,
                'norm' => $antrian->norm,
                'nama' => $antrian->nama,
                'nik' => $antrian->nik,
                'nomorkartu' => $antrian->nomorkartu,
                'nohp' => $antrian->nohp,
                'jenispasien' => $antrian->jenispasien,
                'taskid' => (int) $antrian->taskid,
                'unit' => $antrian->kunjungan?->units?->nama ?? $antrian->kodepoli,
                'dokter' => $antrian->kunjungan?->dokters?->nama ?? $antrian->namadokter,
                'jaminan' => $antrian->kunjungan?->jaminans?->nama ?? $antrian->kunjungan?->jaminan,
                'sep' => $antrian->kunjungan?->sep,
                'asesmen_perawat' => $antrian->asesmenrajal?->status_asesmen_perawat,
                'asesmen_dokter' => $antrian->asesmenrajal?->status_asesmen_dokter,
                'keluhan_utama' => $antrian->asesmenrajal?->keluhan_utama,
                'diagnosa_kerja' => $antrian->asesmenrajal?->diagnosa_kerja,
            ],
            'layanans' => $antrian->layanans->map(fn ($l) => [
                'id' => $l->id,
                'nama' => $l->nama,
                'tarif' => (float) ($l->harga ?? 0),
                'jumlah' => (int) ($l->jumlah ?? 1),
            ]),
            'reseps' => $antrian->resepobatdetails->map(fn ($r) => [
                'id' => $r->id,
                'nama' => $r->nama,
                'jumlah' => $r->jumlah,
                'aturan_pakai' => $r->frekuensi.' '.$r->waktu,
            ]),
        ]);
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
        ]);

        $antrian->taskid = (int) $data['taskid'];
        foreach ([1, 2, 3, 4, 5, 6, 7] as $num) {
            $field = 'taskid'.$num;
            $antrian->{$field} = ! empty($data[$field]) ? Carbon::parse($data[$field]) : null;
        }
        $antrian->keterangan = $data['keterangan'] ?: null;
        $antrian->user5 = $request->user()->id;
        $antrian->save();

        return back()->with('success', "TaskId antrian {$antrian->kodebooking} berhasil diperbarui.");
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

        $query = Antrian::where('taskid', '>=', 3)
            ->where('taskid', '!=', 99)
            ->leftJoin('asesmen_rajals', 'antrians.id', '=', 'asesmen_rajals.antrian_id')
            ->with(['kunjungan.units', 'kunjungan.dokters', 'layanans', 'asesmenrajal'])
            ->orderBy('asesmen_rajals.status_asesmen_perawat', 'asc')
            ->select('antrians.*');

        if ($search !== '' && $tanggal === '') {
            $query->where(fn ($q) => $q->where('antrians.nama', 'like', "%{$search}%")->orWhere('antrians.norm', 'like', "%{$search}%"))->limit(100);
        } else {
            $query->where('tanggalperiksa', $tanggal)
                ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('antrians.nama', 'like', "%{$search}%")->orWhere('antrians.norm', 'like', "%{$search}%")));
        }

        $rows = $query->get()->map(fn (Antrian $a) => [
            'id' => $a->id,
            'kodebooking' => $a->kodebooking,
            'nomorantrean' => $a->nomorantrean,
            'tanggalperiksa' => $a->tanggalperiksa,
            'norm' => $a->norm,
            'nama' => $a->nama,
            'unit' => $a->kunjungan?->units?->nama ?? $a->kodepoli,
            'dokter' => $a->kunjungan?->dokters?->nama ?? $a->namadokter,
            'sep' => $a->kunjungan?->sep,
            'taskid' => (int) $a->taskid,
            'sync_antrian' => (bool) $a->sync_antrian,
            'asesmen_perawat' => $a->asesmenrajal?->status_asesmen_perawat,
            'asesmen_dokter' => $a->asesmenrajal?->status_asesmen_dokter,
            'layanans_count' => $a->layanans->count(),
        ]);

        return Inertia::render('rekammedis/CasemixIndex', [
            'rows' => $rows,
            'filters' => ['tanggalperiksa' => $tanggal, 'search' => $search],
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

        $code = $lastRes->metadata->code ?? null;
        $msg = (string) ($lastRes->metadata->message ?? '');
        if ($code == 200 || str_contains($msg, 'sudah ada')) {
            $antrian->sync_antrian = 1;
            $antrian->user5 = $request->user()->id;
            $antrian->save();

            return back()->with('success', "Sinkronisasi Task ID antrian {$antrian->kodebooking} berhasil.");
        }

        return back()->with('error', $msg ?: 'Gagal sinkronisasi Task ID ke BPJS.');
    }
}
