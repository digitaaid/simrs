<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt;

use App\Http\Controllers\CondititionController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EncounterController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PractitionerController;
use App\Http\Controllers\SatuSehatController;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\PengaturanSatuSehat;
use App\Models\Unit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Inertia\Response;

class SatusehatRiltController extends Controller
{
    public function masterResource(): Response
    {
        $this->authorize('satusehat');

        $resources = $this->loadPostmanResources();
        $categories = array_values(array_unique(array_map(
            static fn (array $item): string => (string) $item['category'],
            $resources
        )));

        return Inertia::render('satusehat/MasterResourceIndex', [
            'resources' => $resources,
            'categories' => $categories,
        ]);
    }

    public function executeFhir(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'method' => 'required|in:GET,POST,PUT,PATCH,DELETE',
            'url' => 'required|string',
            'body' => 'nullable|string',
        ]);

        try {
            $api = new SatuSehatController;
            $tokenRes = $api->token_generate();
            $tokenData = is_object($tokenRes) && method_exists($tokenRes, 'getData') ? $tokenRes->getData(true) : [];
            $token = (string) ($tokenData['access_token'] ?? Cache::get('satusehat_access_token') ?? '');

            if ($token === '') {
                return response()->json([
                    'ok' => false,
                    'status' => 401,
                    'body' => 'Gagal mendapatkan access token Satu Sehat.',
                ], 401);
            }

            $http = Http::withToken($token)->acceptJson()->timeout(20);
            $method = strtoupper($validated['method']);
            $body = trim((string) ($validated['body'] ?? ''));

            if (in_array($method, ['POST', 'PUT', 'PATCH'], true) && $body !== '') {
                $decoded = json_decode($body, true);
                $response = is_array($decoded)
                    ? $http->send($method, $validated['url'], ['json' => $decoded])
                    : $http->withBody($body, 'application/json')->send($method, $validated['url']);
            } else {
                $response = $http->send($method, $validated['url']);
            }

            $pretty = json_encode($response->json() ?? $response->body(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

            return response()->json([
                'ok' => $response->successful(),
                'status' => $response->status(),
                'body' => $pretty ?: $response->body(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'status' => 500,
                'body' => $e->getMessage(),
            ], 500);
        }
    }

    public function patient(Request $request): Response
    {
        $this->authorize('satusehat');

        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', 'all');

        $query = Pasien::query();
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('nama', 'like', $like)
                    ->orWhere('nik', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nomorkartu', 'like', $like)
                    ->orWhere('idpatient', 'like', $like);
            });
        }

        if ($filterSync === 'synced') {
            $query->whereNotNull('idpatient')->where('idpatient', '!=', '');
        } elseif ($filterSync === 'unsynced') {
            $query->where(static fn ($q) => $q->whereNull('idpatient')->orWhere('idpatient', ''));
        }

        $pasiens = $query->orderBy('norm', 'desc')->paginate(15)->withQueryString();
        $totalPasien = Pasien::query()->count();
        $totalSynced = Pasien::query()->whereNotNull('idpatient')->where('idpatient', '!=', '')->count();

        return Inertia::render('satusehat/PatientIndex', [
            'pasiens' => $pasiens,
            'filters' => ['search' => $search, 'filterSync' => $filterSync],
            'stats' => [
                'total' => $totalPasien,
                'synced' => $totalSynced,
                'unsynced' => $totalPasien - $totalSynced,
            ],
        ]);
    }

    public function patientLookup(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $type = (string) $request->input('type', 'nik');
        $value = trim((string) $request->input('value', ''));
        if ($value === '') {
            return response()->json(['ok' => false, 'message' => 'Masukkan NIK atau Patient IHS terlebih dahulu.'], 422);
        }

        try {
            $api = new PatientController;
            $res = $type === 'ihs'
                ? $api->patient_by_id(new Request(['idpatient' => $value]))
                : $api->patient_by_nik(new Request(['nik' => $value]));

            $code = (int) data_get($res, 'metadata.code', 500);

            return response()->json([
                'ok' => $code === 200,
                'message' => (string) data_get($res, 'metadata.message', 'Selesai.'),
                'data' => data_get($res, 'response'),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function patientSync(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $norm = trim((string) $request->input('norm', ''));
        $pasien = Pasien::query()->where('norm', $norm)->first();
        if (! $pasien || empty($pasien->nik)) {
            return back()->with('error', 'Pasien tidak ditemukan atau belum memiliki NIK.');
        }

        try {
            $res = (new PatientController)->get_patient_id(new Request(['nik' => $pasien->nik]));
            if ((int) data_get($res, 'metadata.code') === 200) {
                return back()->with('success', "IHS Number pasien {$pasien->nama} berhasil disinkronkan.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Patient tidak ditemukan di SatuSehat.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal sync Patient: '.$e->getMessage());
        }
    }

    public function practitioner(Request $request): Response
    {
        $this->authorize('satusehat');

        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', 'all');

        $query = Dokter::query();
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('nama', 'like', $like)
                    ->orWhere('kode', 'like', $like)
                    ->orWhere('kodejkn', 'like', $like)
                    ->orWhere('nik', 'like', $like)
                    ->orWhere('idpractitioner', 'like', $like);
            });
        }

        if ($filterSync === 'synced') {
            $query->whereNotNull('idpractitioner')->where('idpractitioner', '!=', '');
        } elseif ($filterSync === 'unsynced') {
            $query->where(static fn ($q) => $q->whereNull('idpractitioner')->orWhere('idpractitioner', ''));
        }

        $dokters = $query->orderBy('nama', 'asc')->paginate(15)->withQueryString();
        $total = Dokter::query()->count();
        $synced = Dokter::query()->whereNotNull('idpractitioner')->where('idpractitioner', '!=', '')->count();

        return Inertia::render('satusehat/PractitionerIndex', [
            'dokters' => $dokters,
            'filters' => ['search' => $search, 'filterSync' => $filterSync],
            'stats' => [
                'total' => $total,
                'synced' => $synced,
                'unsynced' => $total - $synced,
            ],
        ]);
    }

    public function practitionerLookup(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $type = (string) $request->input('type', 'nik');
        $value = trim((string) $request->input('value', ''));
        if ($value === '') {
            return response()->json(['ok' => false, 'message' => 'Masukkan NIK atau Practitioner ID terlebih dahulu.'], 422);
        }

        try {
            $api = new PractitionerController;
            $res = $type === 'ihs'
                ? $api->practitioner_by_id(new Request(['idpractitioner' => $value]))
                : $api->practitioner_by_nik(new Request(['nik' => $value]));

            return response()->json([
                'ok' => (int) data_get($res, 'metadata.code') === 200,
                'message' => (string) data_get($res, 'metadata.message', 'Selesai.'),
                'data' => data_get($res, 'response'),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function practitionerSync(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $dokter = Dokter::query()->find($request->input('id'));
        if (! $dokter || empty($dokter->nik)) {
            return back()->with('error', 'Dokter tidak ditemukan atau belum memiliki NIK.');
        }

        try {
            $res = (new PractitionerController)->practitioner_by_nik(new Request(['nik' => $dokter->nik]));
            $ihs = data_get($res, 'response.entry.0.resource.id');
            if ((int) data_get($res, 'metadata.code') === 200 && $ihs) {
                $dokter->update(['idpractitioner' => $ihs]);

                return back()->with('success', "IHS Practitioner {$dokter->nama} ({$ihs}) berhasil disimpan.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Practitioner tidak ditemukan di SatuSehat.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal sync Practitioner: '.$e->getMessage());
        }
    }

    public function organization(Request $request): Response
    {
        $this->authorize('satusehat');

        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', 'all');

        $query = Unit::query();
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('nama', 'like', $like)
                    ->orWhere('kode', 'like', $like)
                    ->orWhere('idorganization', 'like', $like);
            });
        }

        if ($filterSync === 'synced') {
            $query->whereNotNull('idorganization')->where('idorganization', '!=', '');
        } elseif ($filterSync === 'unsynced') {
            $query->where(static fn ($q) => $q->whereNull('idorganization')->orWhere('idorganization', ''));
        }

        $units = $query->orderBy('nama', 'asc')->paginate(15)->withQueryString();
        $total = Unit::query()->count();
        $synced = Unit::query()->whereNotNull('idorganization')->where('idorganization', '!=', '')->count();

        return Inertia::render('satusehat/OrganizationIndex', [
            'units' => $units,
            'filters' => ['search' => $search, 'filterSync' => $filterSync],
            'stats' => ['total' => $total, 'synced' => $synced, 'unsynced' => $total - $synced],
        ]);
    }

    public function organizationSync(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->input('id'));
        if (! $unit) {
            return back()->with('error', 'Unit tidak ditemukan.');
        }

        try {
            $res = (new OrganizationController)->organization_create(new Request([
                'kode' => $unit->kode,
                'nama' => $unit->nama,
            ]));

            if ((int) data_get($res, 'metadata.code') === 200) {
                return back()->with('success', "Organization unit {$unit->nama} berhasil disinkronkan.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Gagal sync Organization.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal sync Organization: '.$e->getMessage());
        }
    }

    public function location(Request $request): Response
    {
        $this->authorize('satusehat');

        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', 'all');

        $query = Unit::query();
        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('nama', 'like', $like)
                    ->orWhere('kode', 'like', $like)
                    ->orWhere('idlocation', 'like', $like)
                    ->orWhere('idorganization', 'like', $like);
            });
        }

        if ($filterSync === 'synced') {
            $query->whereNotNull('idlocation')->where('idlocation', '!=', '');
        } elseif ($filterSync === 'unsynced') {
            $query->where(static fn ($q) => $q->whereNull('idlocation')->orWhere('idlocation', ''));
        }

        $units = $query->orderBy('nama', 'asc')->paginate(15)->withQueryString();
        $total = Unit::query()->count();
        $synced = Unit::query()->whereNotNull('idlocation')->where('idlocation', '!=', '')->count();

        return Inertia::render('satusehat/LocationIndex', [
            'units' => $units,
            'filters' => ['search' => $search, 'filterSync' => $filterSync],
            'stats' => ['total' => $total, 'synced' => $synced, 'unsynced' => $total - $synced],
        ]);
    }

    public function locationSync(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->input('id'));
        if (! $unit) {
            return back()->with('error', 'Unit tidak ditemukan.');
        }

        try {
            $res = (new LocationController)->location_create(new Request([
                'kode' => $unit->kode,
                'nama' => $unit->nama,
                'idorganization' => $unit->idorganization,
            ]));

            if ((int) data_get($res, 'metadata.code') === 200) {
                return back()->with('success', "Location unit {$unit->nama} berhasil disinkronkan.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Gagal sync Location.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal sync Location: '.$e->getMessage());
        }
    }

    public function encounter(Request $request): Response
    {
        $this->authorize('satusehat');

        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', '');

        $query = Kunjungan::with(['pasien', 'units', 'dokters'])
            ->whereDate('tgl_masuk', $tanggal);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('kode', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like)
                    ->orWhere('idencounter', 'like', $like);
            });
        }

        if ($filterSync === 'synced') {
            $query->whereNotNull('idencounter')->where('idencounter', '!=', '');
        } elseif ($filterSync === 'unsynced') {
            $query->where(static fn ($q) => $q->whereNull('idencounter')->orWhere('idencounter', ''));
        }

        $kunjungans = $query->orderBy('tgl_masuk', 'desc')->paginate(15)->withQueryString();

        return Inertia::render('satusehat/EncounterIndex', [
            'kunjungans' => $kunjungans,
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'search' => $search,
                'filterSync' => $filterSync,
            ],
        ]);
    }

    public function encounterEdit(string $idencounter): Response
    {
        $this->authorize('satusehat');

        $kunjungan = Kunjungan::with([
            'pasien',
            'dokters',
            'units',
            'diagnosas',
            'asesmenrajal',
            'satusehatLogs' => fn ($q) => $q->latest('id')->limit(20),
        ])->firstWhere('idencounter', $idencounter);

        return Inertia::render('satusehat/EncounterEdit', [
            'idencounter' => $idencounter,
            'kunjungan' => $kunjungan,
        ]);
    }

    public function encounterSend(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $kode = trim((string) $request->input('kode', ''));
        $kunjungan = Kunjungan::with(['pasien', 'units', 'dokters'])->firstWhere('kode', $kode);
        if (! $kunjungan) {
            return back()->with('error', 'Data kunjungan tidak ditemukan.');
        }

        try {
            $res = (new EncounterController)->encounter_create(new Request([
                'kodekunjungan' => $kunjungan->kode,
            ]));

            if ((int) data_get($res, 'metadata.code') === 200) {
                return back()->with('success', "Encounter untuk kunjungan {$kunjungan->kode} berhasil dikirim ke SatuSehat.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Gagal mengirim Encounter.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim Encounter: '.$e->getMessage());
        }
    }

    public function condition(Request $request): Response
    {
        $this->authorize('satusehat');

        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));

        $query = Kunjungan::with(['pasien', 'units', 'dokters', 'asesmenrajal'])
            ->whereDate('tgl_masuk', $tanggal);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('kode', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like)
                    ->orWhere('idencounter', 'like', $like);
            });
        }

        $kunjungans = $query->orderBy('tgl_masuk', 'desc')->paginate(15)->withQueryString();

        return Inertia::render('satusehat/ConditionIndex', [
            'kunjungans' => $kunjungans,
            'filters' => ['tanggalperiksa' => $tanggal, 'search' => $search],
        ]);
    }

    public function conditionCreate(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $kode = trim((string) $request->input('kode', ''));
        $kunjungan = Kunjungan::with(['pasien', 'asesmenrajal'])->firstWhere('kode', $kode);
        if (! $kunjungan) {
            return back()->with('error', 'Data kunjungan tidak ditemukan.');
        }

        $pasien = $kunjungan->pasien;
        $asesmen = $kunjungan->asesmenrajal;

        if (empty($pasien?->idpatient)) {
            return back()->with('error', 'Pasien belum memiliki IHS Number (idpatient).');
        }
        if (empty($kunjungan->idencounter)) {
            return back()->with('error', 'Kunjungan belum memiliki Encounter ID.');
        }
        if (empty($asesmen?->icd1)) {
            return back()->with('warning', 'Diagnosa ICD-10 (icd1) pada asesmen belum diisi.');
        }

        $parts = explode(' - ', $asesmen->icd1, 2);

        try {
            $res = (new CondititionController)->condition_create(new Request([
                'patient_id' => $pasien->idpatient,
                'patient_name' => $pasien->nama,
                'encounter_id' => $kunjungan->idencounter,
                'code_idc10' => trim($parts[0]),
                'name_icd10' => trim($parts[1] ?? $parts[0]),
            ]));

            if ((int) data_get($res, 'metadata.code') === 200) {
                return back()->with('success', "Condition untuk kunjungan {$kunjungan->kode} berhasil dikirim ke SatuSehat.");
            }

            return back()->with('error', (string) data_get($res, 'metadata.message', 'Gagal mengirim Condition.'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim Condition: '.$e->getMessage());
        }
    }

    public function pengaturan(): Response
    {
        $this->authorize('satusehat');

        $pengaturan = PengaturanSatuSehat::query()->first();

        return Inertia::render('satusehat/PengaturanSatusehatIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan->baseUrl ?? ''),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'userKey' => (string) ($pengaturan->userKey ?? ''),
                'secretKey' => (string) ($pengaturan->secretKey ?? ''),
                'phone' => (string) ($pengaturan->phone ?? ''),
                'email' => (string) ($pengaturan->email ?? ''),
                'url' => (string) ($pengaturan->url ?? ''),
                'address' => (string) ($pengaturan->address ?? ''),
                'postalCode' => (string) ($pengaturan->postalCode ?? ''),
            ],
            'hasToken' => ! empty(Cache::get('satusehat_access_token')),
        ]);
    }

    public function updatePengaturan(Request $request): RedirectResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string',
            'baseUrl' => 'required|url',
            'authUrl' => 'required|url',
            'userKey' => 'required|string',
            'secretKey' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'url' => 'nullable|string',
            'address' => 'nullable|string',
            'postalCode' => 'nullable|string',
        ]);

        $user = auth()->user();
        $pengaturan = PengaturanSatuSehat::query()->first() ?? new PengaturanSatuSehat;
        $pengaturan->fill($validated);
        $pengaturan->save();

        Cache::forget('satusehat_access_token');

        activity('Update Pengaturan Satu Sehat')
            ->causedBy($user->id)
            ->log('User '.$user->name.' telah memperbaharui pengaturan Satu Sehat');

        return back()->with('success', 'Pengaturan Satu Sehat berhasil disimpan!');
    }

    public function testKoneksi(): JsonResponse
    {
        $this->authorize('satusehat');
        $start = microtime(true);

        try {
            $res = (new SatuSehatController)->token_generate();
            $data = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : (array) $res;
            $hasToken = ! empty($data['access_token']) || ! empty(Cache::get('satusehat_access_token'));

            return response()->json([
                'ok' => $hasToken,
                'code' => $hasToken ? 200 : 401,
                'message' => $hasToken
                    ? 'OAuth2 Token Satu Sehat berhasil diperoleh.'
                    : (string) ($data['message'] ?? 'Gagal mendapatkan token Satu Sehat.'),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal menghubungi Satu Sehat: '.$e->getMessage(),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadPostmanResources(): array
    {
        $path = public_path('satusehat/00. FHIR Resource - Contoh Penggunaan.postman_collection.json');
        if (! file_exists($path)) {
            return [];
        }

        $json = json_decode((string) file_get_contents($path), true);
        if (! is_array($json) || empty($json['item'])) {
            return [];
        }

        $pengaturan = PengaturanSatuSehat::query()->first();
        $baseUrl = rtrim((string) ($pengaturan->baseUrl ?? 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1'), '/');
        $authUrl = rtrim((string) ($pengaturan->authUrl ?? 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1'), '/');
        $orgId = (string) ($pengaturan->kode ?? '');

        $items = [];
        $walk = static function (array $nodes, string $category) use (&$walk, &$items, $baseUrl, $authUrl, $orgId): void {
            foreach ($nodes as $node) {
                if (isset($node['item']) && is_array($node['item'])) {
                    $subCat = $category === '' ? (string) ($node['name'] ?? '') : $category;
                    $walk($node['item'], $subCat);

                    continue;
                }

                if (! isset($node['request'])) {
                    continue;
                }

                $req = $node['request'];
                $method = strtoupper((string) ($req['method'] ?? 'GET'));
                $rawUrl = is_array($req['url'] ?? null)
                    ? (string) ($req['url']['raw'] ?? '')
                    : (string) ($req['url'] ?? '');

                $resolvedUrl = str_replace(
                    ['{{base_url}}', '{{auth_url}}', '{{Org_id}}'],
                    [$baseUrl, $authUrl, $orgId],
                    $rawUrl
                );

                $bodyRaw = (string) ($req['body']['raw'] ?? '');
                if ($bodyRaw !== '' && $orgId !== '') {
                    $bodyRaw = str_replace('{{Org_id}}', $orgId, $bodyRaw);
                }

                $items[] = [
                    'name' => (string) ($node['name'] ?? 'Request'),
                    'category' => $category ?: 'Resource',
                    'method' => $method,
                    'url' => $resolvedUrl,
                    'body' => $bodyRaw,
                ];
            }
        };

        $walk($json['item'], '');

        return $items;
    }
}
