<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Bpjs;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\PengaturanAntrian;
use App\Support\ApiAuditLogger;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class AntrianRiltController extends Controller
{
    public const TASK_LABELS = [
        1 => 'Mulai Waktu Tunggu Admisi',
        2 => 'Mulai Waktu Layan Admisi',
        3 => 'Mulai Waktu Tunggu Poli',
        4 => 'Mulai Waktu Layan Poli',
        5 => 'Selesai Layan Poli / Tunggu Farmasi',
        6 => 'Mulai Waktu Layan Farmasi',
        7 => 'Selesai Pelayanan Obat',
        99 => 'Batal Antrean',
    ];

    public function refPoliklinik(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        if ($request->boolean('refresh')) {
            Cache::forget('bpjs_antrian_ref_poli');
        }

        [$polikliniks, $errorMsg] = $this->fetchRefPoli();

        return Inertia::render('bpjs/antrian/RefPoliklinikIndex', [
            'polikliniks' => $polikliniks,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function refDokter(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        if ($request->boolean('refresh')) {
            Cache::forget('bpjs_antrian_ref_dokter');
        }

        [$dokters, $errorMsg] = $this->fetchRefDokter();

        return Inertia::render('bpjs/antrian/RefDokterIndex', [
            'dokters' => $dokters,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function refJadwalDokter(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $kodepoli = trim((string) $request->query('kodepoli', ''));
        $tanggal = trim((string) $request->query('tanggal', now()->format('Y-m-d')));
        [$polikliniks] = $this->fetchRefPoli();

        $jadwals = [];
        $errorMsg = null;

        if ($kodepoli !== '' && $tanggal !== '') {
            try {
                $res = (new AntrianController)->ref_jadwal_dokter(new Request([
                    'kodepoli' => $kodepoli,
                    'tanggal' => $tanggal,
                ]));
                if (($res->metadata->code ?? null) == 200) {
                    $jadwals = json_decode(json_encode($res->response ?? []), true) ?? [];
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Jadwal dokter tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/RefJadwalDokterIndex', [
            'polikliniks' => $polikliniks,
            'jadwals' => $jadwals,
            'filters' => ['kodepoli' => $kodepoli, 'tanggal' => $tanggal],
            'errorMsg' => $errorMsg,
        ]);
    }

    public function refPoliklinikFingerprint(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        if ($request->boolean('refresh')) {
            Cache::forget('bpjs_antrian_ref_poli_fp');
        }

        [$polikliniks, $errorMsg] = $this->fetchCachedRef(
            'bpjs_antrian_ref_poli_fp',
            fn () => (new AntrianController)->ref_poli_fingerprint(),
            'Gagal memuat referensi poliklinik fingerprint.',
        );

        return Inertia::render('bpjs/antrian/RefPoliklinikFingerprintIndex', [
            'polikliniks' => $polikliniks,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function refPesertaFingerprint(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $identitas = (string) $request->query('identitas', 'noka');
        $noidentitas = trim((string) $request->query('noidentitas', ''));
        $peserta = null;
        $errorMsg = null;

        if ($noidentitas !== '') {
            try {
                $res = (new AntrianController)->ref_pasien_fingerprint(new Request([
                    'identitas' => in_array($identitas, ['nik', 'noka'], true) ? $identitas : 'noka',
                    'noidentitas' => $noidentitas,
                ]));
                if (($res->metadata->code ?? null) == 200 && isset($res->response)) {
                    $tgllahir = ! empty($res->response->tgllahir)
                        ? Carbon::createFromTimestampMsUTC($res->response->tgllahir)
                            ->setTimezone('Asia/Jakarta')
                            ->format('Y-m-d')
                        : '-';
                    $peserta = [
                        'nik' => $res->response->nik ?? '-',
                        'nomorkartu' => $res->response->nomorkartu ?? '-',
                        'tgllahir' => $tgllahir,
                        'daftarfp' => $res->response->daftarfp ?? '-',
                    ];
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Data peserta fingerprint tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/RefPesertaFingerprintIndex', [
            'filters' => ['identitas' => $identitas, 'noidentitas' => $noidentitas],
            'peserta' => $peserta,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function listTaskid(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $kodebooking = trim((string) $request->query('kodebooking', ''));
        $taskid = [];
        $antrianInfo = null;
        $errorMsg = null;

        if ($kodebooking !== '') {
            $antrian = Antrian::query()->where('kodebooking', $kodebooking)->first();
            if ($antrian) {
                $antrianInfo = [
                    'kodebooking' => (string) $antrian->kodebooking,
                    'nama' => (string) ($antrian->nama ?? '-'),
                    'norm' => (string) ($antrian->norm ?? '-'),
                    'namapoli' => (string) ($antrian->namapoli ?? $antrian->kodepoli ?? '-'),
                    'namadokter' => (string) ($antrian->namadokter ?? '-'),
                    'jenispasien' => (string) ($antrian->jenispasien ?? '-'),
                    'taskid_lokal' => $antrian->taskid,
                    'lokal' => [
                        1 => $antrian->taskid1?->format('d/m/Y H:i:s'),
                        2 => $antrian->taskid2?->format('d/m/Y H:i:s'),
                        3 => $antrian->taskid3?->format('d/m/Y H:i:s'),
                        4 => $antrian->taskid4?->format('d/m/Y H:i:s'),
                        5 => $antrian->taskid5?->format('d/m/Y H:i:s'),
                        6 => $antrian->taskid6?->format('d/m/Y H:i:s'),
                        7 => $antrian->taskid7?->format('d/m/Y H:i:s'),
                    ],
                ];
            }

            try {
                $res = (new AntrianController)->taskid_antrean(new Request(['kodebooking' => $kodebooking]));
                if ((int) data_get($res, 'metadata.code') === 200) {
                    $raw = data_get($res, 'response', []);
                    $taskid = json_decode(json_encode($raw), true) ?? [];
                } else {
                    $errorMsg = (string) data_get($res, 'metadata.message', 'Task ID tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/ListTaskidIndex', [
            'kodebooking' => $kodebooking,
            'taskid' => $taskid,
            'antrianInfo' => $antrianInfo,
            'taskLabels' => self::TASK_LABELS,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function dashboardTanggal(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $waktu = in_array((string) $request->query('waktu', 'rs'), ['rs', 'server'], true)
            ? (string) $request->query('waktu', 'rs')
            : 'rs';

        $antrians = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            try {
                $res = (new AntrianController)->dashboard_tanggal(new Request([
                    'tanggal' => $tanggal,
                    'waktu' => $waktu,
                ]));
                if (($res->metadata->code ?? null) == 200) {
                    $antrians = json_decode(json_encode($res->response->list ?? []), true) ?? [];
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Data dashboard tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/DashboardTanggalIndex', [
            'filters' => ['tanggal' => $tanggal, 'waktu' => $waktu],
            'antrians' => $antrians,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function dashboardBulan(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m'));
        $waktu = in_array((string) $request->query('waktu', 'rs'), ['rs', 'server'], true)
            ? (string) $request->query('waktu', 'rs')
            : 'rs';

        $antrians = [];
        $errorMsg = null;

        if ($request->has('tanggal') && preg_match('/^\d{4}-\d{2}$/', $tanggal)) {
            [$tahun, $bulan] = explode('-', $tanggal);
            try {
                $res = (new AntrianController)->dashboard_bulan(new Request([
                    'waktu' => $waktu,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                ]));
                if (($res->metadata->code ?? null) == 200) {
                    $antrians = json_decode(json_encode($res->response->list ?? []), true) ?? [];
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Data dashboard bulanan tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/DashboardBulanIndex', [
            'filters' => ['tanggal' => $tanggal, 'waktu' => $waktu],
            'antrians' => $antrians,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function antreanTanggal(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $antrians = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            try {
                $res = (new AntrianController)->antrian_tanggal(new Request(['tanggal' => $tanggal]));
                if (($res->metadata->code ?? null) == 200) {
                    $antrians = $this->enrichNamaPasien(json_decode(json_encode($res->response ?? []), true) ?? []);
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Data antrian tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        [$polikliniks] = $this->fetchRefPoli();
        [$dokters] = $this->fetchRefDokter();

        return Inertia::render('bpjs/antrian/AntreanTanggalIndex', [
            'tanggal' => $tanggal,
            'polikliniks' => $polikliniks,
            'dokters' => $dokters,
            'antrians' => $antrians,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function antreanKodebooking(Request $request, ?string $kodebooking = null): Response
    {
        $this->authorize('bpjs-antrian');

        $kode = trim((string) ($request->query('kodebooking') ?: ($kodebooking === '*' ? '' : $kodebooking)));
        $antrian = null;
        $taskid = [];
        $errorMsg = null;

        if ($kode !== '') {
            try {
                $api = new AntrianController;
                $res = $api->antrian_kodebooking(new Request(['kodebooking' => $kode]));
                if (($res->metadata->code ?? null) == 200 && ! empty($res->response)) {
                    $antrian = json_decode(json_encode($res->response[0]), true);
                    $resTask = $api->taskid_antrean(new Request(['kodebooking' => $kode]));
                    if (($resTask->metadata->code ?? null) == 200) {
                        $taskid = json_decode(json_encode($resTask->response ?? []), true) ?? [];
                    }
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Antrian tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/AntreanKodebookingIndex', [
            'kodebooking' => $kode,
            'antrian' => $antrian,
            'taskid' => $taskid,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function antreanBelumLayani(): Response
    {
        $this->authorize('bpjs-antrian');

        $antrians = [];
        $errorMsg = null;

        try {
            $res = (new AntrianController)->antrian_belum_dilayani(new Request);
            if (($res->metadata->code ?? null) == 200) {
                $antrians = $this->enrichNamaPasien(json_decode(json_encode($res->response ?? []), true) ?? []);
            } else {
                $errorMsg = (string) ($res->metadata->message ?? 'Gagal memuat antrean belum dilayani.');
            }
        } catch (\Throwable $e) {
            $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
        }

        [$polikliniks] = $this->fetchRefPoli();
        [$dokters] = $this->fetchRefDokter();

        return Inertia::render('bpjs/antrian/AntreanBelumLayaniIndex', [
            'polikliniks' => $polikliniks,
            'dokters' => $dokters,
            'antrians' => $antrians,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function antreanDokter(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $kodepoli = trim((string) $request->query('kodepoli', ''));
        $kodedokter = trim((string) $request->query('kodedokter', ''));
        $hari = trim((string) $request->query('hari', ''));
        $jampraktek = trim((string) $request->query('jampraktek', ''));

        [$polikliniks] = $this->fetchRefPoli();
        [$dokters] = $this->fetchRefDokter();
        $jadwalDokters = JadwalDokter::query()
            ->select([
                'kodepoli',
                'kodesubspesialis',
                'kodedokter',
                'hari',
                'namahari',
                'jampraktek',
                'kapasitas',
                'libur',
            ])
            ->whereNotNull('jampraktek')
            ->where('jampraktek', '!=', '')
            ->orderBy('hari')
            ->orderBy('jampraktek')
            ->get()
            ->map(fn (JadwalDokter $jadwal): array => [
                'kodepoli' => (string) ($jadwal->kodepoli ?? ''),
                'kodesubspesialis' => (string) ($jadwal->kodesubspesialis ?? ''),
                'kodedokter' => (string) ($jadwal->kodedokter ?? ''),
                'hari' => (string) ($jadwal->hari ?? ''),
                'namahari' => (string) ($jadwal->namahari ?? ''),
                'jampraktek' => (string) ($jadwal->jampraktek ?? ''),
                'kapasitas' => (int) ($jadwal->kapasitas ?? 0),
                'libur' => (bool) ($jadwal->libur ?? false),
            ])
            ->values()
            ->all();

        $antrians = [];
        $errorMsg = null;

        if ($kodepoli !== '' && $kodedokter !== '' && $hari !== '' && $jampraktek !== '') {
            try {
                $res = (new AntrianController)->antrian_poliklinik(new Request([
                    'kodepoli' => $kodepoli,
                    'kodedokter' => $kodedokter,
                    'hari' => $hari,
                    'jampraktek' => $jampraktek,
                ]));
                if (($res->metadata->code ?? null) == 200) {
                    $antrians = json_decode(json_encode($res->response ?? []), true) ?? [];
                } else {
                    $errorMsg = (string) ($res->metadata->message ?? 'Antrean dokter tidak ditemukan.');
                }
            } catch (\Throwable $e) {
                $errorMsg = 'Gagal menghubungi BPJS Antrian: '.$e->getMessage();
            }
        }

        return Inertia::render('bpjs/antrian/AntreanDokterIndex', [
            'filters' => [
                'kodepoli' => $kodepoli,
                'kodedokter' => $kodedokter,
                'hari' => $hari,
                'jampraktek' => $jampraktek,
            ],
            'polikliniks' => $polikliniks,
            'dokters' => $dokters,
            'jadwalDokters' => $jadwalDokters,
            'antrians' => $antrians,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function detailKodebooking(Request $request): JsonResponse
    {
        $this->authorize('bpjs-antrian');

        $kode = trim((string) $request->input('kodebooking', ''));
        if ($kode === '') {
            return response()->json(['ok' => false, 'message' => 'Kodebooking wajib diisi.'], 422);
        }

        try {
            $api = new AntrianController;
            $res = $api->antrian_kodebooking(new Request(['kodebooking' => $kode]));
            if (($res->metadata->code ?? null) != 200 || empty($res->response)) {
                return response()->json(['ok' => false, 'message' => $res->metadata->message ?? 'Detail antrian tidak ditemukan.'], 404);
            }
            $resTask = $api->taskid_antrean(new Request(['kodebooking' => $kode]));

            return response()->json([
                'ok' => true,
                'antrian' => json_decode(json_encode($res->response[0]), true),
                'taskid' => ($resTask->metadata->code ?? null) == 200
                    ? (json_decode(json_encode($resTask->response ?? []), true) ?? [])
                    : [],
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal memuat detail kodebooking Antrian BPJS.', [
                'exception' => $e::class,
                'code' => $e->getCode(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Terjadi kesalahan saat memuat detail antrian BPJS.',
            ], 500);
        }
    }

    public function pengaturan(): Response
    {
        $this->authorize('bpjs-antrian');

        $user = auth()->user();
        $pengaturan = PengaturanAntrian::query()->first();
        $rawUserKey = (string) ($pengaturan->userKey ?? '');
        $rawSecretKey = (string) ($pengaturan->secretKey ?? '');
        $hasUserKey = $rawUserKey !== '';
        $hasSecretKey = $rawSecretKey !== '';

        return Inertia::render('bpjs/antrian/PengaturanAntrianIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan->baseUrl ?? ''),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'userKey' => '',
                'secretKey' => '',
                'syncron_antrian' => (bool) ($pengaturan->syncron_antrian ?? false),
            ],
            'credentials' => [
                'hasUserKey' => $hasUserKey,
                'hasSecretKey' => $hasSecretKey,
                'maskedUserKey' => $hasUserKey ? ApiAuditLogger::maskIdentifier($rawUserKey) : '',
                'maskedSecretKey' => $hasSecretKey ? ApiAuditLogger::maskIdentifier($rawSecretKey) : '',
                'canReveal' => $user !== null && $user->hasAnyRole(['Super Admin', 'Admin Super']),
            ],
        ]);
    }

    public function updatePengaturan(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-antrian');

        $pengaturan = PengaturanAntrian::query()->first() ?? new PengaturanAntrian;
        $rules = [
            'nama' => 'required|string',
            'kode' => 'required|string',
            'baseUrl' => 'required|url',
            'authUrl' => 'nullable|string',
            'userKey' => (! $pengaturan->exists || blank($pengaturan->userKey)) ? 'required|string' : 'nullable|string',
            'secretKey' => (! $pengaturan->exists || blank($pengaturan->secretKey)) ? 'required|string' : 'nullable|string',
            'syncron_antrian' => 'boolean',
        ];
        $validated = $request->validate($rules);

        $user = auth()->user();
        $pengaturan->nama = trim($validated['nama']);
        $pengaturan->kode = trim($validated['kode']);
        $pengaturan->baseUrl = trim($validated['baseUrl']);
        $pengaturan->authUrl = trim((string) ($validated['authUrl'] ?? ''));
        $newUserKey = trim((string) ($validated['userKey'] ?? ''));
        $newSecretKey = trim((string) ($validated['secretKey'] ?? ''));
        if ($newUserKey !== '') {
            $pengaturan->userKey = $newUserKey;
        }
        if ($newSecretKey !== '') {
            $pengaturan->secretKey = $newSecretKey;
        }
        if (array_key_exists('syncron_antrian', $validated) && Schema::hasColumn('pengaturan_antrians', 'syncron_antrian')) {
            $pengaturan->syncron_antrian = (bool) $validated['syncron_antrian'];
        }
        $pengaturan->save();

        activity('Update Pengaturan Antrian BPJS')
            ->causedBy($user)
            ->log('User '.$user->name.' telah memperbaharui pengaturan Antrian BPJS');

        return back()->with('success', 'Pengaturan Antrian BPJS berhasil disimpan!');
    }

    public function revealKredensial(Request $request): JsonResponse
    {
        $this->authorize('bpjs-antrian');

        $validated = $request->validate([
            'field' => 'required|in:userKey,secretKey',
            'action' => 'required|in:lihat,salin',
        ]);

        $user = auth()->user();
        $field = $validated['field'];
        $action = $validated['action'];
        $fieldLabel = $field === 'userKey' ? 'User Key' : 'Secret Key';
        $actionLabel = $action === 'lihat' ? 'melihat' : 'menyalin';

        if (! $user || ! $user->hasAnyRole(['Super Admin', 'Admin Super'])) {
            if ($user) {
                activity('Keamanan - Lihat Kredensial BPJS Antrian')
                    ->causedBy($user)
                    ->withProperties([
                        'module' => 'BPJS Antrian',
                        'field' => $field,
                        'action' => $action,
                        'authorized' => false,
                    ])
                    ->log("Percobaan tidak sah {$actionLabel} {$fieldLabel} pada pengaturan BPJS Antrian");
            }

            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak memiliki izin untuk melihat nilai penuh kredensial ini.',
            ], 403);
        }

        $pengaturan = PengaturanAntrian::query()->first();
        $value = (string) ($pengaturan?->getAttribute($field) ?? '');
        if ($value === '') {
            return response()->json([
                'ok' => false,
                'message' => "{$fieldLabel} belum tersimpan.",
            ], 404);
        }

        activity('Akses Kredensial Antrian BPJS')
            ->causedBy($user)
            ->withProperties([
                'field' => $field,
                'action' => $action,
                'authorized' => true,
            ])
            ->log('User '.$user->name.' telah '.$actionLabel.' '.$fieldLabel.' Antrian BPJS');

        return response()->json([
            'ok' => true,
            'field' => $field,
            'value' => $value,
        ]);
    }

    public function testKoneksi(): JsonResponse
    {
        $this->authorize('bpjs-antrian');
        $start = microtime(true);

        try {
            $res = (new AntrianController)->ref_poli();
            $code = (int) data_get($res, 'metadata.code', 500);
            $message = (string) data_get($res, 'metadata.message', 'Tidak ada respons dari server BPJS');
        } catch (\Throwable $th) {
            $code = 500;
            $message = 'Gagal menghubungi Antrian BPJS: '.$th->getMessage();
        }

        return response()->json([
            'ok' => $code === 200,
            'code' => $code,
            'message' => $message,
            'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    public function logAksesKredensial(Request $request): JsonResponse
    {
        $this->authorize('bpjs-antrian');

        $validated = $request->validate([
            'field' => 'required|in:userKey,secretKey',
            'action' => 'required|in:lihat,salin',
        ]);

        $fieldLabel = $validated['field'] === 'userKey' ? 'User Key' : 'Secret Key';
        $actionLabel = $validated['action'] === 'lihat' ? 'melihat' : 'menyalin';
        $user = auth()->user();

        activity('Akses Kredensial Antrian BPJS')
            ->causedBy($user)
            ->withProperties([
                'field' => $validated['field'],
                'action' => $validated['action'],
            ])
            ->log('User '.$user->name.' telah '.$actionLabel.' '.$fieldLabel.' Antrian BPJS');

        return response()->json(['ok' => true]);
    }

    /**
     * Lengkapi nama pasien dari tabel lokal pasiens tanpa N+1 query.
     *
     * @param  array<int, array<string, mixed>>  $antrians
     * @return array<int, array<string, mixed>>
     */
    private function enrichNamaPasien(array $antrians): array
    {
        if ($antrians === []) {
            return [];
        }

        $norms = [];
        $nokas = [];
        $niks = [];

        foreach ($antrians as $item) {
            $norm = trim((string) ($item['norekammedis'] ?? ''));
            $noka = trim((string) ($item['nokapst'] ?? ''));
            $nik = trim((string) ($item['nik'] ?? ''));
            if ($norm !== '') {
                $norms[$norm] = true;
            }
            if ($noka !== '') {
                $nokas[$noka] = true;
            }
            if ($nik !== '') {
                $niks[$nik] = true;
            }
        }

        $namaByNorm = [];
        $namaByNoka = [];
        $namaByNik = [];

        if ($norms !== [] || $nokas !== [] || $niks !== []) {
            $pasiens = Pasien::query()
                ->select(['norm', 'nomorkartu', 'nik', 'nama'])
                ->whereNotNull('nama')
                ->where('nama', '!=', '')
                ->where(function ($query) use ($norms, $nokas, $niks): void {
                    $hasCondition = false;
                    if ($norms !== []) {
                        $query->whereIn('norm', array_keys($norms));
                        $hasCondition = true;
                    }
                    if ($nokas !== []) {
                        $query->{$hasCondition ? 'orWhereIn' : 'whereIn'}('nomorkartu', array_keys($nokas));
                        $hasCondition = true;
                    }
                    if ($niks !== []) {
                        $query->{$hasCondition ? 'orWhereIn' : 'whereIn'}('nik', array_keys($niks));
                    }
                })
                ->get();

            foreach ($pasiens as $pasien) {
                $norm = trim((string) ($pasien->norm ?? ''));
                $noka = trim((string) ($pasien->nomorkartu ?? ''));
                $nik = trim((string) ($pasien->nik ?? ''));
                $nama = trim((string) ($pasien->nama ?? ''));
                if ($norm !== '' && $nama !== '' && ! isset($namaByNorm[$norm])) {
                    $namaByNorm[$norm] = $nama;
                }
                if ($noka !== '' && $nama !== '' && ! isset($namaByNoka[$noka])) {
                    $namaByNoka[$noka] = $nama;
                }
                if ($nik !== '' && $nama !== '' && ! isset($namaByNik[$nik])) {
                    $namaByNik[$nik] = $nama;
                }
            }
        }

        foreach ($antrians as &$item) {
            $norm = trim((string) ($item['norekammedis'] ?? ''));
            $noka = trim((string) ($item['nokapst'] ?? ''));
            $nik = trim((string) ($item['nik'] ?? ''));

            $resolved = $namaByNorm[$norm]
                ?? $namaByNoka[$noka]
                ?? $namaByNik[$nik]
                ?? null;

            if ($resolved !== null) {
                $item['nama'] = (string) $resolved;
            }
        }
        unset($item);

        return $antrians;
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: string|null}
     */
    private function fetchRefPoli(): array
    {
        return $this->fetchCachedRef(
            'bpjs_antrian_ref_poli',
            fn () => (new AntrianController)->ref_poli(),
            'Gagal memuat referensi poliklinik BPJS.',
        );
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: string|null}
     */
    private function fetchRefDokter(): array
    {
        return $this->fetchCachedRef(
            'bpjs_antrian_ref_dokter',
            fn () => (new AntrianController)->ref_dokter(),
            'Gagal memuat referensi dokter BPJS.',
        );
    }

    /**
     * @param  callable(): mixed  $fetcher
     * @return array{0: array<int, array<string, mixed>>, 1: string|null}
     */
    private function fetchCachedRef(string $cacheKey, callable $fetcher, string $fallbackMessage): array
    {
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return [json_decode(json_encode($cached), true) ?? [], null];
        }

        try {
            $res = $fetcher();
            if (($res->metadata->code ?? null) == 200 && is_array($res->response ?? null)) {
                $data = json_decode(json_encode($res->response), true) ?? [];
                Cache::put($cacheKey, $data, now()->addMinutes(30));

                return [$data, null];
            }

            return [[], (string) ($res->metadata->message ?? $fallbackMessage)];
        } catch (\Throwable $e) {
            Log::error('Gagal memuat referensi BPJS Antrian.', [
                'cache_key' => $cacheKey,
                'exception' => $e::class,
                'code' => $e->getCode(),
            ]);

            return [[], 'Gagal menghubungi layanan BPJS Antrian.'];
        }
    }
}
