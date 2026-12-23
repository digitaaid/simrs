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
use App\Models\KunjunganDiagnosa;
use App\Models\Pasien;
use App\Models\Pengaturan;
use App\Models\PengaturanSatuSehat;
use App\Models\SatusehatLog;
use App\Models\Unit;
use App\Support\ApiAuditLogger;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Laravolt\Indonesia\Models\Kabupaten;
use Laravolt\Indonesia\Models\Kecamatan;
use Laravolt\Indonesia\Models\Kelurahan;
use Laravolt\Indonesia\Models\Provinsi;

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

    public function patientSync(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('satusehat');

        $norm = trim((string) $request->input('norm', ''));
        $pasien = Pasien::query()->where('norm', $norm)->first();
        if (! $pasien || empty($pasien->nik)) {
            $message = 'Pasien tidak ditemukan atau belum memiliki NIK.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => 422,
                    'not_found' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        try {
            $nik = trim((string) $pasien->nik);
            $res = (new PatientController)->get_patient_id(new Request(['nik' => $nik, 'norm' => $pasien->norm]));
            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $idpatient = trim((string) data_get($res, 'response.entry.0.resource.id', ''));
                if ($idpatient !== '' && $pasien->idpatient !== $idpatient) {
                    $pasien->update(['idpatient' => $idpatient]);
                }

                $finalId = $pasien->fresh()?->idpatient ?: ($idpatient !== '' ? $idpatient : null);
                $message = $finalId
                    ? "IHS Number pasien {$pasien->nama} berhasil disinkronkan ({$finalId})."
                    : "IHS Number pasien {$pasien->nama} berhasil disinkronkan.";

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'code' => 200,
                        'not_found' => false,
                        'message' => $message,
                        'idpatient' => $finalId,
                    ]);
                }

                return back()->with('success', $message);
            }

            $message = (string) data_get($res, 'metadata.message', 'Data Pasien Tidak Ditemukan Di Server Satu Sehat');
            $isNotFound = $code === 404 || str_contains(mb_strtolower($message), 'tidak ditemukan');
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => $code,
                    'not_found' => $isNotFound,
                    'message' => $message,
                ], $isNotFound ? 404 : 500);
            }

            return back()->with('error', $message);
        } catch (\Throwable $e) {
            $message = 'Gagal sync Patient: '.$e->getMessage();
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => 500,
                    'not_found' => false,
                    'message' => $message,
                ], 500);
            }

            return back()->with('error', $message);
        }
    }

    public function patientCreatePayload(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $norm = trim((string) $request->query('norm', ''));
        $pasien = Pasien::query()->where('norm', $norm)->first();
        if (! $pasien) {
            return response()->json([
                'ok' => false,
                'message' => 'Data pasien tidak ditemukan di SIMRS.',
            ], 404);
        }

        $admin = PatientController::resolveAdministrativeCodes(
            $pasien->provinsi_id,
            $pasien->kabupaten_id,
            $pasien->kecamatan_id,
            $pasien->desa_id,
        );

        $genderRaw = strtoupper(trim((string) ($pasien->gender ?? '')));
        $gender = in_array($genderRaw, ['P', 'F', 'FEMALE', 'PEREMPUAN'], true) ? 'P' : 'L';

        $maritalRaw = strtoupper(trim((string) ($pasien->status_pernikahan ?? 'U')));
        $maritalMap = [
            'KAWIN' => 'M',
            'MENIKAH' => 'M',
            'M' => 'M',
            'CERAI HIDUP' => 'D',
            'CERAI' => 'D',
            'D' => 'D',
            'CERAI MATI' => 'W',
            'W' => 'W',
            'BELUM KAWIN' => 'U',
            'BELUM MENIKAH' => 'U',
            'SINGLE' => 'U',
            'U' => 'U',
        ];
        $maritalStatus = $maritalMap[$maritalRaw] ?? 'U';

        return response()->json([
            'ok' => true,
            'data' => [
                'norm' => $pasien->norm,
                'nik' => (string) ($pasien->nik ?? ''),
                'nama' => (string) ($pasien->nama ?? ''),
                'gender' => $gender,
                'tgl_lahir' => $pasien->tgl_lahir ? $pasien->tgl_lahir->format('Y-m-d') : '',
                'alamat' => (string) ($pasien->alamat ?? ''),
                'city_name' => (string) ($admin['city_name'] ?: ($pasien->kabupaten_id ?? '')),
                'postal_code' => (string) ($pasien->kode_pos ?? ''),
                'province_code' => (string) ($admin['province'] ?? ''),
                'city_code' => (string) ($admin['city'] ?? ''),
                'district_code' => (string) ($admin['district'] ?? ''),
                'village_code' => (string) ($admin['village'] ?? ''),
                'rt' => (string) ($pasien->rt ?? ''),
                'rw' => (string) ($pasien->rw ?? ''),
                'marital_status' => $maritalStatus,
                'multiple_birth' => (int) ($pasien->multiple_birth ?? 0),
                'deceased' => (bool) ($pasien->is_meninggal ?? false),
                'contact_name' => (string) ($pasien->nama_kontak ?? ''),
                'contact_phone' => (string) ($pasien->no_hp_kontak ?? ''),
            ],
        ]);
    }

    public function patientCreate(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'norm' => ['required', 'string'],
            'nik' => ['required', 'string'],
            'nama' => ['required', 'string'],
            'gender' => ['required', 'string'],
            'tgl_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'city_name' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string'],
            'province_code' => ['required', 'string'],
            'city_code' => ['required', 'string'],
            'district_code' => ['required', 'string'],
            'village_code' => ['required', 'string'],
            'rt' => ['nullable', 'string'],
            'rw' => ['nullable', 'string'],
            'marital_status' => ['nullable', 'string'],
            'multiple_birth' => ['nullable', 'integer', 'min:0'],
            'deceased' => ['nullable', 'boolean'],
            'contact_name' => ['nullable', 'string'],
            'contact_phone' => ['nullable', 'string'],
        ], [
            'province_code.required' => 'Kode wilayah provinsi wajib diisi.',
            'city_code.required' => 'Kode wilayah kabupaten/kota wajib diisi.',
            'district_code.required' => 'Kode wilayah kecamatan wajib diisi.',
            'village_code.required' => 'Kode wilayah kelurahan/desa wajib diisi.',
        ]);

        try {
            $res = (new PatientController)->patient_create(new Request($validated));
            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $pasien = Pasien::query()->where('norm', $validated['norm'])->first();
                $idpatient = $pasien?->idpatient
                    ?? data_get($res, 'response.id')
                    ?? data_get($res, 'response.data.patient_id');

                return response()->json([
                    'ok' => true,
                    'code' => 200,
                    'message' => $idpatient
                        ? "Patient ID berhasil dibuat di Satu Sehat ({$idpatient})."
                        : 'Patient berhasil didaftarkan ke Satu Sehat.',
                    'idpatient' => $idpatient,
                    'data' => data_get($res, 'response'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'code' => $code,
                'message' => (string) data_get($res, 'metadata.message', 'Gagal mendaftarkan pasien ke Satu Sehat.'),
                'data' => data_get($res, 'response'),
            ], $code >= 400 && $code < 600 ? $code : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal membuat Patient di Satu Sehat: '.$e->getMessage(),
            ], 500);
        }
    }

    public function patientLogNikAccess(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'action' => ['required', 'in:reveal,copy'],
            'field' => ['nullable', 'in:nik,idpatient'],
            'source' => ['required', 'in:table,lookup_input,lookup_modal,create_modal'],
            'norm' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        if ($user === null) {
            return response()->json(['ok' => false], 401);
        }

        $action = (string) $validated['action'];
        $field = (string) ($validated['field'] ?? 'nik');
        $source = (string) $validated['source'];
        $norm = trim((string) ($validated['norm'] ?? ''));
        $pasien = $norm !== '' ? Pasien::query()->where('norm', $norm)->first() : null;

        $fieldLabel = $field === 'idpatient' ? 'Patient ID' : 'NIK pasien';
        $logName = $field === 'idpatient'
            ? 'Keamanan - Akses Patient ID SATUSEHAT'
            : 'Keamanan - Akses NIK Pasien SATUSEHAT';

        $sourceLabels = [
            'table' => 'tabel pasien',
            'lookup_input' => 'form cek langsung',
            'lookup_modal' => 'modal hasil lookup',
            'create_modal' => 'modal daftar patient ID',
        ];
        $sourceLabel = $sourceLabels[$source] ?? $source;
        $actionLabel = $action === 'copy' ? 'menyalin' : 'melihat nilai penuh';

        $logger = activity($logName)
            ->causedBy($user)
            ->withProperties([
                'module' => 'SATUSEHAT',
                'page' => 'Patient',
                'field' => $field,
                'action' => $action,
                'source' => $source,
                'authorized' => true,
            ]);

        if ($pasien !== null) {
            $logger->performedOn($pasien);
        }

        $logger->log("User {$user->name} {$actionLabel} {$fieldLabel} pada halaman SATUSEHAT Patient ({$sourceLabel})");

        return response()->json(['ok' => true]);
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

    public function practitionerSync(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('satusehat');

        $dokter = Dokter::query()->find($request->input('id'));
        if (! $dokter || empty($dokter->nik)) {
            $message = 'Dokter tidak ditemukan atau belum memiliki NIK.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => 422,
                    'not_found' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        try {
            $nik = trim((string) $dokter->nik);
            $res = (new PractitionerController)->practitioner_by_nik(new Request(['nik' => $nik]));
            $code = (int) data_get($res, 'metadata.code', 500);
            $ihs = trim((string) data_get($res, 'response.entry.0.resource.id', ''));

            if ($code === 200 && $ihs !== '') {
                $dokter->update(['idpractitioner' => $ihs]);
                $message = "Practitioner ID {$dokter->nama} ({$ihs}) berhasil disimpan.";

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'code' => 200,
                        'not_found' => false,
                        'message' => $message,
                        'idpractitioner' => $ihs,
                    ]);
                }

                return back()->with('success', $message);
            }

            $message = (string) data_get($res, 'metadata.message', 'Data Practitioner Tidak Ditemukan Di Server Satu Sehat.');
            $isNotFound = $code === 404 || ($code === 200 && $ihs === '') || str_contains(mb_strtolower($message), 'tidak ditemukan');
            if ($code === 200 && $ihs === '') {
                $message = 'Data Practitioner Tidak Ditemukan Di Server Satu Sehat.';
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => $isNotFound ? 404 : $code,
                    'not_found' => $isNotFound,
                    'message' => $message,
                ], $isNotFound ? 404 : 500);
            }

            return back()->with('error', $message);
        } catch (\Throwable $e) {
            $message = 'Gagal mengambil Practitioner ID: '.$e->getMessage();
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => 500,
                    'not_found' => false,
                    'message' => $message,
                ], 500);
            }

            return back()->with('error', $message);
        }
    }

    public function practitionerLogNikAccess(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'action' => ['required', 'in:reveal,copy'],
            'field' => ['nullable', 'in:nik,idpractitioner'],
            'source' => ['required', 'in:table,lookup_input,lookup_modal'],
            'id' => ['nullable', 'integer'],
            'norm' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        if ($user === null) {
            return response()->json(['ok' => false], 401);
        }

        $action = (string) $validated['action'];
        $field = (string) ($validated['field'] ?? 'nik');
        $source = (string) $validated['source'];
        $dokterId = $validated['id'] ?? (isset($validated['norm']) && ctype_digit($validated['norm']) ? (int) $validated['norm'] : null);
        $dokter = $dokterId !== null ? Dokter::query()->find($dokterId) : null;

        $fieldLabel = $field === 'idpractitioner' ? 'Practitioner ID' : 'NIK dokter/nakes';
        $logName = $field === 'idpractitioner'
            ? 'Keamanan - Akses Practitioner ID SATUSEHAT'
            : 'Keamanan - Akses NIK Practitioner SATUSEHAT';

        $sourceLabels = [
            'table' => 'tabel dokter',
            'lookup_input' => 'form cek langsung',
            'lookup_modal' => 'modal hasil lookup',
        ];
        $sourceLabel = $sourceLabels[$source] ?? $source;
        $actionLabel = $action === 'copy' ? 'menyalin' : 'melihat nilai penuh';

        $logger = activity($logName)
            ->causedBy($user)
            ->withProperties([
                'module' => 'SATUSEHAT',
                'page' => 'Practitioner',
                'field' => $field,
                'action' => $action,
                'source' => $source,
                'authorized' => true,
            ]);

        if ($dokter !== null) {
            $logger->performedOn($dokter);
        }

        $logger->log("User {$user->name} {$actionLabel} {$fieldLabel} pada halaman SATUSEHAT Practitioner ({$sourceLabel})");

        return response()->json(['ok' => true]);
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

    public function organizationLookup(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $type = (string) $request->input('type', 'name');
        $value = trim((string) $request->input('value', ''));

        if ($type !== 'partof' && $value === '') {
            return response()->json([
                'ok' => false,
                'message' => $type === 'id'
                    ? 'Masukkan Organization ID terlebih dahulu.'
                    : 'Masukkan nama Organization terlebih dahulu.',
            ], 422);
        }

        try {
            $api = new OrganizationController;
            $res = match ($type) {
                'id' => $api->organization_by_id(new Request(['id' => $value])),
                'partof' => $api->organization_search_by_partof(new Request(['partof' => $value])),
                default => $api->organization_search_by_name(new Request(['name' => $value])),
            };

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

    public function organizationSync(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->input('id'));
        if (! $unit) {
            $message = 'Unit tidak ditemukan.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 404, 'message' => $message], 404);
            }

            return back()->with('error', $message);
        }

        try {
            $res = (new OrganizationController)->organization_create(new Request([
                'kode' => $unit->kode,
                'nama' => $unit->nama,
            ]));

            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $idOrg = $unit->fresh()?->idorganization
                    ?? data_get($res, 'response.id');
                $message = $idOrg
                    ? "Organization unit {$unit->nama} berhasil disinkronkan ({$idOrg})."
                    : "Organization unit {$unit->nama} berhasil disinkronkan.";

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'code' => 200,
                        'message' => $message,
                        'idorganization' => $idOrg,
                    ]);
                }

                return back()->with('success', $message);
            }

            $message = (string) data_get($res, 'metadata.message', 'Gagal sync Organization.');
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => $code, 'message' => $message], 500);
            }

            return back()->with('error', $message);
        } catch (\Throwable $e) {
            $message = 'Gagal sync Organization: '.$e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 500, 'message' => $message], 500);
            }

            return back()->with('error', $message);
        }
    }

    public function organizationEditPayload(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->query('id'));
        if (! $unit) {
            return response()->json(['ok' => false, 'message' => 'Unit tidak ditemukan.'], 404);
        }

        if (empty($unit->idorganization)) {
            return response()->json(['ok' => false, 'message' => 'Unit ini belum memiliki Organization ID.'], 422);
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $pengaturan = Pengaturan::current();

        $payload = [
            'unit_id' => $unit->id,
            'id' => (string) $unit->idorganization,
            'organization_id' => trim((string) ($api->kode ?? '')),
            'identifier' => (string) $unit->nama,
            'name' => (string) $unit->nama,
            'active' => true,
            'type_code' => 'dept',
            'type_display' => 'Hospital Department',
            'phone' => trim((string) ($api->phone ?: $pengaturan->telepon ?: '')),
            'email' => trim((string) ($api->email ?: $pengaturan->email ?: '')),
            'url' => trim((string) ($api->url ?: $pengaturan->website ?: '')),
            'address' => trim((string) ($api->address ?: $pengaturan->alamat ?: '')),
            'postalCode' => trim((string) ($api->postalCode ?? '')),
            'province' => trim((string) ($api->province ?? '')),
            'city' => trim((string) ($api->city ?? '')),
            'district' => trim((string) ($api->district ?? '')),
            'village' => trim((string) ($api->village ?? '')),
        ];

        try {
            $res = (new OrganizationController)->organization_by_id(new Request(['id' => $unit->idorganization]));
            if ((int) data_get($res, 'metadata.code') === 200 && data_get($res, 'response.resourceType') === 'Organization') {
                $remote = data_get($res, 'response');
                $payload['name'] = (string) (data_get($remote, 'name') ?: $payload['name']);
                $payload['identifier'] = (string) (data_get($remote, 'identifier.0.value') ?: $payload['identifier']);
                $payload['active'] = (bool) data_get($remote, 'active', true);
                $payload['type_code'] = (string) (data_get($remote, 'type.0.coding.0.code') ?: $payload['type_code']);
                $payload['type_display'] = (string) (data_get($remote, 'type.0.coding.0.display') ?: $payload['type_display']);

                foreach ((array) data_get($remote, 'telecom', []) as $tel) {
                    $sys = data_get($tel, 'system');
                    $val = (string) data_get($tel, 'value', '');
                    if ($sys === 'phone' && $val !== '') {
                        $payload['phone'] = $val;
                    } elseif ($sys === 'email' && $val !== '') {
                        $payload['email'] = $val;
                    } elseif ($sys === 'url' && $val !== '') {
                        $payload['url'] = $val;
                    }
                }

                $addr = data_get($remote, 'address.0');
                if ($addr) {
                    $line0 = (string) data_get($addr, 'line.0', '');
                    if ($line0 !== '') {
                        $payload['address'] = $line0;
                    }
                    $postal = (string) data_get($addr, 'postalCode', '');
                    if ($postal !== '') {
                        $payload['postalCode'] = $postal;
                    }

                    foreach ((array) data_get($addr, 'extension.0.extension', []) as $ext) {
                        $url = data_get($ext, 'url');
                        $valCode = (string) data_get($ext, 'valueCode', '');
                        if (in_array($url, ['province', 'city', 'district', 'village'], true) && $valCode !== '') {
                            $payload[$url] = $valCode;
                        }
                    }
                }
            }
        } catch (\Throwable) {
            // Gunakan fallback data lokal & pengaturan bila remote gagal diambil.
        }

        return response()->json([
            'ok' => true,
            'data' => $payload,
        ]);
    }

    public function organizationUpdate(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'unit_id' => ['required', 'integer'],
            'id' => ['required', 'string'],
            'organization_id' => ['required', 'string'],
            'identifier' => ['required', 'string'],
            'name' => ['required', 'string'],
            'active' => ['nullable', 'boolean'],
            'type_code' => ['required', 'string'],
            'type_display' => ['required', 'string'],
            'phone' => ['required', 'string'],
            'email' => ['required', 'email'],
            'url' => ['required', 'string'],
            'address' => ['required', 'string'],
            'postalCode' => ['required', 'string'],
            'province' => ['required', 'string'],
            'city' => ['required', 'string'],
            'district' => ['required', 'string'],
            'village' => ['required', 'string'],
        ]);

        $unit = Unit::query()->find($validated['unit_id']);
        if (! $unit) {
            return response()->json(['ok' => false, 'message' => 'Unit tidak ditemukan.'], 404);
        }

        try {
            $res = (new OrganizationController)->organization_update(new Request($validated));
            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $unit->update(['nama' => $validated['name']]);

                return response()->json([
                    'ok' => true,
                    'code' => 200,
                    'message' => "Organization {$validated['name']} berhasil diperbarui di Satu Sehat.",
                    'data' => data_get($res, 'response'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'code' => $code,
                'message' => (string) data_get($res, 'metadata.message', 'Gagal memperbarui Organization.'),
                'data' => data_get($res, 'response'),
            ], $code >= 400 && $code < 600 ? $code : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal update Organization: '.$e->getMessage(),
            ], 500);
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

    public function locationLookup(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $type = (string) $request->input('type', 'name');
        $value = trim((string) $request->input('value', ''));

        if ($type !== 'organization' && $value === '') {
            return response()->json([
                'ok' => false,
                'message' => $type === 'id'
                    ? 'Masukkan Location ID terlebih dahulu.'
                    : 'Masukkan nama Location terlebih dahulu.',
            ], 422);
        }

        try {
            $api = new LocationController;
            $res = match ($type) {
                'id' => $api->location_by_id(new Request(['id' => $value])),
                'organization' => $api->location_search_by_org(new Request(['organization' => $value])),
                default => $api->location_search_by_name(new Request(['name' => $value])),
            };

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

    public function locationSync(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->input('id'));
        if (! $unit) {
            $message = 'Unit tidak ditemukan.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 404, 'message' => $message], 404);
            }

            return back()->with('error', $message);
        }

        if (empty($unit->idorganization)) {
            $message = "Unit {$unit->nama} belum memiliki Organization ID. Sinkronkan Organization terlebih dahulu.";
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 422, 'message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        try {
            $res = (new LocationController)->location_create(new Request([
                'kode' => $unit->kode,
                'nama' => $unit->nama,
                'idorganization' => $unit->idorganization,
            ]));

            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $idLoc = $unit->fresh()?->idlocation
                    ?? data_get($res, 'response.id');
                $message = $idLoc
                    ? "Location unit {$unit->nama} berhasil disinkronkan ({$idLoc})."
                    : "Location unit {$unit->nama} berhasil disinkronkan.";

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'code' => 200,
                        'message' => $message,
                        'idlocation' => $idLoc,
                    ]);
                }

                return back()->with('success', $message);
            }

            $message = (string) data_get($res, 'metadata.message', 'Gagal sync Location.');
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => $code, 'message' => $message], 500);
            }

            return back()->with('error', $message);
        } catch (\Throwable $e) {
            $message = 'Gagal sync Location: '.$e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 500, 'message' => $message], 500);
            }

            return back()->with('error', $message);
        }
    }

    public function locationEditPayload(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $unit = Unit::query()->find($request->query('id'));
        if (! $unit) {
            return response()->json(['ok' => false, 'message' => 'Unit tidak ditemukan.'], 404);
        }

        if (empty($unit->idlocation)) {
            return response()->json(['ok' => false, 'message' => 'Unit ini belum memiliki Location ID.'], 422);
        }

        $api = PengaturanSatuSehat::firstOrFail();
        $pengaturan = Pengaturan::current();

        $payload = [
            'unit_id' => $unit->id,
            'id' => (string) $unit->idlocation,
            'organization_id' => trim((string) ($unit->idorganization ?: $api->kode ?: '')),
            'identifier' => (string) $unit->kode,
            'name' => (string) $unit->nama,
            'description' => trim('Unit '.$unit->nama.($unit->lokasi ? ' Lokasi '.$unit->lokasi : '')),
            'status' => 'active',
            'physical_type_code' => 'ro',
            'physical_type_display' => 'Room',
            'phone' => trim((string) ($api->phone ?: $pengaturan->telepon ?: '')),
            'email' => trim((string) ($api->email ?: $pengaturan->email ?: '')),
            'url' => trim((string) ($api->url ?: $pengaturan->website ?: '')),
            'address' => trim((string) ($api->address ?: $pengaturan->alamat ?: '')),
            'postalCode' => trim((string) ($api->postalCode ?? '')),
            'province' => trim((string) ($api->province ?? '')),
            'city' => trim((string) ($api->city ?? '')),
            'district' => trim((string) ($api->district ?? '')),
            'village' => trim((string) ($api->village ?? '')),
            'rt' => '',
            'rw' => '',
            'longitude' => 0.0,
            'latitude' => 0.0,
            'altitude' => 0.0,
        ];

        try {
            $res = (new LocationController)->location_by_id(new Request(['id' => $unit->idlocation]));
            if ((int) data_get($res, 'metadata.code') === 200 && data_get($res, 'response.resourceType') === 'Location') {
                $remote = data_get($res, 'response');
                $payload['name'] = (string) (data_get($remote, 'name') ?: $payload['name']);
                $payload['description'] = (string) (data_get($remote, 'description') ?: $payload['description']);
                $payload['identifier'] = (string) (data_get($remote, 'identifier.0.value') ?: $payload['identifier']);
                $payload['status'] = (string) (data_get($remote, 'status') ?: $payload['status']);
                $payload['physical_type_code'] = (string) (data_get($remote, 'physicalType.coding.0.code') ?: $payload['physical_type_code']);
                $payload['physical_type_display'] = (string) (data_get($remote, 'physicalType.coding.0.display') ?: $payload['physical_type_display']);

                $managingRef = (string) data_get($remote, 'managingOrganization.reference', '');
                if (str_starts_with($managingRef, 'Organization/')) {
                    $payload['organization_id'] = substr($managingRef, strlen('Organization/'));
                }

                $payload['longitude'] = (float) data_get($remote, 'position.longitude', 0);
                $payload['latitude'] = (float) data_get($remote, 'position.latitude', 0);
                $payload['altitude'] = (float) data_get($remote, 'position.altitude', 0);

                foreach ((array) data_get($remote, 'telecom', []) as $tel) {
                    $sys = data_get($tel, 'system');
                    $val = (string) data_get($tel, 'value', '');
                    if ($sys === 'phone' && $val !== '') {
                        $payload['phone'] = $val;
                    } elseif ($sys === 'email' && $val !== '') {
                        $payload['email'] = $val;
                    } elseif ($sys === 'url' && $val !== '') {
                        $payload['url'] = $val;
                    }
                }

                $addr = data_get($remote, 'address');
                if ($addr) {
                    $line0 = (string) data_get($addr, 'line.0', '');
                    if ($line0 !== '') {
                        $payload['address'] = $line0;
                    }
                    $postal = (string) data_get($addr, 'postalCode', '');
                    if ($postal !== '') {
                        $payload['postalCode'] = $postal;
                    }

                    foreach ((array) data_get($addr, 'extension.0.extension', []) as $ext) {
                        $url = data_get($ext, 'url');
                        $valCode = (string) data_get($ext, 'valueCode', '');
                        if (in_array($url, ['province', 'city', 'district', 'village', 'rt', 'rw'], true) && $valCode !== '') {
                            $payload[$url] = $valCode;
                        }
                    }
                }
            }
        } catch (\Throwable) {
            // Gunakan fallback data lokal & pengaturan bila remote gagal diambil.
        }

        return response()->json([
            'ok' => true,
            'data' => $payload,
        ]);
    }

    public function locationUpdate(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'unit_id' => ['required', 'integer'],
            'id' => ['required', 'string'],
            'organization_id' => ['required', 'string'],
            'identifier' => ['required', 'string'],
            'name' => ['required', 'string'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:active,suspended,inactive'],
            'physical_type_code' => ['required', 'string'],
            'physical_type_display' => ['required', 'string'],
            'phone' => ['required', 'string'],
            'email' => ['required', 'email'],
            'url' => ['required', 'string'],
            'address' => ['required', 'string'],
            'postalCode' => ['required', 'string'],
            'province' => ['required', 'string'],
            'city' => ['required', 'string'],
            'district' => ['required', 'string'],
            'village' => ['required', 'string'],
            'rt' => ['nullable', 'string'],
            'rw' => ['nullable', 'string'],
            'longitude' => ['nullable', 'numeric'],
            'latitude' => ['nullable', 'numeric'],
            'altitude' => ['nullable', 'numeric'],
        ]);

        $unit = Unit::query()->find($validated['unit_id']);
        if (! $unit) {
            return response()->json(['ok' => false, 'message' => 'Unit tidak ditemukan.'], 404);
        }

        try {
            $res = (new LocationController)->location_update(new Request($validated));
            $code = (int) data_get($res, 'metadata.code', 500);
            if ($code === 200) {
                $unit->update(['nama' => $validated['name']]);

                return response()->json([
                    'ok' => true,
                    'code' => 200,
                    'message' => "Location {$validated['name']} berhasil diperbarui di Satu Sehat.",
                    'data' => data_get($res, 'response'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'code' => $code,
                'message' => (string) data_get($res, 'metadata.message', 'Gagal memperbarui Location.'),
                'data' => data_get($res, 'response'),
            ], $code >= 400 && $code < 600 ? $code : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal update Location: '.$e->getMessage(),
            ], 500);
        }
    }

    public function encounter(Request $request): Response
    {
        $this->authorize('satusehat');

        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', '');

        $api = PengaturanSatuSehat::resolveCredentials();
        $pengaturan = Pengaturan::query()->first();
        $defaultOrganizationId = trim((string) ($api['organization_id'] ?: ($pengaturan?->idorganization ?? '')));

        $baseQuery = Kunjungan::query()->whereDate('tgl_masuk', $tanggal);
        $totalAll = (clone $baseQuery)->count();
        $syncedAll = (clone $baseQuery)
            ->whereNotNull('idencounter')
            ->where('idencounter', '!=', '')
            ->count();
        $unsyncedAll = max(0, $totalAll - $syncedAll);

        $readyAll = 0;
        if ($defaultOrganizationId !== '') {
            $readyAll = (clone $baseQuery)
                ->where(static fn ($q) => $q->whereNull('idencounter')->orWhere('idencounter', ''))
                ->whereHas('pasien', static fn ($q) => $q->whereNotNull('idpatient')->where('idpatient', '!=', ''))
                ->whereHas('dokters', static fn ($q) => $q->whereNotNull('idpractitioner')->where('idpractitioner', '!=', ''))
                ->whereHas('units', static fn ($q) => $q->whereNotNull('idlocation')->where('idlocation', '!=', ''))
                ->count();
        }

        $query = Kunjungan::with(['pasien', 'units', 'dokters', 'diagnosas', 'asesmenrajal'])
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
            'stats' => [
                'total' => $totalAll,
                'synced' => $syncedAll,
                'unsynced' => $unsyncedAll,
                'ready' => $readyAll,
            ],
            'defaultOrganizationId' => $defaultOrganizationId,
        ]);
    }

    /**
     * Bangun data default FHIR R4 Encounter dari record Kunjungan lokal.
     *
     * @return array<string, mixed>
     */
    private function buildEncounterPayloadDefaults(Kunjungan $kunjungan): array
    {
        $kunjungan->loadMissing(['pasien', 'units', 'dokters', 'diagnosas', 'asesmenrajal']);
        $api = PengaturanSatuSehat::resolveCredentials();
        $pengaturan = Pengaturan::query()->first();

        $orgId = trim((string) ($api['organization_id'] ?: ($pengaturan?->idorganization ?? '')));
        $unitNama = (string) ($kunjungan->units?->nama ?? '');
        $isIgd = str_contains(strtolower($unitNama), 'igd') || str_contains(strtolower($unitNama), 'gawat darurat');

        $classCode = $isIgd ? 'EMER' : 'AMB';
        $classDisplay = $isIgd ? 'emergency' : 'ambulatory';

        $startIso = '';
        if (! empty($kunjungan->tgl_masuk)) {
            $startIso = Carbon::parse($kunjungan->tgl_masuk, 'Asia/Jakarta')->toIso8601String();
        }
        $endIso = '';
        if (! empty($kunjungan->tgl_pulang)) {
            $endIso = Carbon::parse($kunjungan->tgl_pulang, 'Asia/Jakarta')->toIso8601String();
        }

        $diagnosis = [];
        $rank = 1;
        foreach ($kunjungan->diagnosas as $diag) {
            $condId = trim((string) ($diag->id_condition ?? ''));
            $icdCode = trim((string) ($diag->kode_icd10 ?? ''));
            if ($condId === '' && $icdCode === '') {
                continue;
            }
            $diagnosis[] = [
                'condition_id' => $condId,
                'icd_code' => $icdCode,
                'display' => trim((string) ($diag->nama_icd10 ?: $icdCode)),
                'use_code' => 'DD',
                'use_display' => 'Discharge diagnosis',
                'rank' => $rank++,
            ];
        }

        if ($diagnosis === [] && $kunjungan->asesmenrajal) {
            $asesmen = $kunjungan->asesmenrajal;
            $icd1 = $this->parseAsesmenIcd($asesmen->icd1, $asesmen->idc1_text ?: $asesmen->diagnosa_dokter);
            if ($icd1 !== null) {
                $diagnosis[] = [
                    'condition_id' => '',
                    'icd_code' => $icd1['code'],
                    'display' => $icd1['display'],
                    'use_code' => 'DD',
                    'use_display' => 'Discharge diagnosis',
                    'rank' => $rank++,
                ];
            }
            $icd2 = $this->parseAsesmenIcd($asesmen->icd2, $asesmen->icd2_text);
            if ($icd2 !== null) {
                $diagnosis[] = [
                    'condition_id' => '',
                    'icd_code' => $icd2['code'],
                    'display' => $icd2['display'],
                    'use_code' => 'CM',
                    'use_display' => 'Comorbidity diagnosis',
                    'rank' => $rank++,
                ];
            }
        }

        return [
            'kode' => (string) $kunjungan->kode,
            'id' => (string) ($kunjungan->idencounter ?? ''),
            'organization_id' => $orgId,
            'encounter_id' => (string) $kunjungan->kode,
            'status' => $endIso !== '' ? 'finished' : 'arrived',
            'class_code' => $classCode,
            'class_display' => $classDisplay,
            'patient_id' => (string) ($kunjungan->pasien?->idpatient ?? ''),
            'patient_name' => (string) ($kunjungan->pasien?->nama ?: $kunjungan->nama),
            'practitioner_id' => (string) ($kunjungan->dokters?->idpractitioner ?? ''),
            'practitioner_name' => trim(str_replace(["\u{00C2}\u{00A0}", "\u{00A0}"], ' ', (string) ($kunjungan->dokters?->nama ?: ($kunjungan->dokters?->namadokter ?? '')))),
            'location_id' => (string) ($kunjungan->units?->idlocation ?? ''),
            'location_name' => $unitNama,
            'start' => $startIso,
            'end' => $endIso,
            'diagnosis' => $diagnosis,
        ];
    }

    /**
     * Parse nilai icd1/icd2 dari AsesmenRajal (menangani format "C50 - Nama" dan string "null").
     *
     * @return array{code: string, display: string}|null
     */
    private function parseAsesmenIcd(?string $rawCode, ?string $rawText): ?array
    {
        $clean = static function (?string $v): string {
            $t = trim((string) $v);

            return ($t === '' || strtolower($t) === 'null' || $t === '-') ? '' : $t;
        };

        $codeStr = $clean($rawCode);
        $textStr = $clean($rawText);

        if ($codeStr === '' && $textStr === '') {
            return null;
        }

        if ($codeStr !== '') {
            if (preg_match('/^([A-Za-z][0-9A-Za-z.]+)\s*[-–|:]\s*(.+)$/u', $codeStr, $m)) {
                return [
                    'code' => trim($m[1]),
                    'display' => $textStr !== '' ? $textStr : trim($m[2]),
                ];
            }

            return [
                'code' => $codeStr,
                'display' => $textStr !== '' ? $textStr : $codeStr,
            ];
        }

        return [
            'code' => '',
            'display' => $textStr,
        ];
    }

    public function encounterEditPayload(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $kode = trim((string) $request->query('kode', ''));
        $idencounter = trim((string) $request->query('idencounter', ''));

        $kunjungan = null;
        if ($kode !== '') {
            $kunjungan = Kunjungan::with(['pasien', 'units', 'dokters'])->firstWhere('kode', $kode);
        } elseif ($idencounter !== '') {
            $kunjungan = Kunjungan::with(['pasien', 'units', 'dokters'])->firstWhere('idencounter', $idencounter);
        }

        if (! $kunjungan) {
            return response()->json([
                'ok' => false,
                'message' => 'Data kunjungan tidak ditemukan.',
            ], 404);
        }

        $payload = $this->buildEncounterPayloadDefaults($kunjungan);
        $isRemote = false;

        if ($payload['id'] !== '') {
            try {
                $res = (new EncounterController)->encounter_get_id($payload['id']);
                $code = (int) data_get($res, 'metadata.code', 500);
                $remote = data_get($res, 'response');

                if ($code === 200 && $remote) {
                    $isRemote = true;
                    $status = (string) data_get($remote, 'status', '');
                    if ($status !== '') {
                        $payload['status'] = $status;
                    }
                    $classCode = (string) data_get($remote, 'class.code', '');
                    if ($classCode !== '') {
                        $payload['class_code'] = $classCode;
                    }
                    $classDisplay = (string) data_get($remote, 'class.display', '');
                    if ($classDisplay !== '') {
                        $payload['class_display'] = $classDisplay;
                    }
                    $subjectRef = (string) data_get($remote, 'subject.reference', '');
                    if (str_starts_with($subjectRef, 'Patient/')) {
                        $payload['patient_id'] = substr($subjectRef, strlen('Patient/'));
                    }
                    $subjectDisplay = (string) data_get($remote, 'subject.display', '');
                    if ($subjectDisplay !== '') {
                        $payload['patient_name'] = $subjectDisplay;
                    }
                    $practRef = (string) data_get($remote, 'participant.0.individual.reference', '');
                    if (str_starts_with($practRef, 'Practitioner/')) {
                        $payload['practitioner_id'] = substr($practRef, strlen('Practitioner/'));
                    }
                    $practDisplay = (string) data_get($remote, 'participant.0.individual.display', '');
                    if ($practDisplay !== '') {
                        $payload['practitioner_name'] = $practDisplay;
                    }
                    $locRef = (string) data_get($remote, 'location.0.location.reference', '');
                    if (str_starts_with($locRef, 'Location/')) {
                        $payload['location_id'] = substr($locRef, strlen('Location/'));
                    }
                    $locDisplay = (string) data_get($remote, 'location.0.location.display', '');
                    if ($locDisplay !== '') {
                        $payload['location_name'] = $locDisplay;
                    }
                    $orgRef = (string) data_get($remote, 'serviceProvider.reference', '');
                    if (str_starts_with($orgRef, 'Organization/')) {
                        $payload['organization_id'] = substr($orgRef, strlen('Organization/'));
                    }
                    $identifierVal = (string) data_get($remote, 'identifier.0.value', '');
                    if ($identifierVal !== '') {
                        $payload['encounter_id'] = $identifierVal;
                    }
                    $periodStart = (string) data_get($remote, 'period.start', '');
                    if ($periodStart !== '') {
                        $payload['start'] = $periodStart;
                    }
                    $periodEnd = (string) data_get($remote, 'period.end', '');
                    if ($periodEnd !== '') {
                        $payload['end'] = $periodEnd;
                    }
                    $remoteDiagnosis = data_get($remote, 'diagnosis', []);
                    if (is_array($remoteDiagnosis) && $remoteDiagnosis !== []) {
                        $parsedDiag = [];
                        foreach ($remoteDiagnosis as $idx => $d) {
                            $ref = (string) data_get($d, 'condition.reference', '');
                            $condId = str_starts_with($ref, 'Condition/') ? substr($ref, strlen('Condition/')) : $ref;
                            if ($condId === '') {
                                continue;
                            }
                            $parsedDiag[] = [
                                'condition_id' => $condId,
                                'display' => (string) data_get($d, 'condition.display', ''),
                                'use_code' => (string) data_get($d, 'use.coding.0.code', 'DD'),
                                'use_display' => (string) data_get($d, 'use.coding.0.display', 'Discharge diagnosis'),
                                'rank' => (int) data_get($d, 'rank', $idx + 1),
                            ];
                        }
                        if ($parsedDiag !== []) {
                            $payload['diagnosis'] = $parsedDiag;
                        }
                    }
                }
            } catch (\Throwable) {
                // Gunakan fallback data lokal bila remote gagal diambil.
            }
        }

        return response()->json([
            'ok' => true,
            'is_remote' => $isRemote,
            'data' => $payload,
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

    public function encounterSend(Request $request): JsonResponse|RedirectResponse
    {
        $this->authorize('satusehat');

        $kode = trim((string) $request->input('kode', ''));
        $kunjungan = Kunjungan::with(['pasien', 'units', 'dokters'])->firstWhere('kode', $kode);
        if (! $kunjungan) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'Data kunjungan tidak ditemukan.'], 404);
            }

            return back()->with('error', 'Data kunjungan tidak ditemukan.');
        }

        $defaults = $this->buildEncounterPayloadDefaults($kunjungan);
        $rawDiagnosis = $request->input('diagnosis', $defaults['diagnosis'] ?? []);
        $payload = [
            'organization_id' => trim((string) $request->input('organization_id', $defaults['organization_id'])),
            'encounter_id' => trim((string) $request->input('encounter_id', $defaults['encounter_id'])),
            'status' => trim((string) $request->input('status', $defaults['status'])),
            'class_code' => trim((string) $request->input('class_code', $defaults['class_code'])),
            'class_display' => trim((string) $request->input('class_display', $defaults['class_display'])),
            'patient_id' => trim((string) $request->input('patient_id', $defaults['patient_id'])),
            'patient_name' => trim((string) $request->input('patient_name', $defaults['patient_name'])),
            'practitioner_id' => trim((string) $request->input('practitioner_id', $defaults['practitioner_id'])),
            'practitioner_name' => trim((string) $request->input('practitioner_name', $defaults['practitioner_name'])),
            'location_id' => trim((string) $request->input('location_id', $defaults['location_id'])),
            'location_name' => trim((string) $request->input('location_name', $defaults['location_name'])),
            'start' => trim((string) $request->input('start', $defaults['start'])),
            'end' => trim((string) $request->input('end', $defaults['end'])),
            'diagnosis' => is_array($rawDiagnosis) ? $rawDiagnosis : [],
        ];

        $missing = [];
        foreach ([
            'organization_id' => 'Organization ID',
            'patient_id' => 'Patient IHS',
            'patient_name' => 'Nama Pasien',
            'practitioner_id' => 'Practitioner IHS',
            'practitioner_name' => 'Nama Dokter',
            'location_id' => 'Location ID',
            'location_name' => 'Nama Lokasi',
            'encounter_id' => 'Kode Kunjungan (Identifier)',
            'start' => 'Waktu Mulai (Period Start)',
        ] as $key => $label) {
            if ($payload[$key] === '') {
                $missing[] = $label;
            }
        }

        if ($missing !== []) {
            $msg = 'Data Encounter belum lengkap: '.implode(', ', $missing).'.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 422, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $hasBundleConditions = false;
        foreach ($payload['diagnosis'] as $d) {
            if (is_array($d) && trim((string) ($d['condition_id'] ?? '')) === '' && trim((string) ($d['icd_code'] ?? '')) !== '') {
                $hasBundleConditions = true;
                break;
            }
        }

        try {
            if ($hasBundleConditions) {
                $bundleRes = (new EncounterController)->encounter_bundle_send(new Request($payload));
                $success = (bool) ($bundleRes['ok'] ?? false);
                $code = (int) ($bundleRes['code'] ?? 500);
                $newId = (string) ($bundleRes['encounter_id'] ?? '');
                $conditions = (array) ($bundleRes['conditions'] ?? []);

                SatusehatLog::query()->create([
                    'kunjungan_id' => $kunjungan->id,
                    'kodekunjungan' => $kunjungan->kode,
                    'resource_type' => 'Bundle',
                    'local_table' => 'kunjungans',
                    'local_id' => $kunjungan->id,
                    'satusehat_id' => $newId !== '' ? $newId : null,
                    'method' => 'POST',
                    'status' => $success ? 'success' : 'failed',
                    'request_payload' => json_encode($bundleRes['bundle'] ?? $payload),
                    'response_payload' => json_encode($bundleRes['response'] ?? null),
                    'error_message' => $success ? null : (string) ($bundleRes['message'] ?? 'Gagal mengirim Bundle.'),
                    'synced_at' => $success ? now() : null,
                ]);

                if ($success && $newId !== '') {
                    $kunjungan->update(['idencounter' => $newId]);

                    foreach ($conditions as $cond) {
                        $condId = (string) ($cond['id_condition'] ?? '');
                        $icdCode = (string) ($cond['icd_code'] ?? '');
                        $display = (string) ($cond['display'] ?? '');
                        if ($condId === '' || $icdCode === '') {
                            continue;
                        }

                        $existingDiag = KunjunganDiagnosa::query()
                            ->where('kunjungan_id', $kunjungan->id)
                            ->where('kode_icd10', $icdCode)
                            ->first();

                        $jenis = (($cond['use_code'] ?? 'DD') === 'CM') ? 'sekunder' : 'primer';
                        if ($existingDiag) {
                            $existingDiag->update(['id_condition' => $condId, 'jenis' => $jenis]);
                        } else {
                            KunjunganDiagnosa::query()->create([
                                'kunjungan_id' => $kunjungan->id,
                                'kodekunjungan' => $kunjungan->kode,
                                'jenis' => $jenis,
                                'kode_icd10' => $icdCode,
                                'nama_icd10' => $display !== '' ? $display : $icdCode,
                                'verification_status' => 'confirmed',
                                'id_condition' => $condId,
                                'user_id' => auth()->id(),
                            ]);
                        }
                    }

                    $msg = (string) ($bundleRes['message'] ?? "Bundle Encounter ({$newId}) berhasil dikirim ke Satu Sehat.");
                    if ($request->expectsJson()) {
                        return response()->json([
                            'ok' => true,
                            'code' => 200,
                            'idencounter' => $newId,
                            'conditions' => $conditions,
                            'message' => $msg,
                        ]);
                    }

                    return back()->with('success', $msg);
                }

                $errMsg = (string) ($bundleRes['message'] ?? 'Gagal mengirim Bundle Encounter + Condition.');
                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'code' => $code,
                        'message' => $errMsg,
                        'data' => $bundleRes['response'] ?? null,
                    ], $code >= 400 && $code < 600 ? $code : 422);
                }

                return back()->with('error', $errMsg);
            }

            $res = (new EncounterController)->encounter_create(new Request($payload));
            $code = (int) data_get($res, 'metadata.code', 500);
            $newId = (string) data_get($res, 'response.id', '');
            $success = $code === 200 && $newId !== '';

            SatusehatLog::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'resource_type' => 'Encounter',
                'local_table' => 'kunjungans',
                'local_id' => $kunjungan->id,
                'satusehat_id' => $newId !== '' ? $newId : null,
                'method' => 'POST',
                'status' => $success ? 'success' : 'failed',
                'request_payload' => json_encode($payload),
                'response_payload' => json_encode(data_get($res, 'response')),
                'error_message' => $success ? null : (string) data_get($res, 'metadata.message', 'Gagal mengirim Encounter.'),
                'synced_at' => $success ? now() : null,
            ]);

            if ($success) {
                $kunjungan->update(['idencounter' => $newId]);
                $msg = "Encounter untuk kunjungan {$kunjungan->kode} berhasil dikirim ke Satu Sehat ({$newId}).";

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'code' => 200,
                        'idencounter' => $newId,
                        'message' => $msg,
                    ]);
                }

                return back()->with('success', $msg);
            }

            $errMsg = (string) data_get($res, 'metadata.message', 'Gagal mengirim Encounter.');
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'code' => $code,
                    'message' => $errMsg,
                    'data' => data_get($res, 'response'),
                ], $code >= 400 && $code < 600 ? $code : 422);
            }

            return back()->with('error', $errMsg);
        } catch (\Throwable $e) {
            $errMsg = 'Gagal mengirim Encounter: '.$e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'code' => 500, 'message' => $errMsg], 500);
            }

            return back()->with('error', $errMsg);
        }
    }

    public function encounterUpdate(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'kode' => ['required', 'string'],
            'id' => ['required', 'string'],
            'organization_id' => ['required', 'string'],
            'encounter_id' => ['required', 'string'],
            'status' => ['required', 'in:planned,arrived,triaged,in-progress,onleave,finished,cancelled'],
            'class_code' => ['required', 'in:AMB,EMER,IMP'],
            'class_display' => ['required', 'string'],
            'patient_id' => ['required', 'string'],
            'patient_name' => ['required', 'string'],
            'practitioner_id' => ['required', 'string'],
            'practitioner_name' => ['required', 'string'],
            'location_id' => ['required', 'string'],
            'location_name' => ['required', 'string'],
            'start' => ['required', 'string'],
            'end' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'array'],
            'diagnosis.*.condition_id' => ['required_with:diagnosis.*', 'string'],
            'diagnosis.*.display' => ['nullable', 'string'],
            'diagnosis.*.use_code' => ['nullable', 'string'],
            'diagnosis.*.use_display' => ['nullable', 'string'],
            'diagnosis.*.rank' => ['nullable', 'integer', 'min:1'],
        ]);

        $kunjungan = Kunjungan::query()->firstWhere('kode', $validated['kode']);
        if (! $kunjungan) {
            return response()->json(['ok' => false, 'message' => 'Data kunjungan tidak ditemukan.'], 404);
        }

        try {
            $res = (new EncounterController)->encounter_update(new Request($validated));
            $code = (int) data_get($res, 'metadata.code', 500);
            $success = $code === 200;

            SatusehatLog::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'resource_type' => 'Encounter',
                'local_table' => 'kunjungans',
                'local_id' => $kunjungan->id,
                'satusehat_id' => $validated['id'],
                'method' => 'PUT',
                'status' => $success ? 'success' : 'failed',
                'request_payload' => json_encode($validated),
                'response_payload' => json_encode(data_get($res, 'response')),
                'error_message' => $success ? null : (string) data_get($res, 'metadata.message', 'Gagal memperbarui Encounter.'),
                'synced_at' => $success ? now() : null,
            ]);

            if ($success) {
                return response()->json([
                    'ok' => true,
                    'code' => 200,
                    'message' => "Encounter {$validated['id']} berhasil diperbarui di Satu Sehat.",
                    'data' => data_get($res, 'response'),
                ]);
            }

            return response()->json([
                'ok' => false,
                'code' => $code,
                'message' => (string) data_get($res, 'metadata.message', 'Gagal memperbarui Encounter.'),
                'data' => data_get($res, 'response'),
            ], $code >= 400 && $code < 600 ? $code : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal update Encounter: '.$e->getMessage(),
            ], 500);
        }
    }

    public function condition(Request $request): Response
    {
        $this->authorize('satusehat');

        $tanggal = (string) $request->query('tanggalperiksa', now()->format('Y-m-d'));
        $search = trim((string) $request->query('search', ''));
        $filterSync = (string) $request->query('filterSync', '');

        $baseQuery = Kunjungan::query()->whereDate('tgl_masuk', $tanggal);
        $totalAll = (clone $baseQuery)->count();
        $syncedAll = (clone $baseQuery)
            ->whereHas('diagnosas', static fn ($q) => $q->whereNotNull('id_condition')->where('id_condition', '!=', ''))
            ->count();
        $unsyncedAll = max(0, $totalAll - $syncedAll);

        $readyAll = (clone $baseQuery)
            ->whereDoesntHave('diagnosas', static fn ($q) => $q->whereNotNull('id_condition')->where('id_condition', '!=', ''))
            ->whereNotNull('idencounter')
            ->where('idencounter', '!=', '')
            ->whereHas('pasien', static fn ($q) => $q->whereNotNull('idpatient')->where('idpatient', '!=', ''))
            ->where(static function ($q): void {
                $q->whereHas('diagnosas', static fn ($dq) => $dq->whereNotNull('kode_icd10')->where('kode_icd10', '!=', ''))
                    ->orWhereHas('asesmenrajal', static fn ($aq) => $aq->whereNotNull('icd1')->where('icd1', '!=', ''));
            })
            ->count();

        $query = Kunjungan::with(['pasien', 'units', 'dokters', 'diagnosas', 'asesmenrajal'])
            ->whereDate('tgl_masuk', $tanggal);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(static function ($q) use ($like): void {
                $q->where('kode', 'like', $like)
                    ->orWhere('norm', 'like', $like)
                    ->orWhere('nama', 'like', $like)
                    ->orWhere('idencounter', 'like', $like)
                    ->orWhereHas('diagnosas', static fn ($dq) => $dq->where('kode_icd10', 'like', $like)
                        ->orWhere('nama_icd10', 'like', $like)
                        ->orWhere('id_condition', 'like', $like))
                    ->orWhereHas('asesmenrajal', static fn ($aq) => $aq->where('icd1', 'like', $like)
                        ->orWhere('idc1_text', 'like', $like));
            });
        }

        if ($filterSync === 'synced') {
            $query->whereHas('diagnosas', static fn ($q) => $q->whereNotNull('id_condition')->where('id_condition', '!=', ''));
        } elseif ($filterSync === 'unsynced') {
            $query->whereDoesntHave('diagnosas', static fn ($q) => $q->whereNotNull('id_condition')->where('id_condition', '!=', ''));
        } elseif ($filterSync === 'ready') {
            $query->whereDoesntHave('diagnosas', static fn ($q) => $q->whereNotNull('id_condition')->where('id_condition', '!=', ''))
                ->whereNotNull('idencounter')
                ->where('idencounter', '!=', '')
                ->whereHas('pasien', static fn ($q) => $q->whereNotNull('idpatient')->where('idpatient', '!=', ''))
                ->where(static function ($q): void {
                    $q->whereHas('diagnosas', static fn ($dq) => $dq->whereNotNull('kode_icd10')->where('kode_icd10', '!=', ''))
                        ->orWhereHas('asesmenrajal', static fn ($aq) => $aq->whereNotNull('icd1')->where('icd1', '!=', ''));
                });
        }

        $kunjungans = $query->orderBy('tgl_masuk', 'desc')->paginate(15)->withQueryString();

        return Inertia::render('satusehat/ConditionIndex', [
            'kunjungans' => $kunjungans,
            'filters' => [
                'tanggalperiksa' => $tanggal,
                'search' => $search,
                'filterSync' => $filterSync,
            ],
            'stats' => [
                'total' => $totalAll,
                'synced' => $syncedAll,
                'unsynced' => $unsyncedAll,
                'ready' => $readyAll,
            ],
        ]);
    }

    public function conditionCreate(Request $request): RedirectResponse|JsonResponse
    {
        $this->authorize('satusehat');

        $kode = trim((string) $request->input('kode', ''));
        $kunjungan = Kunjungan::with(['pasien', 'asesmenrajal', 'diagnosas'])->firstWhere('kode', $kode);
        if (! $kunjungan) {
            return $this->conditionActionResponse($request, false, 404, 'Data kunjungan tidak ditemukan.');
        }

        $pasien = $kunjungan->pasien;
        $asesmen = $kunjungan->asesmenrajal;

        $patientId = trim((string) ($request->input('patient_id') ?: ($pasien?->idpatient ?? '')));
        $patientName = trim((string) ($request->input('patient_name') ?: ($pasien?->nama ?: $kunjungan->nama)));
        $encounterId = trim((string) ($request->input('encounter_id') ?: ($kunjungan->idencounter ?? '')));

        $clinicalStatus = trim((string) ($request->input('clinical_status') ?: 'active'));
        $category = trim((string) ($request->input('category') ?: 'encounter-diagnosis'));
        $codeSystem = trim((string) ($request->input('code_system') ?: 'icd-10'));
        $jenis = trim((string) ($request->input('jenis') ?: 'primer'));
        $encounterDisplay = trim((string) ($request->input('encounter_display') ?: ('Kunjungan '.$patientName)));

        $codeValue = trim((string) ($request->input('code') ?: $request->input('code_idc10', '')));
        $displayValue = trim((string) ($request->input('display') ?: $request->input('name_icd10', '')));

        if ($codeValue === '' && $codeSystem === 'icd-10') {
            $parsed = $this->parseAsesmenIcd($asesmen?->icd1, $asesmen?->idc1_text ?: $asesmen?->diagnosa_dokter);
            if ($parsed !== null) {
                $codeValue = $parsed['code'];
                $displayValue = $displayValue !== '' ? $displayValue : $parsed['display'];
            }
        }

        if ($patientId === '') {
            return $this->conditionActionResponse($request, false, 422, 'Pasien belum memiliki IHS Number (idpatient).');
        }
        if ($encounterId === '') {
            return $this->conditionActionResponse($request, false, 422, 'Kunjungan belum memiliki Encounter ID.');
        }
        if ($codeValue === '') {
            return $this->conditionActionResponse($request, false, 422, 'Kode diagnosa ICD-10 / SNOMED belum diisi.', 'warning');
        }
        if ($displayValue === '') {
            $displayValue = $codeValue;
        }

        $payload = [
            'patient_id' => $patientId,
            'patient_name' => $patientName,
            'encounter_id' => $encounterId,
            'encounter_display' => $encounterDisplay,
            'code_idc10' => $codeValue,
            'name_icd10' => $displayValue,
            'clinical_status' => $clinicalStatus,
            'category' => $category,
            'code_system' => $codeSystem,
        ];

        try {
            $res = (new CondititionController)->condition_create(new Request($payload));
            $code = (int) data_get($res, 'metadata.code', 500);
            $newId = (string) data_get($res, 'response.id', '');
            $success = $code === 200 && $newId !== '';

            SatusehatLog::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'resource_type' => 'Condition',
                'local_table' => 'kunjungan_diagnosas',
                'local_id' => $kunjungan->id,
                'satusehat_id' => $newId !== '' ? $newId : null,
                'method' => 'POST',
                'status' => $success ? 'success' : 'failed',
                'request_payload' => json_encode($payload),
                'response_payload' => json_encode(data_get($res, 'response')),
                'error_message' => $success ? null : (string) data_get($res, 'metadata.message', 'Gagal mengirim Condition.'),
                'synced_at' => $success ? now() : null,
            ]);

            if ($success) {
                if ($codeSystem === 'icd-10') {
                    $existingDiag = KunjunganDiagnosa::query()
                        ->where('kunjungan_id', $kunjungan->id)
                        ->where('kode_icd10', $codeValue)
                        ->first();

                    $normalizedJenis = in_array($jenis, ['primer', 'sekunder'], true) ? $jenis : 'primer';
                    if ($existingDiag) {
                        $existingDiag->update([
                            'id_condition' => $newId,
                            'nama_icd10' => $displayValue,
                            'jenis' => $normalizedJenis,
                        ]);
                    } else {
                        KunjunganDiagnosa::query()->create([
                            'kunjungan_id' => $kunjungan->id,
                            'kodekunjungan' => $kunjungan->kode,
                            'jenis' => $normalizedJenis,
                            'kode_icd10' => $codeValue,
                            'nama_icd10' => $displayValue,
                            'verification_status' => 'confirmed',
                            'id_condition' => $newId,
                            'user_id' => auth()->id(),
                        ]);
                    }
                }

                $msg = "Condition ({$codeValue}) berhasil dikirim ke Satu Sehat.";

                return $this->conditionActionResponse($request, true, 200, $msg, 'success', [
                    'id_condition' => $newId,
                    'data' => data_get($res, 'response'),
                ]);
            }

            $errMsg = (string) data_get($res, 'metadata.message', 'Gagal mengirim Condition.');

            return $this->conditionActionResponse($request, false, $code, $errMsg, 'error', [
                'data' => data_get($res, 'response'),
            ]);
        } catch (\Throwable $e) {
            return $this->conditionActionResponse($request, false, 500, 'Gagal mengirim Condition: '.$e->getMessage());
        }
    }

    public function conditionLookup(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $mode = (string) $request->input('mode', 'subject_encounter');
        $subject = trim((string) $request->input('subject', ''));
        $encounter = trim((string) $request->input('encounter', ''));

        $params = [];
        if ($mode === 'subject') {
            $params['subject'] = $subject;
        } elseif ($mode === 'encounter') {
            $params['encounter'] = $encounter;
        } else {
            if ($subject !== '') {
                $params['subject'] = $subject;
            }
            if ($encounter !== '') {
                $params['encounter'] = $encounter;
            }
        }

        if ($params === []) {
            return response()->json([
                'ok' => false,
                'message' => 'Patient IHS atau Encounter ID tidak tersedia untuk pencarian.',
                'entries' => [],
            ], 422);
        }

        try {
            $res = (new CondititionController)->condition_search(new Request($params));
            $code = (int) data_get($res, 'metadata.code', 500);
            $rawEntries = data_get($res, 'response.entry', []);

            if ($code !== 200) {
                return response()->json([
                    'ok' => false,
                    'code' => $code,
                    'message' => (string) data_get($res, 'metadata.message', 'Gagal mencari Condition di Satu Sehat.'),
                    'entries' => [],
                ], $code >= 400 && $code < 600 ? $code : 422);
            }

            $entries = [];
            foreach (is_array($rawEntries) ? $rawEntries : [] as $entry) {
                $resource = data_get($entry, 'resource', []);
                if (! is_array($resource) || ($resource['resourceType'] ?? '') !== 'Condition') {
                    continue;
                }
                $coding = data_get($resource, 'code.coding.0', []);
                $entries[] = [
                    'id' => (string) ($resource['id'] ?? ''),
                    'code' => (string) data_get($coding, 'code', ''),
                    'display' => (string) data_get($coding, 'display', ''),
                    'system' => (string) data_get($coding, 'system', ''),
                    'clinical_status' => (string) data_get($resource, 'clinicalStatus.coding.0.code', ''),
                    'category' => (string) data_get($resource, 'category.0.coding.0.code', ''),
                    'encounter_ref' => (string) data_get($resource, 'encounter.reference', ''),
                    'last_updated' => (string) data_get($resource, 'meta.lastUpdated', ''),
                ];
            }

            return response()->json([
                'ok' => true,
                'code' => 200,
                'message' => count($entries) > 0
                    ? count($entries).' data Condition ditemukan di Satu Sehat.'
                    : 'Tidak ada data Condition ditemukan di Satu Sehat.',
                'entries' => $entries,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'code' => 500,
                'message' => 'Gagal mencari Condition: '.$e->getMessage(),
                'entries' => [],
            ], 500);
        }
    }

    public function conditionSync(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'kode' => ['required', 'string'],
            'id_condition' => ['required', 'string'],
            'kode_icd10' => ['required', 'string'],
            'nama_icd10' => ['nullable', 'string'],
            'jenis' => ['nullable', 'string', 'in:primer,sekunder'],
        ]);

        $kunjungan = Kunjungan::query()->firstWhere('kode', trim($validated['kode']));
        if (! $kunjungan) {
            return response()->json(['ok' => false, 'message' => 'Data kunjungan tidak ditemukan.'], 404);
        }

        $icdCode = trim($validated['kode_icd10']);
        $icdName = trim((string) ($validated['nama_icd10'] ?: $icdCode));
        $jenis = (string) ($validated['jenis'] ?? 'primer');

        $existing = KunjunganDiagnosa::query()
            ->where('kunjungan_id', $kunjungan->id)
            ->where('kode_icd10', $icdCode)
            ->first();

        if ($existing) {
            $existing->update([
                'id_condition' => trim($validated['id_condition']),
                'nama_icd10' => $icdName,
            ]);
        } else {
            KunjunganDiagnosa::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'kodekunjungan' => $kunjungan->kode,
                'jenis' => $jenis,
                'kode_icd10' => $icdCode,
                'nama_icd10' => $icdName,
                'verification_status' => 'confirmed',
                'id_condition' => trim($validated['id_condition']),
                'user_id' => auth()->id(),
            ]);
        }

        return response()->json([
            'ok' => true,
            'message' => "Condition ID berhasil disinkronkan untuk diagnosa {$icdCode}.",
        ]);
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function conditionActionResponse(
        Request $request,
        bool $ok,
        int $statusCode,
        string $message,
        string $flashType = 'error',
        array $extra = [],
    ): RedirectResponse|JsonResponse {
        if ($request->expectsJson()) {
            $httpCode = $ok ? 200 : ($statusCode >= 400 && $statusCode < 600 ? $statusCode : 422);

            return response()->json(array_merge([
                'ok' => $ok,
                'code' => $statusCode,
                'message' => $message,
            ], $extra), $httpCode);
        }

        return back()->with($ok ? 'success' : $flashType, $message);
    }

    public function pengaturan(): Response
    {
        $this->authorize('satusehat');

        $pengaturan = PengaturanSatuSehat::query()->first();
        $user = auth()->user();
        $canReveal = $user !== null && $user->hasAnyRole(['Super Admin', 'Admin Super']);

        $rawUserKey = (string) ($pengaturan->userKey ?? '');
        $rawSecretKey = (string) ($pengaturan->secretKey ?? '');

        $provinceCode = (string) ($pengaturan->province ?? '');
        $cityCode = (string) ($pengaturan->city ?? '');
        $districtCode = (string) ($pengaturan->district ?? '');
        $villageCode = (string) ($pengaturan->village ?? '');

        $provinsis = Provinsi::query()
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(static fn (Provinsi $item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
            ->values()
            ->all();

        $provinsi = $provinceCode !== ''
            ? Provinsi::query()->where('code', $provinceCode)->orWhere('name', $provinceCode)->first()
            : null;
        if ($provinsi) {
            $provinceCode = (string) $provinsi->code;
        }
        $kabupatens = $provinsi
            ? Kabupaten::query()
                ->where('province_code', $provinsi->code)
                ->orderBy('name')
                ->get(['code', 'name'])
                ->map(static fn (Kabupaten $item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
                ->values()
                ->all()
            : [];

        $kabupaten = $cityCode !== ''
            ? Kabupaten::query()->where('code', $cityCode)->orWhere('name', $cityCode)->first()
            : null;
        if ($kabupaten) {
            $cityCode = (string) $kabupaten->code;
        }
        $kecamatans = $kabupaten
            ? Kecamatan::query()
                ->where('city_code', $kabupaten->code)
                ->orderBy('name')
                ->get(['code', 'name'])
                ->map(static fn (Kecamatan $item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
                ->values()
                ->all()
            : [];

        $kecamatan = $districtCode !== ''
            ? Kecamatan::query()->where('code', $districtCode)->orWhere('name', $districtCode)->first()
            : null;
        if ($kecamatan) {
            $districtCode = (string) $kecamatan->code;
        }
        $desas = $kecamatan
            ? Kelurahan::query()
                ->where('district_code', $kecamatan->code)
                ->orderBy('name')
                ->get(['code', 'name'])
                ->map(static fn (Kelurahan $item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
                ->values()
                ->all()
            : [];

        if ($villageCode !== '') {
            $kelurahan = Kelurahan::query()->where('code', $villageCode)->orWhere('name', $villageCode)->first();
            if ($kelurahan) {
                $villageCode = (string) $kelurahan->code;
            }
        }

        $token = Cache::get('satusehat_access_token');

        return Inertia::render('satusehat/PengaturanSatusehatIndex', [
            'pengaturan' => [
                'nama' => (string) ($pengaturan->nama ?? ''),
                'kode' => (string) ($pengaturan->kode ?? ''),
                'baseUrl' => (string) ($pengaturan->baseUrl ?? ''),
                'authUrl' => (string) ($pengaturan->authUrl ?? ''),
                'userKey' => '',
                'secretKey' => '',
                'phone' => (string) ($pengaturan->phone ?? ''),
                'email' => (string) ($pengaturan->email ?? ''),
                'url' => (string) ($pengaturan->url ?? ''),
                'address' => (string) ($pengaturan->address ?? ''),
                'postalCode' => (string) ($pengaturan->postalCode ?? ''),
                'province' => $provinceCode,
                'city' => $cityCode,
                'district' => $districtCode,
                'village' => $villageCode,
            ],
            'credentials' => [
                'hasUserKey' => $rawUserKey !== '',
                'hasSecretKey' => $rawSecretKey !== '',
                'maskedUserKey' => $rawUserKey !== '' ? ApiAuditLogger::maskIdentifier($rawUserKey) : '',
                'maskedSecretKey' => $rawSecretKey !== '' ? ApiAuditLogger::maskIdentifier($rawSecretKey) : '',
                'canRevealCredentials' => $canReveal,
            ],
            'wilayah' => [
                'provinsis' => $provinsis,
                'kabupatens' => $kabupatens,
                'kecamatans' => $kecamatans,
                'desas' => $desas,
            ],
            'token' => is_string($token) && $token !== '' ? $token : null,
            'hasToken' => is_string($token) && $token !== '',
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
            'userKey' => 'nullable|string',
            'secretKey' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'url' => 'nullable|string',
            'address' => 'nullable|string',
            'postalCode' => 'nullable|string',
            'province' => 'nullable|string',
            'city' => 'nullable|string',
            'district' => 'nullable|string',
            'village' => 'nullable|string',
        ]);

        $user = auth()->user();
        $pengaturan = PengaturanSatuSehat::query()->first() ?? new PengaturanSatuSehat;
        $pengaturan->nama = $validated['nama'];
        $pengaturan->kode = $validated['kode'];
        $pengaturan->baseUrl = $validated['baseUrl'];
        $pengaturan->authUrl = $validated['authUrl'];

        $userKey = trim((string) ($validated['userKey'] ?? ''));
        if ($userKey !== '') {
            $pengaturan->userKey = $userKey;
        }
        $secretKey = trim((string) ($validated['secretKey'] ?? ''));
        if ($secretKey !== '') {
            $pengaturan->secretKey = $secretKey;
        }

        $pengaturan->phone = $validated['phone'] ?? null;
        $pengaturan->email = $validated['email'] ?? null;
        $pengaturan->url = $validated['url'] ?? null;
        $pengaturan->address = $validated['address'] ?? null;
        $pengaturan->postalCode = $validated['postalCode'] ?? null;
        $pengaturan->province = ($validated['province'] ?? '') !== '' ? $validated['province'] : null;
        $pengaturan->city = ($validated['city'] ?? '') !== '' ? $validated['city'] : null;
        $pengaturan->district = ($validated['district'] ?? '') !== '' ? $validated['district'] : null;
        $pengaturan->village = ($validated['village'] ?? '') !== '' ? $validated['village'] : null;
        $pengaturan->save();

        if ($userKey !== '' || $secretKey !== '') {
            Cache::forget('satusehat_access_token');
        }

        activity('Update Pengaturan Satu Sehat')
            ->causedBy($user->id)
            ->log('User '.$user->name.' telah memperbaharui pengaturan Satu Sehat');

        return back()->with('success', 'Pengaturan Satu Sehat berhasil disimpan!');
    }

    public function revealPengaturanCredential(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $validated = $request->validate([
            'field' => 'required|in:userKey,secretKey',
        ]);

        $field = (string) $validated['field'];
        $fieldLabel = $field === 'userKey' ? 'User Key' : 'Secret Key';
        $user = auth()->user();

        if ($user === null || ! $user->hasAnyRole(['Super Admin', 'Admin Super'])) {
            if ($user) {
                activity('Keamanan - Lihat Kredensial SATUSEHAT')
                    ->causedBy($user)
                    ->withProperties([
                        'module' => 'SATUSEHAT',
                        'field' => $field,
                        'authorized' => false,
                    ])
                    ->log("Percobaan tidak sah melihat {$fieldLabel} pada pengaturan SATUSEHAT");
            }

            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak memiliki izin untuk melihat nilai penuh kredensial ini.',
            ], 403);
        }

        $record = PengaturanSatuSehat::query()->first();
        $value = (string) ($record?->getAttribute($field) ?? '');

        if ($value === '') {
            return response()->json([
                'ok' => false,
                'message' => "{$fieldLabel} belum tersimpan.",
            ], 404);
        }

        activity('Keamanan - Lihat Kredensial SATUSEHAT')
            ->causedBy($user)
            ->withProperties([
                'module' => 'SATUSEHAT',
                'field' => $field,
                'authorized' => true,
            ])
            ->log("User {$user->name} melihat nilai penuh {$fieldLabel} pada pengaturan SATUSEHAT");

        return response()->json([
            'ok' => true,
            'field' => $field,
            'value' => $value,
        ]);
    }

    public function wilayahOptions(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $level = (string) $request->query('level', '');
        $parentCode = trim((string) $request->query('parent_code', ''));

        if ($level === 'kelurahan_search') {
            $q = trim((string) $request->query('q', ''));
            if (mb_strlen($q) < 2) {
                return response()->json(['items' => []]);
            }

            $like = '%'.$q.'%';
            $items = Kelurahan::query()
                ->with(['district.city.province'])
                ->where(static function ($query) use ($like): void {
                    $query->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like);
                })
                ->orderBy('name')
                ->limit(30)
                ->get();

            return response()->json([
                'items' => $items
                    ->map(static fn (Kelurahan $item): array => [
                        'code' => (string) $item->code,
                        'name' => (string) $item->name,
                        'district_code' => (string) ($item->district?->code ?? ''),
                        'district_name' => (string) ($item->district?->name ?? ''),
                        'city_code' => (string) ($item->district?->city?->code ?? ''),
                        'city_name' => (string) ($item->district?->city?->name ?? ''),
                        'province_code' => (string) ($item->district?->city?->province?->code ?? ''),
                        'province_name' => (string) ($item->district?->city?->province?->name ?? ''),
                    ])
                    ->values()
                    ->all(),
            ]);
        }

        if ($level === 'provinsi') {
            $items = Provinsi::query()
                ->orderBy('name')
                ->get(['code', 'name']);

            return response()->json([
                'items' => $items
                    ->map(static fn ($item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
                    ->values()
                    ->all(),
            ]);
        }

        if ($parentCode === '') {
            return response()->json(['items' => []]);
        }

        $items = match ($level) {
            'kabupaten' => Kabupaten::query()
                ->where('province_code', $parentCode)
                ->orderBy('name')
                ->get(['code', 'name']),
            'kecamatan' => Kecamatan::query()
                ->where('city_code', $parentCode)
                ->orderBy('name')
                ->get(['code', 'name']),
            'kelurahan' => Kelurahan::query()
                ->where('district_code', $parentCode)
                ->orderBy('name')
                ->get(['code', 'name']),
            default => collect(),
        };

        return response()->json([
            'items' => $items
                ->map(static fn ($item): array => ['code' => (string) $item->code, 'name' => (string) $item->name])
                ->values()
                ->all(),
        ]);
    }

    public function testToken(Request $request): JsonResponse
    {
        $this->authorize('satusehat');

        $saved = PengaturanSatuSehat::query()->first();
        $authUrl = trim((string) ($request->input('authUrl') ?: ($saved?->authUrl ?? '')));
        $clientId = trim((string) $request->input('userKey', '')) !== ''
            ? trim((string) $request->input('userKey', ''))
            : trim((string) ($saved?->userKey ?? ''));
        $clientSecret = trim((string) $request->input('secretKey', '')) !== ''
            ? trim((string) $request->input('secretKey', ''))
            : trim((string) ($saved?->secretKey ?? ''));

        if ($authUrl === '' || ! filter_var($authUrl, FILTER_VALIDATE_URL)) {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Validasi Auth Url Gagal',
                'message' => $authUrl === '' ? 'Auth Url wajib diisi.' : 'Format Auth Url tidak valid.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        if ($clientId === '' || $clientSecret === '') {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Kredensial Belum Lengkap',
                'message' => 'User Key (Client ID) dan Secret Key wajib diisi atau tersimpan terlebih dahulu.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        $result = $this->requestSatusehatToken($authUrl, $clientId, $clientSecret);

        return response()->json($result, $result['ok'] ? 200 : ($result['status'] >= 400 ? $result['status'] : 500));
    }

    public function testKoneksi(Request $request): JsonResponse
    {
        $this->authorize('satusehat');
        $start = microtime(true);

        $saved = PengaturanSatuSehat::query()->first();
        $baseUrl = trim((string) ($request->input('baseUrl') ?: ($saved?->baseUrl ?? '')));
        $authUrl = trim((string) ($request->input('authUrl') ?: ($saved?->authUrl ?? '')));
        $kode = trim((string) ($request->input('kode') ?: ($saved?->kode ?? '')));
        $clientId = trim((string) $request->input('userKey', '')) !== ''
            ? trim((string) $request->input('userKey', ''))
            : trim((string) ($saved?->userKey ?? ''));
        $clientSecret = trim((string) $request->input('secretKey', '')) !== ''
            ? trim((string) $request->input('secretKey', ''))
            : trim((string) ($saved?->secretKey ?? ''));

        if ($baseUrl === '' || ! filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Validasi Base Url Gagal',
                'message' => $baseUrl === '' ? 'Base Url wajib diisi.' : 'Format Base Url tidak valid.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        if ($kode === '') {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Validasi Kode Faskes Gagal',
                'message' => 'Kode Faskes (Organization ID) wajib diisi.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        try {
            $token = Cache::get('satusehat_access_token');
            if (! is_string($token) || $token === '') {
                $tokenRes = $this->requestSatusehatToken($authUrl, $clientId, $clientSecret);
                if (! $tokenRes['ok']) {
                    return response()->json($tokenRes, $tokenRes['status'] >= 400 ? $tokenRes['status'] : 500);
                }
                $token = (string) $tokenRes['token'];
            }

            $url = rtrim($baseUrl, '/').'/Organization/'.$kode;
            $response = Http::timeout(15)->withToken($token)->get($url);
            $json = $response->json();

            if ($response->status() === 401 || (isset($json['issue'][0]['code']) && $json['issue'][0]['code'] === 'invalid-access-token')) {
                $tokenRes = $this->requestSatusehatToken($authUrl, $clientId, $clientSecret);
                if ($tokenRes['ok'] && ! empty($tokenRes['token'])) {
                    $token = (string) $tokenRes['token'];
                    $response = Http::timeout(15)->withToken($token)->get($url);
                    $json = $response->json();
                }
            }

            $latency = round((microtime(true) - $start) * 1000, 1);

            if ($response->successful() && isset($json['resourceType']) && $json['resourceType'] === 'Organization') {
                $orgName = (string) ($json['name'] ?? ($saved?->nama ?? '-'));
                $active = isset($json['active']) ? ($json['active'] ? 'Aktif' : 'Nonaktif') : '-';
                $orgId = (string) ($json['id'] ?? $kode);

                return response()->json([
                    'ok' => true,
                    'status' => $response->status(),
                    'code' => $response->status(),
                    'title' => 'Terhubung ke SATUSEHAT FHIR API (HTTP '.$response->status().')',
                    'message' => "Koneksi Berhasil! Data Organization ditemukan: {$orgName} (ID: {$orgId}, Status: {$active}).",
                    'response' => $json,
                    'token' => $token,
                    'latency_ms' => $latency,
                    'checked_at' => now()->format('Y-m-d H:i:s'),
                ]);
            }

            $errMsg = $json['issue'][0]['details']['text']
                ?? $json['issue'][0]['diagnostics']
                ?? $json['issue'][0]['code']
                ?? $response->body();

            return response()->json([
                'ok' => false,
                'status' => $response->status(),
                'code' => $response->status(),
                'title' => 'Gagal Terhubung ke Endpoint Organization (HTTP '.$response->status().')',
                'message' => 'Server merespons dengan kendala: '.$errMsg,
                'response' => $json ?? ['raw' => $response->body()],
                'token' => $token,
                'latency_ms' => $latency,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'status' => 500,
                'code' => 500,
                'title' => 'Error Koneksi ke Server SATUSEHAT',
                'message' => 'Gagal menghubungi Satu Sehat: '.$e->getMessage(),
                'response' => ['error' => $e->getMessage()],
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 500);
        }
    }

    public function testPatientByNik(Request $request): JsonResponse
    {
        $this->authorize('satusehat');
        $start = microtime(true);

        $saved = PengaturanSatuSehat::query()->first();
        $baseUrl = trim((string) ($request->input('baseUrl') ?: ($saved?->baseUrl ?? '')));
        $authUrl = trim((string) ($request->input('authUrl') ?: ($saved?->authUrl ?? '')));
        $nik = trim((string) $request->input('testNik', ''));
        $clientId = trim((string) $request->input('userKey', '')) !== ''
            ? trim((string) $request->input('userKey', ''))
            : trim((string) ($saved?->userKey ?? ''));
        $clientSecret = trim((string) $request->input('secretKey', '')) !== ''
            ? trim((string) $request->input('secretKey', ''))
            : trim((string) ($saved?->secretKey ?? ''));

        if ($baseUrl === '' || ! filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Validasi Base Url Gagal',
                'message' => $baseUrl === '' ? 'Base Url wajib diisi.' : 'Format Base Url tidak valid.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        if (! preg_match('/^\d{16}$/', $nik)) {
            return response()->json([
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Validasi NIK Gagal',
                'message' => $nik === '' ? 'NIK uji coba wajib diisi.' : 'NIK harus berjumlah 16 digit.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 422);
        }

        try {
            $token = Cache::get('satusehat_access_token');
            if (! is_string($token) || $token === '') {
                $tokenRes = $this->requestSatusehatToken($authUrl, $clientId, $clientSecret);
                if (! $tokenRes['ok']) {
                    return response()->json($tokenRes, $tokenRes['status'] >= 400 ? $tokenRes['status'] : 500);
                }
                $token = (string) $tokenRes['token'];
            }

            $url = rtrim($baseUrl, '/').'/Patient?identifier=https://fhir.kemkes.go.id/id/nik|'.$nik;
            $response = Http::timeout(15)->withToken($token)->get($url);
            $json = $response->json();

            if ($response->status() === 401 || (isset($json['issue'][0]['code']) && $json['issue'][0]['code'] === 'invalid-access-token')) {
                $tokenRes = $this->requestSatusehatToken($authUrl, $clientId, $clientSecret);
                if ($tokenRes['ok'] && ! empty($tokenRes['token'])) {
                    $token = (string) $tokenRes['token'];
                    $response = Http::timeout(15)->withToken($token)->get($url);
                    $json = $response->json();
                }
            }

            $latency = round((microtime(true) - $start) * 1000, 1);

            if ($response->successful() && isset($json['resourceType']) && $json['resourceType'] === 'Bundle') {
                $total = (int) ($json['total'] ?? count($json['entry'] ?? []));
                $patientName = (string) ($json['entry'][0]['resource']['name'][0]['text'] ?? '-');
                $patientId = (string) ($json['entry'][0]['resource']['id'] ?? '-');

                return response()->json([
                    'ok' => true,
                    'status' => $response->status(),
                    'code' => $response->status(),
                    'title' => 'Test Lookup Patient Berhasil (HTTP '.$response->status().')',
                    'message' => "Koneksi FHIR Patient berjalan baik! Ditemukan {$total} data (IHS Number: {$patientId}, Nama: {$patientName}).",
                    'response' => $json,
                    'token' => $token,
                    'latency_ms' => $latency,
                    'checked_at' => now()->format('Y-m-d H:i:s'),
                ]);
            }

            $errMsg = $json['issue'][0]['details']['text']
                ?? $json['issue'][0]['diagnostics']
                ?? $json['issue'][0]['code']
                ?? $response->body();

            return response()->json([
                'ok' => false,
                'status' => $response->status(),
                'code' => $response->status(),
                'title' => 'Test Lookup Patient Gagal (HTTP '.$response->status().')',
                'message' => 'Gagal mengambil data Patient: '.$errMsg,
                'response' => $json ?? ['raw' => $response->body()],
                'token' => $token,
                'latency_ms' => $latency,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'status' => 500,
                'code' => 500,
                'title' => 'Error Koneksi Saat Test Patient',
                'message' => $e->getMessage(),
                'response' => ['error' => $e->getMessage()],
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ], 500);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function requestSatusehatToken(string $authUrl, string $clientId, string $clientSecret): array
    {
        $start = microtime(true);

        if ($authUrl === '' || $clientId === '' || $clientSecret === '') {
            return [
                'ok' => false,
                'status' => 422,
                'code' => 422,
                'title' => 'Kredensial OAuth2 Belum Lengkap',
                'message' => 'Auth Url, User Key (Client ID), dan Secret Key wajib diisi atau tersimpan terlebih dahulu.',
                'response' => null,
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => 0,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ];
        }

        try {
            $url = rtrim($authUrl, '/').'/accesstoken?grant_type=client_credentials';
            $response = Http::timeout(15)->asForm()->post($url, [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);

            $json = $response->json();
            $latency = round((microtime(true) - $start) * 1000, 1);

            if ($response->successful() && isset($json['access_token'])) {
                $expiresIn = isset($json['expires_in']) ? (int) $json['expires_in'] : 3600;
                Cache::put('satusehat_access_token', $json['access_token'], $expiresIn);
                Cache::put('satusehat_client_id', $json['client_id'] ?? $clientId, $expiresIn);
                Cache::put('satusehat_application_name', $json['application_name'] ?? '', $expiresIn);

                Log::channel('security')->info('SATUSEHAT OAuth2 Test Token Berhasil', [
                    'timestamp' => now()->toIso8601String(),
                    'method' => 'POST',
                    'endpoint' => '/accesstoken',
                    'status_code' => $response->status(),
                ]);

                return [
                    'ok' => true,
                    'status' => $response->status(),
                    'code' => $response->status(),
                    'title' => 'Test Token Berhasil (HTTP '.$response->status().')',
                    'message' => 'Token OAuth2 berhasil didapatkan dari server SATUSEHAT untuk organisasi: '.($json['organization_name'] ?? '-').' (App: '.($json['application_name'] ?? '-').').',
                    'response' => $json,
                    'token' => (string) $json['access_token'],
                    'latency_ms' => $latency,
                    'checked_at' => now()->format('Y-m-d H:i:s'),
                ];
            }

            $errMsg = $json['issue'][0]['details']['text']
                ?? $json['Error']
                ?? $json['error_description']
                ?? $response->body();

            return [
                'ok' => false,
                'status' => $response->status(),
                'code' => $response->status(),
                'title' => 'Test Token Gagal (HTTP '.$response->status().')',
                'message' => 'Gagal mendapatkan token: '.$errMsg,
                'response' => $json ?? ['raw' => $response->body()],
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => $latency,
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 500,
                'code' => 500,
                'title' => 'Error Koneksi Saat Test Token',
                'message' => $e->getMessage(),
                'response' => ['error' => $e->getMessage()],
                'token' => Cache::get('satusehat_access_token'),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
                'checked_at' => now()->format('Y-m-d H:i:s'),
            ];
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
