<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Http\Controllers\KodemedisController;
use App\Models\PengaturanKodemedis;
use App\Services\TerminologiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Inertia\Response;

class KodemedisRiltController extends Controller
{
    public function referensi(): Response
    {
        $this->authorize('inacbg');

        $quota = Cache::get('kodemedis_quota');
        $snomedTags = Cache::remember('kodemedis_snomed_tags', now()->addHours(6), function () {
            try {
                $res = (new KodemedisController)->requestApi('GET', 'api/v1/snomed/semantic-tags');

                return ($res['ok'] && is_array($res['data'])) ? $res['data'] : [];
            } catch (\Throwable) {
                return [];
            }
        });

        return Inertia::render('kodemedis/ReferensiKodemedisIndex', [
            'snomedTags' => $snomedTags,
            'searchQuota' => is_array($quota) && isset($quota['searchQuota']) ? (int) $quota['searchQuota'] : null,
            'searchUsed' => is_array($quota) && isset($quota['searchUsed']) ? (int) $quota['searchUsed'] : null,
        ]);
    }

    public function search(Request $request, TerminologiService $terminologi): JsonResponse
    {
        $this->authorize('inacbg');

        $tab = (string) $request->input('tab', 'snomed');
        $query = trim((string) $request->input('query', ''));
        $page = max(0, (int) $request->input('page', 0));
        $size = min(100, max(5, (int) $request->input('size', 20)));

        if ($tab === 'snomed') {
            if ($query === '') {
                return response()->json(['ok' => false, 'message' => 'Kata kunci pencarian SNOMED CT wajib diisi.'], 422);
            }
            $tag = trim((string) $request->input('snomedTag', ''));
            $res = $terminologi->search('snomed', [
                'q' => $query,
                'source' => 'all',
                'domain' => $tag !== '' ? $tag : 'all',
                'count' => $size,
                'offset' => $page * $size,
            ]);
            if (! $res['ok']) {
                return response()->json(['ok' => false, 'message' => $res['message']], 422);
            }
            $items = $terminologi->extractItems($res['data']);
            $results = array_values(array_map(static fn (array $row): array => [
                'concept_id' => (string) ($row['code'] ?? $row['concept_id'] ?? ''),
                'term' => (string) ($row['display'] ?? $row['term'] ?? $row['fsn'] ?? ''),
                'term_id' => (string) ($row['display_id'] ?? $row['term_id'] ?? ''),
                'semantic_tag' => (string) ($row['semantic_tag'] ?? $row['domain'] ?? '-'),
                'score' => $row['score'] ?? null,
            ], $items));

            return response()->json([
                'ok' => true,
                'results' => $results,
                'total' => $terminologi->extractTotal($res['data'], count($results)),
            ]);
        }

        if ($tab === 'icd') {
            $icdMode = (string) $request->input('icdMode', 'catalog');
            $icdSystem = (string) $request->input('icdSystem', 'ICD_10_2010_IM');
            $icdSearchField = (string) $request->input('icdSearchField', 'description');

            if ($icdMode === 'catalog') {
                $payload = [
                    'query' => $query,
                    'search_field' => $icdSearchField,
                    'page' => $page,
                    'size' => $size,
                ];
                if ($icdSystem !== '') {
                    $payload['system'] = $icdSystem;
                }
                $res = (new KodemedisController)->requestApi('POST', 'api/v1/icd/catalog-search', $payload);
                if (! $res['ok']) {
                    return response()->json(['ok' => false, 'message' => $res['message']], 422);
                }
                $data = $res['data'] ?? [];
                $hits = $data['hits'] ?? [];

                return response()->json([
                    'ok' => true,
                    'results' => $hits,
                    'total' => (int) ($data['total'] ?? count($hits)),
                    'total_pages' => (int) ($data['total_pages'] ?? 0),
                    'original_text' => $data['original_text'] ?? null,
                    'translated_text' => $data['translated_text'] ?? null,
                    'searchQuota' => $data['searchQuota'] ?? null,
                    'searchUsed' => $data['searchUsed'] ?? null,
                ]);
            }

            if ($query === '') {
                return response()->json(['ok' => false, 'message' => 'Kata kunci pencarian semantik ICD wajib diisi.'], 422);
            }
            $payload = ['text' => $query];
            if ($icdSystem !== '') {
                $payload['system'] = [$icdSystem];
            }
            $res = (new KodemedisController)->requestApi('POST', 'api/v1/icd/semantic-search', $payload);
            if (! $res['ok']) {
                return response()->json(['ok' => false, 'message' => $res['message']], 422);
            }
            $data = $res['data'] ?? [];
            $results = $data['results'] ?? [];

            return response()->json([
                'ok' => true,
                'results' => $results,
                'total' => count($results),
                'total_pages' => 1,
                'original_text' => $data['original_text'] ?? null,
                'translated_text' => $data['translated_text'] ?? null,
                'searchQuota' => $data['searchQuota'] ?? null,
                'searchUsed' => $data['searchUsed'] ?? null,
            ]);
        }

        if ($tab === 'loinc') {
            if ($query === '') {
                return response()->json(['ok' => false, 'message' => 'Kata kunci pencarian LOINC wajib diisi.'], 422);
            }
            $res = $terminologi->search('loinc', [
                'q' => $query,
                'source' => 'all',
                'scope' => 'all',
                'count' => $size,
                'offset' => $page * $size,
            ]);
            if (! $res['ok']) {
                return response()->json(['ok' => false, 'message' => $res['message']], 422);
            }
            $items = $terminologi->extractItems($res['data']);
            $results = array_values(array_map(static fn (array $row): array => [
                'loinc_num' => (string) ($row['loinc_num'] ?? $row['code'] ?? ''),
                'long_common_name' => (string) ($row['long_common_name'] ?? $row['display'] ?? $row['name'] ?? ''),
                'component' => (string) ($row['component'] ?? $row['nama_lokal'] ?? '-'),
                'system' => (string) ($row['system'] ?? '-'),
                'class' => (string) ($row['class'] ?? $row['kategori_pemeriksaan'] ?? $row['source'] ?? '-'),
                'status' => ! empty($row['is_active']) ? 'ACTIVE' : (string) ($row['status'] ?? 'ACTIVE'),
            ], $items));
            $total = $terminologi->extractTotal($res['data'], count($results));

            return response()->json([
                'ok' => true,
                'results' => $results,
                'total' => $total,
                'total_pages' => (int) ceil($total / max(1, $size)),
            ]);
        }

        if ($tab === 'kfa') {
            if ($query === '') {
                return response()->json(['ok' => false, 'message' => 'Kata kunci pencarian KFA wajib diisi.'], 422);
            }
            $res = $terminologi->search('kfa', [
                'q' => $query,
                'source' => 'all',
                'product_type' => 'all',
                'page' => $page + 1,
                'size' => $size,
            ]);
            if (! $res['ok']) {
                return response()->json(['ok' => false, 'message' => $res['message']], 422);
            }
            $items = $terminologi->extractItems($res['data']);
            $results = array_values(array_map(static fn (array $row): array => [
                'kfa_code' => (string) ($row['kfa_code'] ?? $row['code'] ?? $row['kode_kfa'] ?? ''),
                'display_name' => (string) ($row['name'] ?? $row['display_name'] ?? $row['display'] ?? ''),
                'nama_dagang' => (string) ($row['manufacturer'] ?? $row['nama_dagang'] ?? '-'),
                'dosage_form_name' => (string) ($row['dosage_form_name'] ?? '-'),
                'golongan_obat' => (string) ($row['product_type'] ?? '-'),
                'nie' => (string) ($row['nie'] ?? '-'),
            ], $items));
            $total = $terminologi->extractTotal($res['data'], count($results));

            return response()->json([
                'ok' => true,
                'results' => $results,
                'total' => $total,
                'total_pages' => (int) ceil($total / max(1, $size)),
            ]);
        }

        if ($tab === 'kptl') {
            if ($query === '') {
                return response()->json(['ok' => false, 'message' => 'Nama tindakan/layanan KPTL wajib diisi.'], 422);
            }
            $res = $terminologi->search('kptl', [
                'q' => $query,
                'source' => 'all',
                'mode' => 'all',
                'limit' => $size,
                'offset' => $page * $size,
            ]);
            if (! $res['ok']) {
                return response()->json(['ok' => false, 'message' => $res['message']], 422);
            }
            $items = $terminologi->extractItems($res['data']);
            $results = array_values(array_map(static function (array $row): array {
                $modifiers = $row['modifiers'] ?? null;

                return [
                    'base_code' => (string) ($row['base_code'] ?? $row['code'] ?? ''),
                    'code' => (string) ($row['code'] ?? $row['base_code'] ?? ''),
                    'name' => (string) ($row['name'] ?? $row['display'] ?? ''),
                    'allowed_modifiers_text' => is_array($modifiers) ? json_encode($modifiers, JSON_UNESCAPED_UNICODE) : (string) ($modifiers ?? '-'),
                    'status' => ! empty($row['is_active']) ? 'ACTIVE' : (string) ($row['status'] ?? 'ACTIVE'),
                ];
            }, $items));

            return response()->json([
                'ok' => true,
                'results' => $results,
                'total' => count($results),
            ]);
        }

        return response()->json(['ok' => false, 'message' => 'Tab tidak dikenali.'], 422);
    }

