<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Bpjs;

use App\Http\Controllers\AplicaresController;
use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class AplicaresRiltController extends Controller
{
    public function refKelas(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        if ($request->boolean('refresh')) {
            Cache::forget('bpjs_aplicares_ref_kelas');
        }

        [$kelas, $totalItems, $errorMsg] = $this->fetchRefKelas();

        return Inertia::render('bpjs/aplicares/ReferensiKelasIndex', [
            'kelas' => $kelas,
            'totalItems' => $totalItems,
            'errorMsg' => $errorMsg,
        ]);
    }

    public function ketersediaanKamar(Request $request): Response
    {
        $this->authorize('bpjs-antrian');

        $kodeppk = trim((string) $request->query('kodeppk', Pengaturan::current()->kodeFaskes()));
        $start = max(1, (int) $request->query('start', 1));
        $limit = max(1, (int) $request->query('limit', 200));

        [$kelas] = $this->fetchRefKelas();

        $ruangan = [];
        $errorMsg = null;

        try {
            $api = new AplicaresController;
            $req = new Request([
                'kodeppk' => $kodeppk,
                'start' => $start,
                'limit' => $limit,
            ]);
            $res = $api->ketersediaan_kamar($req, $start, $limit, $kodeppk);
            $code = data_get($res, 'metadata.code');

            if (in_array($code, [1, 200])) {
                $list = data_get($res, 'response.list', []);
                $ruangan = json_decode(json_encode($list), true) ?? [];
            } else {
                $errorMsg = (string) data_get($res, 'metadata.message', 'Gagal memuat data ketersediaan kamar.');
            }
        } catch (\Throwable $e) {
            $errorMsg = 'Gagal menghubungi BPJS Aplicares: '.$e->getMessage();
        }

        return Inertia::render('bpjs/aplicares/KetersediaanKamarIndex', [
            'kelas' => $kelas,
            'ruangan' => $ruangan,
            'filters' => [
                'kodeppk' => $kodeppk,
                'start' => $start,
                'limit' => $limit,
            ],
            'errorMsg' => $errorMsg,
        ]);
    }

    public function saveRuangan(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-antrian');

        $validated = $request->validate([
            'is_edit' => 'boolean',
            'kodeppk' => 'required|string',
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
            'namaruang' => 'required|string',
            'kapasitas' => 'required|numeric|min:0',
            'tersedia' => 'required|numeric|min:0',
            'tersediapria' => 'nullable|numeric|min:0',
            'tersediawanita' => 'nullable|numeric|min:0',
            'tersediapriawanita' => 'nullable|numeric|min:0',
        ]);

        $isEdit = (bool) ($validated['is_edit'] ?? false);
        $api = new AplicaresController;
        $req = new Request([
            'kodeppk' => $validated['kodeppk'],
            'kodekelas' => $validated['kodekelas'],
            'koderuang' => $validated['koderuang'],
            'namaruang' => $validated['namaruang'],
            'kapasitas' => (string) $validated['kapasitas'],
            'tersedia' => (string) $validated['tersedia'],
            'tersediapria' => (string) ($validated['tersediapria'] ?? 0),
            'tersediawanita' => (string) ($validated['tersediawanita'] ?? 0),
            'tersediapriawanita' => (string) ($validated['tersediapriawanita'] ?? 0),
        ]);

        $res = $isEdit
            ? $api->update_ketersediaan_kamar($req)
            : $api->ruangan_baru($req);

        $code = data_get($res, 'metadata.code');
        $message = (string) data_get($res, 'metadata.message', 'Terjadi kesalahan');

        if (in_array($code, [1, 200])) {
            return back()->with('success', ($isEdit ? 'Ketersediaan kamar berhasil diupdate: ' : 'Ruangan baru berhasil ditambahkan: ').$message);
        }

        return back()->with('error', $message);
    }

    public function hapusRuangan(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-antrian');

        $validated = $request->validate([
            'kodeppk' => 'required|string',
            'kodekelas' => 'required|string',
            'koderuang' => 'required|string',
        ]);

        $api = new AplicaresController;
        $res = $api->hapus_ruangan(new Request($validated));
        $code = data_get($res, 'metadata.code');
        $message = (string) data_get($res, 'metadata.message', 'Terjadi kesalahan');

        if (in_array($code, [1, 200])) {
            return back()->with('success', "Ruangan {$validated['koderuang']} ({$validated['kodekelas']}) berhasil dihapus dari Aplicares.");
        }

        return back()->with('error', $message);
    }

    public function syncBed(Request $request): RedirectResponse
    {
        $this->authorize('bpjs-antrian');

        $kodeppk = trim((string) $request->input('kodeppk', Pengaturan::current()->kodeFaskes()));
        $kamars = Kamar::with('beds')->get();
        if ($kamars->isEmpty()) {
            return back()->with('warning', 'Belum ada data kamar di SIMRS untuk disinkronkan.');
        }

        $api = new AplicaresController;
        $sukses = 0;
        $gagal = 0;
        $lastError = '';

        foreach ($kamars as $kamar) {
            $tersedia = $kamar->beds->where('status', 1)->count();
            $req = new Request([
                'kodeppk' => $kodeppk,
                'data' => [
                    'kodekelas' => (string) $kamar->kodekelas,
                    'koderuang' => (string) $kamar->koderuang,
                    'namaruang' => 'RUANG '.$kamar->namaruang,
                    'kapasitas' => (string) ($kamar->kapasitastotal ?? 0),
                    'tersedia' => (string) $tersedia,
                    'tersediapria' => (string) ($kamar->kapasitaspria ?? 0),
                    'tersediawanita' => (string) ($kamar->kapasitaswanita ?? 0),
                    'tersediapriawanita' => (string) ($kamar->kapasitaspriawanita ?? 0),
                ],
            ]);

            $res = $api->update_ketersediaan_kamar($req);
            if (in_array(data_get($res, 'metadata.code'), [1, 200])) {
                $sukses++;
            } else {
                $gagal++;
                $lastError = (string) data_get($res, 'metadata.message', 'Gagal update');
            }
        }

        if ($gagal === 0) {
            return back()->with('success', "Sinkronisasi berhasil: {$sukses} kamar diupdate ke Aplicares.");
        }

        return back()->with($sukses > 0 ? 'warning' : 'error', "Sinkronisasi selesai: {$sukses} berhasil, {$gagal} gagal ({$lastError}).");
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: int, 2: string|null}
     */
    private function fetchRefKelas(): array
    {
        $cached = Cache::get('bpjs_aplicares_ref_kelas');
        if (is_array($cached) && ! empty($cached['list'])) {
            return [
                $cached['list'],
                (int) ($cached['totalitems'] ?? count($cached['list'])),
                null,
            ];
        }

        try {
            $res = (new AplicaresController)->referensi_kamar();
            $code = data_get($res, 'metadata.code');

            if (in_array($code, [1, 200])) {
                $list = data_get($res, 'response.list', []);
                $kelas = json_decode(json_encode($list), true) ?? [];
                $total = (int) (data_get($res, 'metadata.totalitems') ?? count($kelas));
                Cache::put('bpjs_aplicares_ref_kelas', [
                    'list' => $kelas,
                    'totalitems' => $total,
                ], now()->addMinutes(30));

                return [$kelas, $total, null];
            }

            return [[], 0, (string) data_get($res, 'metadata.message', 'Gagal memuat referensi kelas dari Aplicares.')];
        } catch (\Throwable $e) {
            return [[], 0, 'Gagal menghubungi BPJS Aplicares: '.$e->getMessage()];
        }
    }
}
