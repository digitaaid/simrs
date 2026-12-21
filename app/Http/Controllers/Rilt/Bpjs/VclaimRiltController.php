<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Bpjs;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Models\PengaturanVclaim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VclaimRiltController extends Controller
{
    public function lpk(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $jenispelayanan = in_array((string) $request->query('jenispelayanan', '2'), ['1', '2'], true)
            ? (string) $request->query('jenispelayanan', '2')
            : '2';

        $lpks = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            [$res, $errorMsg] = $this->callVclaim('data_lpk', [
                'tanggal' => $tanggal,
                'jenispelayanan' => $jenispelayanan,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $items = data_get($res, 'response.lpk.list') ?? data_get($res, 'response.list', []);
                $lpks = $this->toArrayList($items);
            }
        }

        return Inertia::render('bpjs/vclaim/LpkIndex', [
            'filters' => ['tanggal' => $tanggal, 'jenispelayanan' => $jenispelayanan],
            'lpks' => $lpks,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function monitoringDataKunjungan(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $jenispelayanan = in_array((string) $request->query('jenispelayanan', '2'), ['1', '2'], true)
            ? (string) $request->query('jenispelayanan', '2')
            : '2';

        $kunjungans = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            [$res, $errorMsg] = $this->callVclaim('monitoring_data_kunjungan', [
                'jenispelayanan' => $jenispelayanan,
                'tanggal' => $tanggal,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $kunjungans = $this->toArrayList(data_get($res, 'response.sep', []));
            }
        }

        return Inertia::render('bpjs/vclaim/MonitoringDataKunjunganIndex', [
            'filters' => ['tanggal' => $tanggal, 'jenispelayanan' => $jenispelayanan],
            'kunjungans' => $kunjungans,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function monitoringDataKlaim(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $jenispelayanan = in_array((string) $request->query('jenispelayanan', '2'), ['1', '2'], true)
            ? (string) $request->query('jenispelayanan', '2')
            : '2';
        $statusklaim = in_array((string) $request->query('statusklaim', '1'), ['1', '2', '3'], true)
            ? (string) $request->query('statusklaim', '1')
            : '1';

        $klaims = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            [$res, $errorMsg] = $this->callVclaim('monitoring_data_klaim', [
                'jenisPelayanan' => $jenispelayanan,
                'tanggalPulang' => $tanggal,
                'statusKlaim' => $statusklaim,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $klaims = $this->toArrayList(data_get($res, 'response.klaim', []));
            }
        }

        return Inertia::render('bpjs/vclaim/MonitoringDataKlaimIndex', [
            'filters' => [
                'tanggal' => $tanggal,
                'jenispelayanan' => $jenispelayanan,
                'statusklaim' => $statusklaim,
            ],
            'klaims' => $klaims,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function monitoringPelayananPeserta(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $nomorkartu = trim((string) $request->query('nomorkartu', ''));
        $tanggalMulai = (string) $request->query('tanggalMulai', now()->subDays(90)->format('Y-m-d'));
        $tanggalAkhir = (string) $request->query('tanggalAkhir', now()->format('Y-m-d'));

        $histori = [];
        $errorMsg = null;

        if ($nomorkartu !== '') {
            [$res, $errorMsg] = $this->callVclaim('monitoring_pelayanan_peserta', [
                'nomorkartu' => $nomorkartu,
                'tanggalMulai' => $tanggalMulai,
                'tanggalAkhir' => $tanggalAkhir,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $histori = $this->toArrayList(data_get($res, 'response.histori', []));
            }
        }

        return Inertia::render('bpjs/vclaim/MonitoringPelayananPesertaIndex', [
            'filters' => [
                'nomorkartu' => $nomorkartu,
                'tanggalMulai' => $tanggalMulai,
                'tanggalAkhir' => $tanggalAkhir,
            ],
            'histori' => $histori,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function monitoringKlaimJasaRaharja(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggalmulai = (string) $request->query('tanggalmulai', now()->startOfMonth()->format('Y-m-d'));
        $tanggalakhir = (string) $request->query('tanggalakhir', now()->format('Y-m-d'));
        $jenispelayanan = in_array((string) $request->query('jenispelayanan', '2'), ['1', '2'], true)
            ? (string) $request->query('jenispelayanan', '2')
            : '2';

        $jaminans = [];
        $errorMsg = null;

        if ($request->has('tanggalmulai')) {
            [$res, $errorMsg] = $this->callVclaim('monitoring_klaim_jasaraharja', [
                'jenisPelayanan' => $jenispelayanan,
                'tanggalMulai' => $tanggalmulai,
                'tanggalAkhir' => $tanggalakhir,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $items = data_get($res, 'response.jaminan') ?? data_get($res, 'response.sep', []);
                $jaminans = $this->toArrayList($items);
            }
        }

        return Inertia::render('bpjs/vclaim/MonitoringKlaimJasaRaharjaIndex', [
            'filters' => [
                'tanggalmulai' => $tanggalmulai,
                'tanggalakhir' => $tanggalakhir,
                'jenispelayanan' => $jenispelayanan,
            ],
            'jaminans' => $jaminans,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function pesertaBpjs(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $mode = (string) $request->query('mode', 'noka');
        $nomor = trim((string) $request->query('nomor', ''));

        $peserta = null;
        $errorMsg = null;

        if ($nomor !== '') {
            $endpoint = $mode === 'nik' ? 'peserta_nik' : 'peserta_nomorkartu';
            $params = $mode === 'nik'
                ? ['nik' => $nomor, 'tanggal' => $tanggal]
                : ['nomorkartu' => $nomor, 'tanggal' => $tanggal];

            [$res, $errorMsg] = $this->callVclaim($endpoint, $params);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $data = data_get($res, 'response.peserta');
                $peserta = $data ? json_decode(json_encode($data), true) : null;
            }
        }

        return Inertia::render('bpjs/vclaim/PesertaBpjsIndex', [
            'filters' => ['tanggal' => $tanggal, 'mode' => $mode, 'nomor' => $nomor],
            'peserta' => $peserta,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function prb(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tglMulai = (string) $request->query('tglMulai', now()->startOfMonth()->format('Y-m-d'));
        $tglAkhir = (string) $request->query('tglAkhir', now()->format('Y-m-d'));
        $prbList = [];
        $errorMsg = null;

        if ($request->has('tglMulai')) {
            [$res, $errorMsg] = $this->callVclaim('prb_tanggal', [
                'tglMulai' => $tglMulai,
                'tglAkhir' => $tglAkhir,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $prbList = $this->toArrayList(data_get($res, 'response.prb.list', []));
            }
        }

        return Inertia::render('bpjs/vclaim/PrbIndex', [
            'filters' => ['tglMulai' => $tglMulai, 'tglAkhir' => $tglAkhir],
            'prbList' => $prbList,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function prbAction(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $action = (string) $request->input('action', '');

        if ($action === 'detail') {
            [$res, $err] = $this->callVclaim('prb_nomor', [
                'noSrb' => trim((string) $request->input('noSrb', '')),
                'noSep' => trim((string) $request->input('noSep', '')),
            ]);

            return response()->json([
                'ok' => $err === null && data_get($res, 'metadata.code') == 200,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
                'detail' => data_get($res, 'response.prb') ? json_decode(json_encode(data_get($res, 'response.prb')), true) : null,
            ]);
        }

        if ($action === 'potensi') {
            [$res, $err] = $this->callVclaim('prb_potensi', [
                'tahun' => trim((string) $request->input('tahun', now()->format('Y'))),
                'bulan' => trim((string) $request->input('bulan', now()->format('m'))),
            ]);

            return response()->json([
                'ok' => $err === null && data_get($res, 'metadata.code') == 200,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
                'list' => $this->toArrayList(data_get($res, 'response.list', [])),
            ]);
        }

        if ($action === 'delete') {
            [$res, $err] = $this->callVclaim('prb_delete', [
                'noSrb' => trim((string) $request->input('noSrb', '')),
                'noSep' => trim((string) $request->input('noSep', '')),
                'user' => auth()->user()->name ?? 'admin',
            ]);

            return response()->json([
                'ok' => $err === null && data_get($res, 'metadata.code') == 200,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'PRB dihapus.'),
            ]);
        }

        return response()->json(['ok' => false, 'message' => 'Aksi tidak dikenal.'], 422);
    }

    public function referensi(): Response
    {
        $this->authorize('bpjs-vclaim');

        return Inertia::render('bpjs/vclaim/ReferensiIndex', [
            'today' => now()->format('Y-m-d'),
        ]);
    }

    public function referensiSearch(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $type = (string) $request->input('type', '');
        $q = trim((string) $request->input('q', ''));
        $extra = $request->input('extra', []);

        $map = [
            'diagnosa' => ['ref_diagnosa', ['diagnosa' => $q], 'response.diagnosa'],
            'procedure' => ['ref_procedure', ['procedure' => $q], 'response.procedure'],
            'poliklinik' => ['ref_poliklinik', ['poliklinik' => $q], 'response.poli'],
            'faskes' => ['ref_faskes', ['nama' => $q, 'jenisfaskes' => (string) ($extra['jenisfaskes'] ?? '2')], 'response.faskes'],
            'dokter' => ['ref_dpjp', [
                'jenispelayanan' => (string) ($extra['jenispelayanan'] ?? '2'),
                'tanggal' => (string) ($extra['tanggal'] ?? now()->format('Y-m-d')),
                'kodespesialis' => $q,
            ], 'response.list'],
            'provinsi' => ['ref_provinsi', [], 'response.list'],
            'kabupaten' => ['ref_kabupaten', ['kodepropinsi' => $q], 'response.list'],
            'kecamatan' => ['ref_kecamatan', ['kodekabupaten' => $q], 'response.list'],
        ];

        if (! isset($map[$type])) {
            return response()->json(['ok' => false, 'message' => 'Tipe referensi tidak didukung.', 'items' => []], 422);
        }

        [$method, $params, $path] = $map[$type];
        [$res, $err] = $this->callVclaim($method, $params);

        return response()->json([
            'ok' => $err === null && data_get($res, 'metadata.code') == 200,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $this->toArrayList(data_get($res, $path, [])),
        ]);
    }

    public function suratKontrol(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $formatfilter = in_array((string) $request->query('formatfilter', '2'), ['1', '2'], true)
            ? (string) $request->query('formatfilter', '2')
            : '2';
        $tanggalAwal = (string) $request->query('tanggalAwal', now()->startOfMonth()->format('Y-m-d'));
        $tanggalAkhir = (string) $request->query('tanggalAkhir', now()->format('Y-m-d'));

        $suratkontrols = [];
        $errorMsg = null;

        if ($request->has('tanggalAwal')) {
            [$res, $errorMsg] = $this->callVclaim('suratkontrol_tanggal', [
                'formatfilter' => $formatfilter,
                'tanggalAwal' => $tanggalAwal,
                'tanggalAkhir' => $tanggalAkhir,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $suratkontrols = $this->toArrayList(data_get($res, 'response.list', []));
            }
        }

        return Inertia::render('bpjs/vclaim/SuratKontrolIndex', [
            'filters' => [
                'formatfilter' => $formatfilter,
                'tanggalAwal' => $tanggalAwal,
                'tanggalAkhir' => $tanggalAkhir,
            ],
            'suratkontrols' => $suratkontrols,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function suratKontrolDelete(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSuratKontrol = trim((string) $request->input('noSuratKontrol', ''));
        if ($noSuratKontrol === '') {
            return back()->with('error', 'Nomor Surat Kontrol wajib diisi.');
        }

        [$res, $err] = $this->callVclaim('suratkontrol_delete', [
            'noSuratKontrol' => $noSuratKontrol,
            'user' => auth()->user()->name ?? 'admin',
        ]);

        if ($err === null && data_get($res, 'metadata.code') == 200) {
            return back()->with('success', "Surat Kontrol {$noSuratKontrol} berhasil dihapus.");
        }

        return back()->with('error', $err ?? 'Gagal menghapus Surat Kontrol.');
    }

    public function rujukan(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $asalFaskes = in_array((string) $request->query('asalFaskes', '1'), ['1', '2'], true)
            ? (string) $request->query('asalFaskes', '1')
            : '1';
        $mode = (string) $request->query('mode', 'nomor');
        $query = trim((string) $request->query('query', ''));
        $tglMulai = (string) $request->query('tglMulai', now()->startOfMonth()->format('Y-m-d'));
        $tglAkhir = (string) $request->query('tglAkhir', now()->format('Y-m-d'));

        $rujukans = [];
        $rujukanKeluars = [];
        $errorMsg = null;

        if ($mode === 'keluar' && $request->has('tglMulai')) {
            [$res, $errorMsg] = $this->callVclaim('list_rujukan_keluar', [
                'tglMulai' => $tglMulai,
                'tglAkhir' => $tglAkhir,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $rujukanKeluars = $this->toArrayList(data_get($res, 'response.list', []));
            }
        } elseif ($query !== '') {
            if ($mode === 'kartu') {
                $endpoint = $asalFaskes === '1' ? 'rujukan_peserta' : 'rujukan_rs_peserta';
                [$res, $errorMsg] = $this->callVclaim($endpoint, ['nomorkartu' => $query]);
                if ($res && data_get($res, 'metadata.code') == 200) {
                    $rujukans = $this->toArrayList(data_get($res, 'response.rujukan', []));
                }
            } else {
                $endpoint = $asalFaskes === '1' ? 'rujukan_nomor' : 'rujukan_rs_nomor';
                [$res, $errorMsg] = $this->callVclaim($endpoint, ['nomorrujukan' => $query]);
                if ($res && data_get($res, 'metadata.code') == 200 && data_get($res, 'response.rujukan')) {
                    $rujukans = [json_decode(json_encode(data_get($res, 'response.rujukan')), true)];
                }
            }
        }

        return Inertia::render('bpjs/vclaim/RujukanIndex', [
            'filters' => [
                'asalFaskes' => $asalFaskes,
                'mode' => $mode,
                'query' => $query,
                'tglMulai' => $tglMulai,
                'tglAkhir' => $tglAkhir,
            ],
            'rujukans' => $rujukans,
            'rujukanKeluars' => $rujukanKeluars,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function sep(Request $request): Response
    {
        $this->authorize('bpjs-vclaim');

        $tanggal = (string) $request->query('tanggal', now()->format('Y-m-d'));
        $jenispelayanan = in_array((string) $request->query('jenispelayanan', '2'), ['1', '2'], true)
            ? (string) $request->query('jenispelayanan', '2')
            : '2';

        $kunjungans = [];
        $errorMsg = null;

        if ($request->has('tanggal')) {
            [$res, $errorMsg] = $this->callVclaim('monitoring_data_kunjungan', [
                'jenispelayanan' => $jenispelayanan,
                'tanggal' => $tanggal,
            ]);
            if ($res && data_get($res, 'metadata.code') == 200) {
                $kunjungans = $this->toArrayList(data_get($res, 'response.sep', []));
            }
        }

        return Inertia::render('bpjs/vclaim/SepIndex', [
            'filters' => ['tanggal' => $tanggal, 'jenispelayanan' => $jenispelayanan],
            'kunjungans' => $kunjungans,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function sepDetail(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSep = trim((string) $request->input('noSep', ''));
        if ($noSep === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor SEP wajib diisi.'], 422);
        }

        [$res, $err] = $this->callVclaim('sep_nomor', ['noSep' => $noSep]);

        return response()->json([
            'ok' => $err === null && data_get($res, 'metadata.code') == 200,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'detail' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepUpdatePulang(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'statusPulang' => 'required|in:1,3,4,5',
            'tglPulang' => 'required|date',
            'noSuratMeninggal' => 'nullable|string',
            'tglMeninggal' => 'nullable|date',
            'noLPManual' => 'nullable|string',
        ]);

        [$res, $err] = $this->callVclaim('sep_update_tanggal_pulang', [
            'noSep' => $validated['noSep'],
            'statusPulang' => $validated['statusPulang'],
            'tglPulang' => $validated['tglPulang'],
            'noSuratMeninggal' => $validated['noSuratMeninggal'] ?? '',
            'tglMeninggal' => $validated['tglMeninggal'] ?? '',
            'noLPManual' => $validated['noLPManual'] ?? '',
            'user' => auth()->user()->name ?? 'admin',
        ]);

        if ($err === null && data_get($res, 'metadata.code') == 200) {
            return back()->with('success', 'Tanggal pulang SEP berhasil diperbarui.');
        }

        return back()->with('error', $err ?? 'Gagal memperbarui tanggal pulang SEP.');
    }

    public function sepDelete(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSep = trim((string) $request->input('noSep', ''));
        if ($noSep === '') {
            return back()->with('error', 'Nomor SEP wajib diisi.');
        }

        [$res, $err] = $this->callVclaim('sep_delete', [
            'noSep' => $noSep,
            'user' => auth()->user()->name ?? 'admin',
        ]);

        if ($err === null && data_get($res, 'metadata.code') == 200) {
            return back()->with('success', "SEP {$noSep} berhasil dihapus.");
        }

        return back()->with('error', $err ?? 'Gagal menghapus SEP.');
    }

    public function pengaturan(): Response
    {
        $this->authorize('bpjs-vclaim');

        $pengaturan = PengaturanVclaim::query()->first();

        return Inertia::render('bpjs/vclaim/PengaturanVclaimIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan->baseUrl ?? ''),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'userKey' => (string) ($pengaturan->userKey ?? ''),
                'secretKey' => (string) ($pengaturan->secretKey ?? ''),
            ],
        ]);
    }

    public function updatePengaturan(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string',
            'baseUrl' => 'required|url',
            'authUrl' => 'nullable|string',
            'userKey' => 'required|string',
            'secretKey' => 'required|string',
        ]);

        $user = auth()->user();
        $pengaturan = PengaturanVclaim::query()->first() ?? new PengaturanVclaim;
        $pengaturan->nama = trim($validated['nama']);
        $pengaturan->kode = trim($validated['kode']);
        $pengaturan->baseUrl = trim($validated['baseUrl']);
        $pengaturan->authUrl = trim((string) ($validated['authUrl'] ?? ''));
        $pengaturan->userKey = trim($validated['userKey']);
        $pengaturan->secretKey = trim($validated['secretKey']);
        $pengaturan->save();

        activity('Update Pengaturan Vclaim')
            ->causedBy($user)
            ->log('User '.$user->name.' telah memperbaharui pengaturan vclaim');

        return back()->with('success', 'Pengaturan VClaim berhasil disimpan!');
    }

    public function testKoneksi(): JsonResponse
    {
        $this->authorize('bpjs-vclaim');
        $start = microtime(true);

        [$res, $err] = $this->callVclaim('ref_kelas_rawat', []);
        $code = (int) data_get($res, 'metadata.code', 500);
        $message = $err ?? (string) data_get($res, 'metadata.message', 'Terhubung ke VClaim BPJS');

        return response()->json([
            'ok' => $code === 200,
            'code' => $code,
            'message' => $message,
            'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{0: object|null, 1: string|null}
     */
    private function callVclaim(string $method, array $params): array
    {
        try {
            $res = (new VclaimController)->{$method}(new Request($params));
            $code = (int) data_get($res, 'metadata.code', 0);
            if ($code === 200) {
                return [$res, null];
            }

            return [$res, (string) data_get($res, 'metadata.message', 'Terjadi kesalahan pada server BPJS')];
        } catch (\Throwable $e) {
            return [null, 'Gagal menghubungi VClaim BPJS: '.$e->getMessage()];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function toArrayList(mixed $items): array
    {
        if (empty($items)) {
            return [];
        }

        return json_decode(json_encode($items), true) ?? [];
    }
}
