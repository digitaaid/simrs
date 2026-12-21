<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
use App\Http\Controllers\VclaimController;
use App\Services\TerminologiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TerminologiController extends Controller
{
    public function index(TerminologiService $service, string $type = 'snomed'): Response
    {
        $this->authorizeAccess();
        abort_unless(in_array($type, TerminologiService::SUPPORTED_TYPES, true), 404);

        return Inertia::render('terminologi/TerminologiIndex', [
            'initialType' => $type,
            'baseUrl' => $service->baseUrl(),
            'supportedTypes' => TerminologiService::SUPPORTED_TYPES,
        ]);
    }

    public function testKoneksi(TerminologiService $service): JsonResponse
    {
        $this->authorizeAccess();

        $token = $service->getToken(true);
        if ($token) {
            return response()->json([
                'ok' => true,
                'message' => 'Koneksi & token API Terminologi berhasil diverifikasi.',
            ]);
        }

        return response()->json([
            'ok' => false,
            'message' => 'Gagal terhubung atau mendapatkan token dari API Terminologi.',
        ], 422);
    }

    public function search(Request $request, TerminologiService $service): JsonResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'type' => 'required|string|in:'.implode(',', TerminologiService::SUPPORTED_TYPES),
            'q' => 'required|string|min:2',
            'source' => 'nullable|string',
            'domain' => 'nullable|string',
            'product_type' => 'nullable|string',
            'scope' => 'nullable|string',
            'mode' => 'nullable|string',
            'count' => 'nullable|integer|min:1|max:100',
            'limit' => 'nullable|integer|min:1|max:100',
            'size' => 'nullable|integer|min:1|max:100',
            'offset' => 'nullable|integer|min:0',
            'page' => 'nullable|integer|min:1',
        ], [
            'q.required' => 'Kata kunci pencarian wajib diisi.',
            'q.min' => 'Kata kunci pencarian minimal 2 karakter.',
        ]);

        $type = (string) $validated['type'];
        if (in_array($type, ['icd10', 'icd9'], true)) {
            return $this->searchVclaim($type, trim((string) $validated['q']));
        }

        $query = collect($validated)->except('type')->all();
        $res = $service->search($type, $query);

        if (! $res['ok']) {
            return response()->json([
                'ok' => false,
                'message' => $res['message'],
                'items' => [],
                'total' => 0,
            ], $res['status'] >= 400 ? $res['status'] : 422);
        }

        $items = $service->extractItems($res['data']);
        $total = $service->extractTotal($res['data'], count($items));

        return response()->json([
            'ok' => true,
            'message' => count($items) > 0
                ? 'Ditemukan '.count($items).' data '.strtoupper($type).'.'
                : 'Tidak ada data '.strtoupper($type).' yang cocok.',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function lookup(Request $request, TerminologiService $service): JsonResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'type' => 'required|string|in:'.implode(',', TerminologiService::SUPPORTED_TYPES),
            'code' => 'required|string|min:1',
            'source' => 'nullable|string',
        ], [
            'code.required' => 'Kode terminologi wajib diisi.',
        ]);

        $type = (string) $validated['type'];
        $code = trim((string) $validated['code']);
        if (in_array($type, ['icd10', 'icd9'], true)) {
            return $this->lookupVclaim($type, $code);
        }

        $source = (string) ($validated['source'] ?? 'all');

        $res = $service->lookup($type, $code, $source);
        if (! $res['ok']) {
            return response()->json([
                'ok' => false,
                'message' => $res['message'],
                'detail' => null,
            ], $res['status'] >= 400 ? $res['status'] : 422);
        }

        $detail = $service->extractDetail($res['data']);
        if (! $detail) {
            return response()->json([
                'ok' => false,
                'message' => "Detail kode {$code} tidak ditemukan.",
                'detail' => null,
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'type' => strtoupper($type),
            'code' => $code,
            'detail' => $detail,
        ]);
    }

    private function searchVclaim(string $type, string $q): JsonResponse
    {
        [$ok, $status, $message, $items] = $this->fetchVclaimItems($type, $q);

        if (! $ok) {
            return response()->json([
                'ok' => false,
                'message' => $message,
                'items' => [],
                'total' => 0,
            ], $status >= 400 && $status < 600 ? $status : 422);
        }

        return response()->json([
            'ok' => true,
            'message' => count($items) > 0
                ? 'Ditemukan '.count($items).' data '.strtoupper($type).' dari VClaim BPJS.'
                : 'Tidak ada data '.strtoupper($type).' yang cocok di VClaim BPJS.',
            'items' => $items,
            'total' => count($items),
        ]);
    }

    private function lookupVclaim(string $type, string $code): JsonResponse
    {
        [$ok, $status, $message, $items] = $this->fetchVclaimItems($type, $code);

        if (! $ok) {
            return response()->json([
                'ok' => false,
                'message' => $message,
                'detail' => null,
            ], $status >= 400 && $status < 600 ? $status : 422);
        }

        $detail = collect($items)->first(
            static fn (array $item): bool => strcasecmp((string) ($item['kode'] ?? ''), $code) === 0
        ) ?? ($items[0] ?? null);

        if (! $detail) {
            return response()->json([
                'ok' => false,
                'message' => "Detail kode {$code} tidak ditemukan di VClaim BPJS.",
                'detail' => null,
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'type' => strtoupper($type),
            'code' => $code,
            'detail' => $detail,
        ]);
    }

    /**
     * @return array{0: bool, 1: int, 2: string, 3: array<int, array<string, mixed>>}
     */
    private function fetchVclaimItems(string $type, string $keyword): array
    {
        try {
            $vclaim = app(VclaimController::class);
            if ($type === 'icd10') {
                $response = $vclaim->ref_diagnosa(new Request(['diagnosa' => $keyword]));
                $dataKey = 'diagnosa';
            } else {
                $response = $vclaim->ref_procedure(new Request(['procedure' => $keyword]));
                $dataKey = 'procedure';
            }

            $payload = $response instanceof JsonResponse
                ? $response->getData(true)
                : (json_decode(json_encode($response), true) ?? []);
            $code = (int) ($payload['metadata']['code'] ?? 0);
            $message = (string) ($payload['metadata']['message'] ?? 'Gagal mengambil data dari VClaim BPJS.');

            if ($code !== 200) {
                return [false, $code, $message, []];
            }

            $rawItems = $payload['response'][$dataKey] ?? [];
            $items = is_array($rawItems) ? array_values(array_map(static function (array $row) use ($type): array {
                $kode = (string) ($row['kode'] ?? '');
                $nama = (string) ($row['nama'] ?? '');

                return [
                    'kode' => $kode,
                    'nama' => $nama,
                    'code' => $kode,
                    'display' => $nama,
                    'source' => 'VClaim BPJS',
                    'system' => $type === 'icd10' ? 'http://hl7.org/fhir/sid/icd-10' : 'http://hl7.org/fhir/sid/icd-9-cm',
                ];
            }, array_filter($rawItems, 'is_array'))) : [];

            return [true, 200, $message, $items];
        } catch (\Throwable $e) {
            return [false, 500, 'Gagal menghubungi VClaim BPJS: '.$e->getMessage(), []];
        }
    }

    private function authorizeAccess(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyPermission(['inacbg', 'satusehat', 'rekam-medis'])) {
            abort(403, 'Anda tidak memiliki akses ke menu Terminologi.');
        }
    }
}