    public function kptlDetail(Request $request, TerminologiService $terminologi): JsonResponse
    {
        $this->authorize('inacbg');

        $baseCode = trim((string) $request->input('base_code', ''));
        if ($baseCode === '') {
            return response()->json(['ok' => false, 'message' => 'Kode KPTL wajib diisi.'], 422);
        }

        $res = $terminologi->lookup('kptl', $baseCode);
        if (! $res['ok']) {
            return response()->json(['ok' => false, 'message' => $res['message']], 422);
        }

        return response()->json([
            'ok' => true,
            'detail' => $terminologi->extractDetail($res['data']),
        ]);
    }

    public function pengaturan(): Response
    {
        $this->authorize('inacbg');

        $pengaturan = PengaturanKodemedis::first();

        return Inertia::render('kodemedis/PengaturanKodemedisIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan->baseUrl ?? ''),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'apiKeyFaskes' => (string) ($pengaturan->apiKeyFaskes ?? ''),
                'email' => (string) ($pengaturan->email ?? ''),
                'apiKeyEmail' => (string) ($pengaturan->apiKeyEmail ?? ''),
            ],
        ]);
    }

    public function updatePengaturan(Request $request): RedirectResponse
    {
        $this->authorize('inacbg');

        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string',
            'baseUrl' => 'required|url',
            'authUrl' => 'nullable|url',
            'apiKeyFaskes' => 'required|string',
            'email' => 'nullable|string',
            'apiKeyEmail' => 'nullable|string',
        ]);

        $user = auth()->user();
        $pengaturan = PengaturanKodemedis::first() ?? new PengaturanKodemedis;
        $pengaturan->nama = trim($validated['nama']);
        $pengaturan->kode = trim($validated['kode']);
        $pengaturan->baseUrl = rtrim(trim($validated['baseUrl']), '/').'/';
        $pengaturan->authUrl = ! empty($validated['authUrl']) ? rtrim(trim($validated['authUrl']), '/').'/' : null;
        $pengaturan->apiKeyFaskes = trim($validated['apiKeyFaskes']);
        $pengaturan->email = ! empty($validated['email']) ? trim($validated['email']) : null;
        $pengaturan->apiKeyEmail = ! empty($validated['apiKeyEmail']) ? trim($validated['apiKeyEmail']) : null;
        $pengaturan->save();

        Cache::forget('kodemedis_token');
        Cache::forget('kodemedis_username');

        activity('Update Pengaturan Kode Medis')
            ->causedBy($user->id)
            ->log('User '.$user->name.' telah memperbaharui pengaturan Kode Medis');

        return back()->with('success', 'Pengaturan Kode Medis berhasil disimpan!');
    }

    public function testKoneksi(): JsonResponse
    {
        $this->authorize('inacbg');
        $start = microtime(true);

        $pengaturan = PengaturanKodemedis::first();
        if (! $pengaturan) {
            return response()->json([
                'ok' => false,
                'code' => 422,
                'message' => 'Pengaturan Kode Medis belum disimpan.',
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        }

        try {
            $controller = new KodemedisController;
            $api = $controller->api();
            $authBase = rtrim((string) ($api->auth_url ?: $api->base_url), '/').'/';
            $response = Http::acceptJson()->timeout(15)->post($authBase.'api/v1/auth/token', [
                'tenantCode' => $api->tenant_code,
                'apiKey' => $api->api_key_faskes,
            ]);

            $code = $response->status();
            $json = $response->json();
            $ok = $response->successful() && ! empty($json['token']);

            if ($ok) {
                Cache::put('kodemedis_token', $json['token'], now()->addHours(3));
                if (! empty($json['username'])) {
                    Cache::put('kodemedis_username', $json['username'], now()->addHours(3));
                }
                $message = 'Berhasil terhubung dan mendapatkan token Kode Medis'.(! empty($json['username']) ? ' (Username: '.$json['username'].')' : '').'.';
            } else {
                $message = data_get($json, 'message') ?? data_get($json, 'error') ?? 'Gagal mendapatkan token dari server Kode Medis.';
            }
        } catch (\Throwable $th) {
            $ok = false;
            $code = 500;
            $message = 'Gagal menghubungi server Kode Medis: '.$th->getMessage();
        }

        return response()->json([
            'ok' => $ok,
            'code' => $code,
            'message' => $message,
            'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            'checked_at' => now()->format('Y-m-d H:i:s'),
        ]);
    }
}
