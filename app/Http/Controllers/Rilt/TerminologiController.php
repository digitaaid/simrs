<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\Controller;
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

    private function authorizeAccess(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyPermission(['inacbg', 'satusehat', 'rekam-medis'])) {
            abort(403, 'Anda tidak memiliki akses ke menu Terminologi.');
        }
    }
}
