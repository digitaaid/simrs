<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Bpjs;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Models\JadwalDokter;
use App\Models\PengaturanVclaim;
use App\Models\Unit;
use Barryvdh\DomPDF\Facade\Pdf;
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $items = data_get($res, 'response.lpk.list') ?? data_get($res, 'response.list', []);
                $lpks = $this->toArrayList($items);
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil mengambil data LPK VClaim' : 'Gagal mengambil data LPK VClaim',
                $ok,
                [
                    'action' => 'data_lpk',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal' => $tanggal,
                    'jenispelayanan' => $jenispelayanan,
                    'total' => count($lpks),
                ],
            );
        }

        return Inertia::render('bpjs/vclaim/LpkIndex', [
            'filters' => ['tanggal' => $tanggal, 'jenispelayanan' => $jenispelayanan],
            'lpks' => $lpks,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function lpkInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'tglMasuk' => 'required|date',
            'tglKeluar' => 'required|date',
            'jaminan' => 'required|string',
            'poli' => 'nullable|string',
            'ruangRawat' => 'required|string',
            'kelasRawat' => 'required|string',
            'spesialistik' => 'required|string',
            'caraKeluar' => 'required|string',
            'kondisiPulang' => 'required|string',
            'diagnosa' => 'required|array|min:1',
            'diagnosa.*.kode' => 'required|string',
            'diagnosa.*.level' => 'required|in:1,2',
            'procedure' => 'nullable|array',
            'procedure.*.kode' => 'required_with:procedure|string',
            'tindakLanjut' => 'required|in:1,2,3,4',
            'kodePPK' => 'nullable|string',
            'tglKontrol' => 'nullable|string',
            'poliKontrol' => 'nullable|string',
            'DPJP' => 'required|string',
        ]);

        $payload = array_merge($validated, [
            'diagnosa' => array_values(array_map(fn (array $row): array => [
                'kode' => trim($row['kode']),
                'level' => (string) $row['level'],
            ], $validated['diagnosa'])),
            'procedure' => array_values(array_map(fn (array $row): array => [
                'kode' => trim($row['kode']),
            ], $validated['procedure'] ?? [])),
            'user' => (string) (auth()->user()?->name ?? 'admin'),
        ]);

        [$res, $err] = $this->callVclaim('lpk_insert', $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil membuat LPK VClaim' : 'Gagal membuat LPK VClaim',
            $ok,
            [
                'action' => 'lpk_insert',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_masuk' => $validated['tglMasuk'],
                'tgl_keluar' => $validated['tglKeluar'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'LPK berhasil dibuat.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function lpkUpdate(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'tglMasuk' => 'required|date',
            'tglKeluar' => 'required|date',
            'jaminan' => 'required|string',
            'poli' => 'nullable|string',
            'ruangRawat' => 'required|string',
            'kelasRawat' => 'required|string',
            'spesialistik' => 'required|string',
            'caraKeluar' => 'required|string',
            'kondisiPulang' => 'required|string',
            'diagnosa' => 'required|array|min:1',
            'diagnosa.*.kode' => 'required|string',
            'diagnosa.*.level' => 'required|in:1,2',
            'procedure' => 'nullable|array',
            'procedure.*.kode' => 'required_with:procedure|string',
            'tindakLanjut' => 'required|in:1,2,3,4',
            'kodePPK' => 'nullable|string',
            'tglKontrol' => 'nullable|string',
            'poliKontrol' => 'nullable|string',
            'DPJP' => 'required|string',
        ]);

        $payload = array_merge($validated, [
            'diagnosa' => array_values(array_map(fn (array $row): array => [
                'kode' => trim($row['kode']),
                'level' => (string) $row['level'],
            ], $validated['diagnosa'])),
            'procedure' => array_values(array_map(fn (array $row): array => [
                'kode' => trim($row['kode']),
            ], $validated['procedure'] ?? [])),
            'user' => (string) (auth()->user()?->name ?? 'admin'),
        ]);

        [$res, $err] = $this->callVclaim('lpk_update', $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil memperbarui LPK VClaim' : 'Gagal memperbarui LPK VClaim',
            $ok,
            [
                'action' => 'lpk_update',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_masuk' => $validated['tglMasuk'],
                'tgl_keluar' => $validated['tglKeluar'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'LPK berhasil diperbarui.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function lpkDelete(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('lpk_delete', [
            'noSep' => trim($validated['noSep']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus LPK VClaim' : 'Gagal menghapus LPK VClaim',
            $ok,
            [
                'action' => 'lpk_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'LPK berhasil dihapus.'),
        ], $ok ? 200 : 422);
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $kunjungans = $this->enrichPoliNames($this->toArrayList(data_get($res, 'response.sep', [])));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat monitoring data kunjungan VClaim' : 'Gagal memuat monitoring data kunjungan VClaim',
                $ok,
                [
                    'action' => 'monitoring_data_kunjungan',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal' => $tanggal,
                    'jenispelayanan' => $jenispelayanan,
                    'total' => count($kunjungans),
                ],
            );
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $klaims = $this->toArrayList(data_get($res, 'response.klaim', []));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat monitoring data klaim VClaim' : 'Gagal memuat monitoring data klaim VClaim',
                $ok,
                [
                    'action' => 'monitoring_data_klaim',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal' => $tanggal,
                    'jenispelayanan' => $jenispelayanan,
                    'statusklaim' => $statusklaim,
                    'total' => count($klaims),
                ],
            );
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $histori = $this->toArrayList(data_get($res, 'response.histori', []));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat monitoring pelayanan peserta VClaim' : 'Gagal memuat monitoring pelayanan peserta VClaim',
                $ok,
                [
                    'action' => 'monitoring_pelayanan_peserta',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_akhir' => $tanggalAkhir,
                    'total' => count($histori),
                ],
            );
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $items = data_get($res, 'response.jaminan') ?? data_get($res, 'response.sep', []);
                $jaminans = $this->toArrayList($items);
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat monitoring klaim Jasa Raharja VClaim' : 'Gagal memuat monitoring klaim Jasa Raharja VClaim',
                $ok,
                [
                    'action' => 'monitoring_klaim_jasaraharja',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal_mulai' => $tanggalmulai,
                    'tanggal_akhir' => $tanggalakhir,
                    'jenispelayanan' => $jenispelayanan,
                    'total' => count($jaminans),
                ],
            );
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $data = data_get($res, 'response.peserta');
                $peserta = $data ? json_decode(json_encode($data), true) : null;
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil mencari data peserta BPJS VClaim' : 'Gagal mencari data peserta BPJS VClaim',
                $ok,
                [
                    'action' => $endpoint,
                    'mode' => $mode === 'nik' ? 'nik' : 'noka',
                    'tanggal' => $tanggal,
                    'code' => (int) data_get($res, 'metadata.code', 500),
                ],
            );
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $prbList = $this->toArrayList(data_get($res, 'response.prb.list', []));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat daftar PRB VClaim' : 'Gagal memuat daftar PRB VClaim',
                $ok,
                [
                    'action' => 'prb_tanggal',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tgl_mulai' => $tglMulai,
                    'tgl_akhir' => $tglAkhir,
                    'total' => count($prbList),
                ],
            );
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
            $noSrb = trim((string) $request->input('noSrb', ''));
            $noSep = trim((string) $request->input('noSep', ''));
            if ($noSrb === '' || $noSep === '') {
                return response()->json(['ok' => false, 'message' => 'No. SRB dan No. SEP wajib diisi.'], 422);
            }

            [$res, $err] = $this->callVclaim('prb_nomor', [
                'noSrb' => $noSrb,
                'noSep' => $noSep,
            ]);
            $ok = $err === null && data_get($res, 'metadata.code') == 200;
            $this->logVclaimActivity(
                $ok ? 'Berhasil melihat detail PRB VClaim' : 'Gagal melihat detail PRB VClaim',
                $ok,
                [
                    'action' => 'prb_nomor',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                ],
            );

            return response()->json([
                'ok' => $ok,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
                'detail' => data_get($res, 'response.prb') ? json_decode(json_encode(data_get($res, 'response.prb')), true) : null,
            ]);
        }

        if ($action === 'insert') {
            $validated = $request->validate([
                'noSep' => 'required|string',
                'noKartu' => 'required|string',
                'alamat' => 'required|string',
                'email' => 'required|email',
                'programPRB' => 'required|string',
                'kodeDPJP' => 'required|string',
                'keterangan' => 'required|string',
                'saran' => 'required|string',
                'obat' => 'required|array|min:1',
                'obat.*.kdObat' => 'required|string',
                'obat.*.signa1' => 'required|string',
                'obat.*.signa2' => 'required|string',
                'obat.*.jmlObat' => 'required|string',
            ]);

            $obat = array_values(array_map(fn (array $row): array => [
                'kdObat' => trim($row['kdObat']),
                'signa1' => trim($row['signa1']),
                'signa2' => trim($row['signa2']),
                'jmlObat' => trim($row['jmlObat']),
            ], $validated['obat']));

            [$res, $err] = $this->callVclaim('prb_insert', [
                'noSep' => trim($validated['noSep']),
                'noKartu' => trim($validated['noKartu']),
                'alamat' => trim($validated['alamat']),
                'email' => trim($validated['email']),
                'programPRB' => trim($validated['programPRB']),
                'kodeDPJP' => trim($validated['kodeDPJP']),
                'keterangan' => trim($validated['keterangan']),
                'saran' => trim($validated['saran']),
                'user' => (string) (auth()->user()->name ?? 'admin'),
                'obat' => $obat,
            ]);
            $ok = $err === null && data_get($res, 'metadata.code') == 200;
            $this->logVclaimActivity(
                $ok ? 'Berhasil membuat SRB PRB VClaim' : 'Gagal membuat SRB PRB VClaim',
                $ok,
                [
                    'action' => 'prb_insert',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'program_prb' => trim($validated['programPRB']),
                    'jumlah_obat' => count($obat),
                ],
            );

            return response()->json([
                'ok' => $ok,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'PRB berhasil disimpan.'),
                'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
            ]);
        }

        if ($action === 'update') {
            $validated = $request->validate([
                'noSrb' => 'required|string',
                'noSep' => 'required|string',
                'alamat' => 'required|string',
                'email' => 'required|email',
                'kodeDPJP' => 'required|string',
                'keterangan' => 'required|string',
                'saran' => 'required|string',
                'obat' => 'required|array|min:1',
                'obat.*.kdObat' => 'required|string',
                'obat.*.signa1' => 'required|string',
                'obat.*.signa2' => 'required|string',
                'obat.*.jmlObat' => 'required|string',
            ]);

            $obat = array_values(array_map(fn (array $row): array => [
                'kdObat' => trim($row['kdObat']),
                'signa1' => trim($row['signa1']),
                'signa2' => trim($row['signa2']),
                'jmlObat' => trim($row['jmlObat']),
            ], $validated['obat']));

            [$res, $err] = $this->callVclaim('prb_update', [
                'noSrb' => trim($validated['noSrb']),
                'noSep' => trim($validated['noSep']),
                'alamat' => trim($validated['alamat']),
                'email' => trim($validated['email']),
                'kodeDPJP' => trim($validated['kodeDPJP']),
                'keterangan' => trim($validated['keterangan']),
                'saran' => trim($validated['saran']),
                'user' => (string) (auth()->user()->name ?? 'admin'),
                'obat' => $obat,
            ]);
            $ok = $err === null && data_get($res, 'metadata.code') == 200;
            $this->logVclaimActivity(
                $ok ? 'Berhasil memperbarui SRB PRB VClaim' : 'Gagal memperbarui SRB PRB VClaim',
                $ok,
                [
                    'action' => 'prb_update',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'jumlah_obat' => count($obat),
                ],
            );

            return response()->json([
                'ok' => $ok,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'PRB berhasil diperbarui.'),
                'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
            ]);
        }

        if ($action === 'potensi') {
            $tahun = trim((string) $request->input('tahun', now()->format('Y')));
            $bulan = str_pad(trim((string) $request->input('bulan', now()->format('m'))), 2, '0', STR_PAD_LEFT);
            [$res, $err] = $this->callVclaim('prb_potensi', [
                'tahun' => $tahun,
                'bulan' => $bulan,
            ]);
            $ok = $err === null && data_get($res, 'metadata.code') == 200;
            $list = $this->toArrayList(data_get($res, 'response.list', []));
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat potensi PRB VClaim' : 'Gagal memuat potensi PRB VClaim',
                $ok,
                [
                    'action' => 'prb_potensi',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'total' => count($list),
                ],
            );

            return response()->json([
                'ok' => $ok,
                'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
                'list' => $list,
            ]);
        }

        if ($action === 'delete') {
            $noSrb = trim((string) $request->input('noSrb', ''));
            $noSep = trim((string) $request->input('noSep', ''));
            if ($noSrb === '' || $noSep === '') {
                return response()->json(['ok' => false, 'message' => 'No. SRB dan No. SEP wajib diisi.'], 422);
            }

            [$res, $err] = $this->callVclaim('prb_delete', [
                'noSrb' => $noSrb,
                'noSep' => $noSep,
                'user' => (string) (auth()->user()->name ?? 'admin'),
            ]);
            $ok = $err === null && data_get($res, 'metadata.code') == 200;
            $this->logVclaimActivity(
                $ok ? 'Berhasil menghapus PRB VClaim' : 'Gagal menghapus PRB VClaim',
                $ok,
                [
                    'action' => 'prb_delete',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                ],
            );

            return response()->json([
                'ok' => $ok,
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
            'kabupaten' => ['ref_kabupaten', ['kodeprovinsi' => $q], 'response.list'],
            'kecamatan' => ['ref_kecamatan', ['kodekabupaten' => $q], 'response.list'],
            'diagnosaprb' => ['ref_diagnosa_prb', [], 'response.list'],
            'obatprb' => ['ref_obat_prb', ['obat' => $q], 'response.list'],
            'kelasrawat' => ['ref_kelas_rawat', [], 'response.list'],
            'dokter_lpk' => ['ref_dokter', ['dokter' => $q], 'response.list'],
            'spesialistik' => ['ref_spesialistik', [], 'response.list'],
            'ruangrawat' => ['ref_ruang_rawat', [], 'response.list'],
            'carakeluar' => ['ref_cara_keluar', [], 'response.list'],
            'pascapulang' => ['ref_pasca_pulang', [], 'response.list'],
        ];

        if (! isset($map[$type])) {
            return response()->json(['ok' => false, 'message' => 'Tipe referensi tidak didukung.', 'items' => []], 422);
        }

        [$method, $params, $path] = $map[$type];
        [$res, $err] = $this->callVclaim($method, $params);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $this->toArrayList(data_get($res, $path, []));

        $this->logVclaimActivity(
            $ok ? "Berhasil mencari referensi {$type} VClaim" : "Gagal mencari referensi {$type} VClaim",
            $ok,
            [
                'action' => $method,
                'type' => $type,
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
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
                'tglawal' => $tanggalAwal,
                'tglakhir' => $tanggalAkhir,
            ]);
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $suratkontrols = $this->toArrayList(data_get($res, 'response.list', []));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat daftar Surat Kontrol VClaim' : 'Gagal memuat daftar Surat Kontrol VClaim',
                $ok,
                [
                    'action' => 'suratkontrol_tanggal',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'formatfilter' => $formatfilter,
                    'tanggal_awal' => $tanggalAwal,
                    'tanggal_akhir' => $tanggalAkhir,
                    'total' => count($suratkontrols),
                ],
            );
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
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus Surat Kontrol VClaim' : 'Gagal menghapus Surat Kontrol VClaim',
            $ok,
            [
                'action' => 'suratkontrol_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        if ($ok) {
            return back()->with('success', "Surat Kontrol {$noSuratKontrol} berhasil dihapus.");
        }

        return back()->with('error', $err ?? 'Gagal menghapus Surat Kontrol.');
    }

    public function suratKontrolDetail(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSuratKontrol' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('suratkontrol_nomor', [
            'noSuratKontrol' => trim($validated['noSuratKontrol']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mencari detail Surat Kontrol/SPRI VClaim' : 'Gagal mencari detail Surat Kontrol/SPRI VClaim',
            $ok,
            [
                'action' => 'suratkontrol_nomor',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolCariSep(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('suratkontrol_sep', [
            'nomorkartu' => trim($validated['noSep']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mencari SEP untuk Rencana Kontrol VClaim' : 'Gagal mencari SEP untuk Rencana Kontrol VClaim',
            $ok,
            [
                'action' => 'suratkontrol_sep',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolByNoka(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2015|max:2100',
            'filter' => 'required|in:1,2',
        ]);

        [$res, $err] = $this->callVclaim('suratkontrol_peserta', [
            'nomorkartu' => trim($validated['noKartu']),
            'bulan' => (int) $validated['bulan'],
            'tahun' => (int) $validated['tahun'],
            'formatfilter' => (string) $validated['filter'],
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $list = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat Surat Kontrol by No. Kartu VClaim' : 'Gagal memuat Surat Kontrol by No. Kartu VClaim',
            $ok,
            [
                'action' => 'suratkontrol_peserta',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'bulan' => (int) $validated['bulan'],
                'tahun' => (int) $validated['tahun'],
                'filter' => (string) $validated['filter'],
                'total' => count($list),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => $list,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolPoli(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'jenisKontrol' => 'required|in:1,2',
            'nomor' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('suratkontrol_poli', [
            'jenisKontrol' => (string) $validated['jenisKontrol'],
            'nomor' => trim($validated['nomor']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $list = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat poli spesialistik Rencana Kontrol VClaim' : 'Gagal memuat poli spesialistik Rencana Kontrol VClaim',
            $ok,
            [
                'action' => 'suratkontrol_poli',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'jenis_kontrol' => (string) $validated['jenisKontrol'],
                'total' => count($list),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => $list,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolDokter(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'jenisKontrol' => 'required|in:1,2',
            'kodePoli' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('suratkontrol_dokter', [
            'jenisKontrol' => (string) $validated['jenisKontrol'],
            'kodePoli' => trim($validated['kodePoli']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $list = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat jadwal dokter Rencana Kontrol VClaim' : 'Gagal memuat jadwal dokter Rencana Kontrol VClaim',
            $ok,
            [
                'action' => 'suratkontrol_dokter',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'jenis_kontrol' => (string) $validated['jenisKontrol'],
                'kode_poli' => trim($validated['kodePoli']),
                'total' => count($list),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => $list,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSEP' => 'required|string',
            'kodeDokter' => 'required|string',
            'poliKontrol' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
            'useV2' => 'nullable|boolean',
            'formPRB' => 'nullable|array',
        ]);

        $useV2 = (bool) ($validated['useV2'] ?? false) || ! empty($validated['formPRB']);
        $method = $useV2 ? 'suratkontrol_insert_v2' : 'suratkontrol_insert';

        $payload = [
            'noSEP' => trim($validated['noSEP']),
            'kodeDokter' => trim($validated['kodeDokter']),
            'poliKontrol' => trim($validated['poliKontrol']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ];
        if (! empty($validated['formPRB'])) {
            $payload['formPRB'] = $validated['formPRB'];
        }

        [$res, $err] = $this->callVclaim($method, $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil membuat Surat Kontrol VClaim' : 'Gagal membuat Surat Kontrol VClaim',
            $ok,
            [
                'action' => $method,
                'code' => (int) data_get($res, 'metadata.code', 500),
                'with_prb' => ! empty($validated['formPRB']),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Surat Kontrol berhasil dibuat.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function suratKontrolUpdate(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSuratKontrol' => 'required|string',
            'noSEP' => 'required|string',
            'kodeDokter' => 'required|string',
            'poliKontrol' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
            'useV2' => 'nullable|boolean',
            'formPRB' => 'nullable|array',
        ]);

        $useV2 = (bool) ($validated['useV2'] ?? false) || ! empty($validated['formPRB']);
        $method = $useV2 ? 'suratkontrol_update_v2' : 'suratkontrol_update';

        $payload = [
            'noSuratKontrol' => trim($validated['noSuratKontrol']),
            'noSEP' => trim($validated['noSEP']),
            'kodeDokter' => trim($validated['kodeDokter']),
            'poliKontrol' => trim($validated['poliKontrol']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ];
        if (! empty($validated['formPRB'])) {
            $payload['formPRB'] = $validated['formPRB'];
        }

        [$res, $err] = $this->callVclaim($method, $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil memperbarui Surat Kontrol VClaim' : 'Gagal memperbarui Surat Kontrol VClaim',
            $ok,
            [
                'action' => $method,
                'code' => (int) data_get($res, 'metadata.code', 500),
                'with_prb' => ! empty($validated['formPRB']),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Surat Kontrol berhasil diperbarui.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function spriInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'kodeDokter' => 'required|string',
            'poliKontrol' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('spri_insert', [
            'noKartu' => trim($validated['noKartu']),
            'kodeDokter' => trim($validated['kodeDokter']),
            'poliKontrol' => trim($validated['poliKontrol']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil membuat SPRI VClaim' : 'Gagal membuat SPRI VClaim',
            $ok,
            [
                'action' => 'spri_insert',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'SPRI berhasil dibuat.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function spriUpdate(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSPRI' => 'required|string',
            'kodeDokter' => 'required|string',
            'poliKontrol' => 'required|string',
            'tglRencanaKontrol' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('spri_update', [
            'noSPRI' => trim($validated['noSPRI']),
            'kodeDokter' => trim($validated['kodeDokter']),
            'poliKontrol' => trim($validated['poliKontrol']),
            'tglRencanaKontrol' => $validated['tglRencanaKontrol'],
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil memperbarui SPRI VClaim' : 'Gagal memperbarui SPRI VClaim',
            $ok,
            [
                'action' => 'spri_update',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'SPRI berhasil diperbarui.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $rujukanKeluars = $this->toArrayList(data_get($res, 'response.list', []));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat daftar rujukan keluar VClaim' : 'Gagal memuat daftar rujukan keluar VClaim',
                $ok,
                [
                    'action' => 'list_rujukan_keluar',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tgl_mulai' => $tglMulai,
                    'tgl_akhir' => $tglAkhir,
                    'total' => count($rujukanKeluars),
                ],
            );
        } elseif ($query !== '') {
            if ($mode === 'kartu') {
                $endpoint = $asalFaskes === '1' ? 'rujukan_peserta' : 'rujukan_rs_peserta';
                [$res, $errorMsg] = $this->callVclaim($endpoint, ['nomorkartu' => $query]);
                $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
                if ($ok) {
                    $rujukans = $this->toArrayList(data_get($res, 'response.rujukan', []));
                }
            } elseif ($mode === 'kartu_single') {
                $endpoint = $asalFaskes === '1' ? 'rujukan_peserta_single' : 'rujukan_rs_peserta_single';
                [$res, $errorMsg] = $this->callVclaim($endpoint, ['nomorkartu' => $query]);
                $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
                if ($ok && data_get($res, 'response.rujukan')) {
                    $rujukans = [json_decode(json_encode(data_get($res, 'response.rujukan')), true)];
                }
            } else {
                $endpoint = $asalFaskes === '1' ? 'rujukan_nomor' : 'rujukan_rs_nomor';
                [$res, $errorMsg] = $this->callVclaim($endpoint, ['nomorrujukan' => $query]);
                $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
                if ($ok && data_get($res, 'response.rujukan')) {
                    $rujukans = [json_decode(json_encode(data_get($res, 'response.rujukan')), true)];
                }
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil mencari data rujukan VClaim' : 'Gagal mencari data rujukan VClaim',
                $ok,
                [
                    'action' => $endpoint,
                    'asal_faskes' => $asalFaskes,
                    'mode' => in_array($mode, ['kartu', 'kartu_single'], true) ? $mode : 'nomor',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'total' => count($rujukans),
                ],
            );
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

    public function rujukanInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'tglRujukan' => 'required|date',
            'tglRencanaKunjungan' => 'required|date',
            'ppkDirujuk' => 'required|string',
            'jnsPelayanan' => 'required|in:1,2',
            'catatan' => 'nullable|string|max:500',
            'diagRujukan' => 'required|string',
            'tipeRujukan' => 'required|in:0,1,2',
            'poliRujukan' => 'nullable|string',
        ]);

        if ($validated['tipeRujukan'] !== '2' && trim((string) ($validated['poliRujukan'] ?? '')) === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Poli rujukan wajib diisi untuk tipe rujukan Penuh atau Partial.',
            ], 422);
        }

        $payload = array_merge($validated, [
            'poliRujukan' => $validated['tipeRujukan'] === '2' ? '' : trim((string) ($validated['poliRujukan'] ?? '')),
            'user' => (string) (auth()->user()?->name ?? 'SIMRS'),
        ]);

        [$res, $err] = $this->callVclaim('rujukan_insert', $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil membuat rujukan VClaim 2.0' : 'Gagal membuat rujukan VClaim 2.0',
            $ok,
            [
                'action' => 'rujukan_insert',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'jns_pelayanan' => $validated['jnsPelayanan'],
                'tipe_rujukan' => $validated['tipeRujukan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Rujukan berhasil dibuat.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function rujukanUpdate(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noRujukan' => 'required|string',
            'tglRujukan' => 'required|date',
            'tglRencanaKunjungan' => 'required|date',
            'ppkDirujuk' => 'required|string',
            'jnsPelayanan' => 'required|in:1,2',
            'catatan' => 'nullable|string|max:500',
            'diagRujukan' => 'required|string',
            'tipeRujukan' => 'required|in:0,1,2',
            'poliRujukan' => 'nullable|string',
        ]);

        if ($validated['tipeRujukan'] !== '2' && trim((string) ($validated['poliRujukan'] ?? '')) === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Poli rujukan wajib diisi untuk tipe rujukan Penuh atau Partial.',
            ], 422);
        }

        $payload = array_merge($validated, [
            'poliRujukan' => $validated['tipeRujukan'] === '2' ? '' : trim((string) ($validated['poliRujukan'] ?? '')),
            'user' => (string) (auth()->user()?->name ?? 'SIMRS'),
        ]);

        [$res, $err] = $this->callVclaim('rujukan_update', $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil memperbarui rujukan VClaim 2.0' : 'Gagal memperbarui rujukan VClaim 2.0',
            $ok,
            [
                'action' => 'rujukan_update',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'jns_pelayanan' => $validated['jnsPelayanan'],
                'tipe_rujukan' => $validated['tipeRujukan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Rujukan berhasil diperbarui.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function rujukanDelete(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noRujukan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_delete', [
            'noRujukan' => $validated['noRujukan'],
            'user' => (string) (auth()->user()?->name ?? 'SIMRS'),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus rujukan VClaim' : 'Gagal menghapus rujukan VClaim',
            $ok,
            [
                'action' => 'rujukan_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Rujukan berhasil dihapus.'),
        ], $ok ? 200 : 422);
    }

    public function rujukanKeluarDetail(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noRujukan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_keluar_detail', [
            'noRujukan' => trim($validated['noRujukan']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mengambil detail rujukan keluar VClaim' : 'Gagal mengambil detail rujukan keluar VClaim',
            $ok,
            [
                'action' => 'rujukan_keluar_detail',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'detail' => data_get($res, 'response.rujukan')
                ? json_decode(json_encode(data_get($res, 'response.rujukan')), true)
                : (data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null),
        ], $ok ? 200 : 422);
    }

    public function rujukanKeluarPrint(string $noRujukan): \Symfony\Component\HttpFoundation\Response
    {
        $this->authorize('bpjs-vclaim');

        $noRujukan = trim($noRujukan);
        abort_if($noRujukan === '', 404, 'Nomor rujukan tidak valid.');

        [$res, $err] = $this->callVclaim('rujukan_keluar_detail', [
            'noRujukan' => $noRujukan,
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mencetak PDF Rujukan Keluar RS VClaim' : 'Gagal mencetak PDF Rujukan Keluar RS VClaim',
            $ok,
            [
                'action' => 'rujukan_keluar_print',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        if (! $ok) {
            return response($err ?? (string) data_get($res, 'metadata.message', 'Rujukan keluar tidak ditemukan.'), 422);
        }

        $raw = data_get($res, 'response.rujukan') ?? data_get($res, 'response') ?? [];
        $rujukan = json_decode(json_encode($raw), true) ?? [];

        $pdf = Pdf::loadView('print.pdf_rujukan_keluar', compact('rujukan'));

        return $pdf->stream('rujukan-keluar-'.$noRujukan.'.pdf');
    }

    public function rujukanJumlahSep(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'jenisRujukan' => 'required|in:1,2',
            'nomorRujukan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_jumlah_sep', [
            'jenisRujukan' => $validated['jenisRujukan'],
            'nomorRujukan' => trim($validated['nomorRujukan']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mengecek jumlah SEP rujukan VClaim' : 'Gagal mengecek jumlah SEP rujukan VClaim',
            $ok,
            [
                'action' => 'rujukan_jumlah_sep',
                'jenis_rujukan' => $validated['jenisRujukan'],
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function rujukanKhususList(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_khusus_list', [
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.rujukan', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar rujukan khusus VClaim' : 'Gagal memuat daftar rujukan khusus VClaim',
            $ok,
            [
                'action' => 'rujukan_khusus_list',
                'bulan' => (int) $validated['bulan'],
                'tahun' => (int) $validated['tahun'],
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ], $ok ? 200 : 422);
    }

    public function rujukanKhususInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noRujukan' => 'required|string',
            'diagnosa' => 'required|array|min:1',
            'diagnosa.*.kode' => 'required|string',
            'procedure' => 'nullable|array',
            'procedure.*.kode' => 'required_with:procedure|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_khusus_insert', [
            'noRujukan' => trim($validated['noRujukan']),
            'diagnosa' => $validated['diagnosa'],
            'procedure' => $validated['procedure'] ?? [],
            'user' => (string) (auth()->user()?->name ?? 'SIMRS'),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil membuat rujukan khusus VClaim' : 'Gagal membuat rujukan khusus VClaim',
            $ok,
            [
                'action' => 'rujukan_khusus_insert',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Rujukan khusus berhasil dibuat.'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function rujukanKhususDelete(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'idRujukan' => 'required',
            'noRujukan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_khusus_delete', [
            'idRujukan' => (string) $validated['idRujukan'],
            'noRujukan' => trim($validated['noRujukan']),
            'user' => (string) (auth()->user()?->name ?? 'SIMRS'),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus rujukan khusus VClaim' : 'Gagal menghapus rujukan khusus VClaim',
            $ok,
            [
                'action' => 'rujukan_khusus_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'Rujukan khusus berhasil dihapus.'),
        ], $ok ? 200 : 422);
    }

    public function rujukanListSpesialistik(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'ppkRujukan' => 'required|string',
            'tglRujukan' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_list_spesialistik', [
            'ppkRujukan' => trim($validated['ppkRujukan']),
            'tglRujukan' => $validated['tglRujukan'],
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar spesialistik rujukan VClaim' : 'Gagal memuat daftar spesialistik rujukan VClaim',
            $ok,
            [
                'action' => 'rujukan_list_spesialistik',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ], $ok ? 200 : 422);
    }

    public function rujukanListSarana(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'ppkRujukan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('rujukan_list_sarana', [
            'ppkRujukan' => trim($validated['ppkRujukan']),
        ]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar sarana rujukan VClaim' : 'Gagal memuat daftar sarana rujukan VClaim',
            $ok,
            [
                'action' => 'rujukan_list_sarana',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ], $ok ? 200 : 422);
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
            $ok = $errorMsg === null && $res && data_get($res, 'metadata.code') == 200;
            if ($ok) {
                $kunjungans = $this->enrichPoliNames($this->toArrayList(data_get($res, 'response.sep', [])));
            }
            $this->logVclaimActivity(
                $ok ? 'Berhasil memuat daftar SEP VClaim' : 'Gagal memuat daftar SEP VClaim',
                $ok,
                [
                    'action' => 'sep_list',
                    'code' => (int) data_get($res, 'metadata.code', 500),
                    'tanggal' => $tanggal,
                    'jenispelayanan' => $jenispelayanan,
                    'total' => count($kunjungans),
                ],
            );
        }

        return Inertia::render('bpjs/vclaim/SepIndex', [
            'filters' => ['tanggal' => $tanggal, 'jenispelayanan' => $jenispelayanan],
            'kunjungans' => $kunjungans,
            'errorMsg' => $errorMsg,
            'defaultPpkPelayanan' => (string) (PengaturanVclaim::query()->value('kode') ?? ''),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function enrichPoliNames(array $items): array
    {
        $codes = collect($items)
            ->map(fn (array $item): string => strtoupper(trim((string) ($item['poli'] ?? ''))))
            ->filter(fn (string $code): bool => $code !== '' && $code !== '-')
            ->unique()
            ->values();

        if ($codes->isEmpty()) {
            return $items;
        }

        $poliMap = [];

        $units = Unit::query()
            ->select(['kode', 'kodejkn', 'nama'])
            ->where(function ($query) use ($codes): void {
                $query->whereIn('kode', $codes)
                    ->orWhereIn('kodejkn', $codes);
            })
            ->get();

        foreach ($units as $unit) {
            $nama = trim((string) $unit->nama);
            if ($nama === '') {
                continue;
            }
            $kode = strtoupper(trim((string) $unit->kode));
            $kodejkn = strtoupper(trim((string) $unit->kodejkn));
            if ($kode !== '') {
                $poliMap[$kode] = $nama;
            }
            if ($kodejkn !== '') {
                $poliMap[$kodejkn] = $nama;
            }
        }

        $missing = $codes->reject(fn (string $code): bool => isset($poliMap[$code]))->values();
        if ($missing->isNotEmpty()) {
            $jadwals = JadwalDokter::query()
                ->select(['kodepoli', 'kodesubspesialis', 'namapoli', 'namasubspesialis'])
                ->where(function ($query) use ($missing): void {
                    $query->whereIn('kodesubspesialis', $missing)
                        ->orWhereIn('kodepoli', $missing);
                })
                ->get();

            foreach ($jadwals as $jadwal) {
                $kdSub = strtoupper(trim((string) $jadwal->kodesubspesialis));
                $kdPoli = strtoupper(trim((string) $jadwal->kodepoli));
                $nmSub = trim((string) $jadwal->namasubspesialis);
                $nmPoli = trim((string) $jadwal->namapoli);

                if ($kdSub !== '' && ! isset($poliMap[$kdSub]) && ($nmSub !== '' || $nmPoli !== '')) {
                    $poliMap[$kdSub] = $nmSub !== '' ? $nmSub : $nmPoli;
                }
                if ($kdPoli !== '' && ! isset($poliMap[$kdPoli]) && ($nmPoli !== '' || $nmSub !== '')) {
                    $poliMap[$kdPoli] = $nmPoli !== '' ? $nmPoli : $nmSub;
                }
            }
        }

        return array_map(function (array $item) use ($poliMap): array {
            $code = strtoupper(trim((string) ($item['poli'] ?? '')));
            if ($code !== '' && isset($poliMap[$code])) {
                $item['poliNama'] = $poliMap[$code];
            }

            return $item;
        }, $items);
    }

    public function sepDetail(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSep = trim((string) $request->input('noSep', ''));
        if ($noSep === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor SEP wajib diisi.'], 422);
        }

        [$res, $err] = $this->callVclaim('sep_nomor', ['noSep' => $noSep]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil melihat detail SEP VClaim' : 'Gagal melihat detail SEP VClaim',
            $ok,
            [
                'action' => 'sep_nomor',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'detail' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepLastByRujukan(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $noRujukan = trim((string) $request->input('noRujukan', ''));
        if ($noRujukan === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor rujukan wajib diisi.'], 422);
        }

        [$res, $err] = $this->callVclaim('sep_last_by_rujukan', ['noRujukan' => $noRujukan]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mencari SEP terakhir berdasarkan rujukan VClaim' : 'Gagal mencari SEP terakhir berdasarkan rujukan VClaim',
            $ok,
            [
                'action' => 'sep_last_by_rujukan',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'detail' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepInsert(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglSep' => 'required|date',
            'ppkPelayanan' => 'required|string',
            'jnsPelayanan' => 'required|in:1,2',
            'klsRawatHak' => 'required|in:1,2,3',
            'klsRawatNaik' => 'nullable|string',
            'pembiayaan' => 'nullable|string',
            'penanggungJawab' => 'nullable|string',
            'noMR' => 'required|string',
            'asalRujukan' => 'required|in:1,2',
            'tglRujukan' => 'required|date',
            'noRujukan' => 'required|string',
            'ppkRujukan' => 'required|string',
            'catatan' => 'required|string',
            'diagAwal' => 'required|string',
            'tujuan' => 'nullable|string',
            'eksekutif' => 'required|in:0,1',
            'cob' => 'nullable|in:0,1',
            'katarak' => 'nullable|in:0,1',
            'lakaLantas' => 'nullable|in:0,1,2,3',
            'noLP' => 'nullable|string',
            'tglKejadian' => 'nullable|string',
            'keteranganLaka' => 'nullable|string',
            'suplesi' => 'nullable|in:0,1',
            'noSepSuplesi' => 'nullable|string',
            'kdPropinsi' => 'nullable|string',
            'kdKabupaten' => 'nullable|string',
            'kdKecamatan' => 'nullable|string',
            'tujuanKunj' => 'required|in:0,1,2',
            'flagProcedure' => 'nullable|string',
            'kdPenunjang' => 'nullable|string',
            'assesmentPel' => 'nullable|string',
            'noSurat' => 'nullable|string',
            'kodeDPJP' => 'nullable|string',
            'dpjpLayan' => 'nullable|string',
            'noTelp' => 'required|string',
        ]);

        $payload = array_merge($validated, [
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]);

        [$res, $err] = $this->callVclaim('sep_insert', $payload);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil insert SEP VClaim 2.0' : 'Gagal insert SEP VClaim 2.0',
            $ok,
            [
                'action' => 'sep_insert',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_sep' => $validated['tglSep'],
                'jns_pelayanan' => $validated['jnsPelayanan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function sepUpdate(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'klsRawatHak' => 'required|in:1,2,3',
            'klsRawatNaik' => 'nullable|string',
            'pembiayaan' => 'nullable|string',
            'penanggungJawab' => 'nullable|string',
            'noMR' => 'required|string',
            'catatan' => 'nullable|string',
            'diagAwal' => 'required|string',
            'tujuan' => 'nullable|string',
            'eksekutif' => 'required|in:0,1',
            'cob' => 'nullable|in:0,1',
            'katarak' => 'nullable|in:0,1',
            'lakaLantas' => 'nullable|in:0,1,2,3',
            'tglKejadian' => 'nullable|string',
            'keteranganLaka' => 'nullable|string',
            'suplesi' => 'nullable|in:0,1',
            'noSepSuplesi' => 'nullable|string',
            'kdPropinsi' => 'nullable|string',
            'kdKabupaten' => 'nullable|string',
            'kdKecamatan' => 'nullable|string',
            'dpjpLayan' => 'nullable|string',
            'noTelp' => 'required|string',
        ]);

        $payload = [
            'request' => [
                't_sep' => [
                    'noSep' => $validated['noSep'],
                    'klsRawat' => [
                        'klsRawatHak' => $validated['klsRawatHak'],
                        'klsRawatNaik' => (string) ($validated['klsRawatNaik'] ?? ''),
                        'pembiayaan' => (string) ($validated['pembiayaan'] ?? ''),
                        'penanggungJawab' => (string) ($validated['penanggungJawab'] ?? ''),
                    ],
                    'noMR' => $validated['noMR'],
                    'catatan' => (string) ($validated['catatan'] ?? ''),
                    'diagAwal' => $validated['diagAwal'],
                    'poli' => [
                        'tujuan' => (string) ($validated['tujuan'] ?? ''),
                        'eksekutif' => $validated['eksekutif'],
                    ],
                    'cob' => [
                        'cob' => (string) ($validated['cob'] ?? '0'),
                    ],
                    'katarak' => [
                        'katarak' => (string) ($validated['katarak'] ?? '0'),
                    ],
                    'jaminan' => [
                        'lakaLantas' => (string) ($validated['lakaLantas'] ?? '0'),
                        'penjamin' => [
                            'tglKejadian' => (string) ($validated['tglKejadian'] ?? ''),
                            'keterangan' => (string) ($validated['keteranganLaka'] ?? ''),
                            'suplesi' => [
                                'suplesi' => (string) ($validated['suplesi'] ?? '0'),
                                'noSepSuplesi' => (string) ($validated['noSepSuplesi'] ?? ''),
                                'lokasiLaka' => [
                                    'kdPropinsi' => (string) ($validated['kdPropinsi'] ?? ''),
                                    'kdKabupaten' => (string) ($validated['kdKabupaten'] ?? ''),
                                    'kdKecamatan' => (string) ($validated['kdKecamatan'] ?? ''),
                                ],
                            ],
                        ],
                    ],
                    'dpjpLayan' => (string) ($validated['dpjpLayan'] ?? ''),
                    'noTelp' => $validated['noTelp'],
                    'user' => (string) (auth()->user()->name ?? 'admin'),
                ],
            ],
        ];

        $vclaim = new VclaimController;
        $res = $vclaim->sep_update($payload);
        $code = data_get($res, 'metadata.code');
        $ok = (string) $code === '200';
        $message = (string) data_get($res, 'metadata.message', $ok ? 'SEP berhasil diperbarui.' : 'Gagal memperbarui SEP.');

        $this->logVclaimActivity(
            $ok ? 'Berhasil update SEP VClaim 2.0' : 'Gagal update SEP VClaim 2.0',
            $ok,
            [
                'action' => 'sep_update',
                'code' => (int) ($code ?? 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $message,
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
    }

    public function sepUpdatePulang(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'statusPulang' => 'required|in:1,3,4,5',
            'tglPulang' => 'required|date',
            'noSuratMeninggal' => 'required_if:statusPulang,4|nullable|string|min:5',
            'tglMeninggal' => 'nullable|date',
            'noLPManual' => 'nullable|string|min:5',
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

        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $this->logVclaimActivity(
            $ok ? 'Berhasil update tanggal pulang SEP VClaim' : 'Gagal update tanggal pulang SEP VClaim',
            $ok,
            [
                'action' => 'sep_update_tanggal_pulang',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_pulang' => $validated['tglPulang'],
                'status_pulang' => $validated['statusPulang'],
            ],
        );

        if ($ok) {
            return back()->with('success', 'Tanggal pulang SEP berhasil diperbarui.');
        }

        return back()->with('error', $err ?? 'Gagal memperbarui tanggal pulang SEP.');
    }

    public function sepListUpdatePulang(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2015|max:2100',
            'filter' => 'nullable|string',
        ]);

        $bulan = str_pad((string) $validated['bulan'], 2, '0', STR_PAD_LEFT);
        [$res, $err] = $this->callVclaim('sep_list_updtglplg', [
            'bulan' => $bulan,
            'tahun' => (string) $validated['tahun'],
            'filter' => (string) ($validated['filter'] ?? ''),
        ]);

        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $list = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar update tanggal pulang SEP VClaim' : 'Gagal memuat daftar update tanggal pulang SEP VClaim',
            $ok,
            [
                'action' => 'sep_list_updtglplg',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'bulan' => $bulan,
                'tahun' => (string) $validated['tahun'],
                'total' => count($list),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $list,
        ]);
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

        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus SEP VClaim' : 'Gagal menghapus SEP VClaim',
            $ok,
            [
                'action' => 'sep_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        if ($ok) {
            return back()->with('success', "SEP {$noSep} berhasil dihapus.");
        }

        return back()->with('error', $err ?? 'Gagal menghapus SEP.');
    }

    public function sepInternal(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSep = trim((string) $request->input('noSep', ''));
        if ($noSep === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor SEP wajib diisi.'], 422);
        }

        [$res, $err] = $this->callVclaim('sep_internal', ['noSep' => $noSep]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar SEP Internal VClaim' : 'Gagal memuat daftar SEP Internal VClaim',
            $ok,
            [
                'action' => 'sep_internal',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ]);
    }

    public function sepInternalDelete(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noSep' => 'required|string',
            'noSurat' => 'required|string',
            'tglRujukanInternal' => 'required|date',
            'kdPoliTuj' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('sep_internal_delete', [
            'noSep' => $validated['noSep'],
            'noSurat' => $validated['noSurat'],
            'tglRujukanInternal' => $validated['tglRujukanInternal'],
            'kdPoliTuj' => $validated['kdPoliTuj'],
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]);

        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil menghapus SEP Internal VClaim' : 'Gagal menghapus SEP Internal VClaim',
            $ok,
            [
                'action' => 'sep_internal_delete',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_rujukan_internal' => $validated['tglRujukanInternal'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
        ], $ok ? 200 : 422);
    }

    public function sepInacbg(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $noSep = trim((string) $request->input('noSep', ''));
        if ($noSep === '') {
            return response()->json(['ok' => false, 'message' => 'Nomor SEP wajib diisi.'], 422);
        }

        [$res, $err] = $this->callVclaim('sep_inacbg', ['noSep' => $noSep]);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mengambil data SEP INACBG VClaim' : 'Gagal mengambil data SEP INACBG VClaim',
            $ok,
            [
                'action' => 'sep_inacbg',
                'code' => (int) data_get($res, 'metadata.code', 500),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepSuplesiJr(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglPelayanan' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('sep_suplesi_jr', $validated);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.jaminan', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat suplesi Jasa Raharja SEP VClaim' : 'Gagal memuat suplesi Jasa Raharja SEP VClaim',
            $ok,
            [
                'action' => 'sep_suplesi_jr',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_pelayanan' => $validated['tglPelayanan'],
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ]);
    }

    public function sepKllInduk(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('sep_kll_induk', $validated);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat data induk kecelakaan SEP VClaim' : 'Gagal memuat data induk kecelakaan SEP VClaim',
            $ok,
            [
                'action' => 'sep_kll_induk',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ]);
    }

    public function sepListPersetujuan(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2015|max:2100',
        ]);

        $bulan = str_pad((string) $validated['bulan'], 2, '0', STR_PAD_LEFT);
        [$res, $err] = $this->callVclaim('list_approval_sep', [
            'bulan' => $bulan,
            'tahun' => (string) $validated['tahun'],
        ]);

        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar persetujuan SEP VClaim' : 'Gagal memuat daftar persetujuan SEP VClaim',
            $ok,
            [
                'action' => 'list_approval_sep',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'bulan' => $bulan,
                'tahun' => (string) $validated['tahun'],
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ]);
    }

    public function sepPengajuan(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglSep' => 'required|date',
            'jnsPelayanan' => 'required|in:1,2',
            'jnsPengajuan' => 'required|in:1,2',
            'keterangan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('pengajuan_approval_sep', array_merge($validated, [
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]));

        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil pengajuan SEP VClaim' : 'Gagal pengajuan SEP VClaim',
            $ok,
            [
                'action' => 'pengajuan_approval_sep',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_sep' => $validated['tglSep'],
                'jns_pelayanan' => $validated['jnsPelayanan'],
                'jns_pengajuan' => $validated['jnsPengajuan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
        ], $ok ? 200 : 422);
    }

    public function sepApproval(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglSep' => 'required|date',
            'jnsPelayanan' => 'required|in:1,2',
            'jnsPengajuan' => 'required|in:1,2',
            'keterangan' => 'required|string',
        ]);

        [$res, $err] = $this->callVclaim('approval_sep', array_merge($validated, [
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]));

        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil approval SEP VClaim' : 'Gagal approval SEP VClaim',
            $ok,
            [
                'action' => 'approval_sep',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_sep' => $validated['tglSep'],
                'jns_pelayanan' => $validated['jnsPelayanan'],
                'jns_pengajuan' => $validated['jnsPengajuan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
        ], $ok ? 200 : 422);
    }

    public function sepFingerprintStatus(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglPelayanan' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('sep_fp_get', $validated);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil cek status fingerprint SEP VClaim' : 'Gagal cek status fingerprint SEP VClaim',
            $ok,
            [
                'action' => 'sep_fp_get',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_pelayanan' => $validated['tglPelayanan'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepFingerprintList(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'tglPelayanan' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('sep_fp_list', $validated);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;
        $items = $ok ? $this->toArrayList(data_get($res, 'response.list', [])) : [];

        $this->logVclaimActivity(
            $ok ? 'Berhasil memuat daftar fingerprint SEP VClaim' : 'Gagal memuat daftar fingerprint SEP VClaim',
            $ok,
            [
                'action' => 'sep_fp_list',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_pelayanan' => $validated['tglPelayanan'],
                'total' => count($items),
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'items' => $items,
        ]);
    }

    public function sepRandomQuestion(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglSEP' => 'required|date',
        ]);

        [$res, $err] = $this->callVclaim('sep_random_question', $validated);
        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil mengambil random question fingerprint SEP VClaim' : 'Gagal mengambil random question fingerprint SEP VClaim',
            $ok,
            [
                'action' => 'sep_random_question',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_sep' => $validated['tglSEP'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ]);
    }

    public function sepRandomAnswer(Request $request): JsonResponse
    {
        $this->authorize('bpjs-vclaim');

        $validated = $request->validate([
            'noKartu' => 'required|string',
            'tglSep' => 'required|date',
            'jenPel' => 'required|in:1,2',
            'ppkPelSep' => 'required|string',
            'tglLahir' => 'nullable|string',
            'ppkPst' => 'nullable|string',
        ]);

        [$res, $err] = $this->callVclaim('sep_random_answer', array_merge($validated, [
            'user' => (string) (auth()->user()->name ?? 'admin'),
        ]));

        $ok = $err === null && data_get($res, 'metadata.code') == 200;

        $this->logVclaimActivity(
            $ok ? 'Berhasil submit random answer fingerprint SEP VClaim' : 'Gagal submit random answer fingerprint SEP VClaim',
            $ok,
            [
                'action' => 'sep_random_answer',
                'code' => (int) data_get($res, 'metadata.code', 500),
                'tgl_sep' => $validated['tglSep'],
                'jen_pel' => $validated['jenPel'],
            ],
        );

        return response()->json([
            'ok' => $ok,
            'message' => $err ?? (string) data_get($res, 'metadata.message', 'OK'),
            'data' => data_get($res, 'response') ? json_decode(json_encode(data_get($res, 'response')), true) : null,
        ], $ok ? 200 : 422);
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
        $ok = $code === 200;
        $message = $err ?? (string) data_get($res, 'metadata.message', 'Terhubung ke VClaim BPJS');
        $latencyMs = round((microtime(true) - $start) * 1000, 1);

        $this->logVclaimActivity(
            $ok ? 'Berhasil test koneksi VClaim BPJS' : 'Gagal test koneksi VClaim BPJS',
            $ok,
            [
                'action' => 'test_koneksi',
                'code' => $code,
                'latency_ms' => $latencyMs,
            ],
        );

        return response()->json([
            'ok' => $ok,
            'code' => $code,
            'message' => $message,
            'latency_ms' => $latencyMs,
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    private function logVclaimActivity(string $description, bool $ok, array $properties = []): void
    {
        activity('bpjs-vclaim')
            ->causedBy(auth()->user())
            ->event($ok ? 'success' : 'failed')
            ->withProperties(array_merge([
                'status' => $ok ? 'berhasil' : 'gagal',
            ], $properties))
            ->log($description);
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
