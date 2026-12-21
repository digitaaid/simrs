<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AplicaresController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\KodemedisController;
use App\Http\Controllers\SatuSehatController;
use App\Http\Controllers\VclaimController;
use App\Models\Pengaturan;
use App\Models\PengaturanAntrian;
use App\Models\PengaturanKodemedis;
use App\Models\PengaturanSatuSehat;
use App\Models\PengaturanVclaim;
use App\Models\PengaturanWhatsapp;
use App\Models\User;
use App\Services\SidebarPermissionAuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PengetesanAplikasiController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('admin');

        $simulateRole = trim((string) $request->query('simulate_role', ''));
        $simulateUserId = $request->filled('simulate_user_id') ? (int) $request->query('simulate_user_id') : null;

        if ($simulateRole !== '') {
            $simulateUserId = null;
        }

        $sidebarAudit = $this->evaluateSidebarPermissionAudit(
            $simulateRole !== '' ? $simulateRole : null,
            $simulateUserId
        );

        $availableRoles = Schema::hasTable('roles')
            ? Role::query()->orderBy('name')->pluck('name')->all()
            : [];

        $availableUsers = Schema::hasTable('users')
            ? User::query()->with('roles:id,name')->orderBy('name')->limit(100)->get(['id', 'name', 'username'])
                ->map(fn (User $u): array => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'username' => $u->username,
                    'roles' => $u->roles->pluck('name')->all(),
                ])->all()
            : [];

        return Inertia::render('admin/PengetesanAplikasi', [
            'serverChecks' => $this->evaluateServerChecks(),
            'sidebarAudit' => $sidebarAudit,
            'simulateRole' => $simulateRole,
            'simulateUserId' => $simulateUserId,
            'availableRoles' => $availableRoles,
            'availableUsers' => $availableUsers,
            'lastRunAt' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    public function syncSidebarPermissions(): RedirectResponse
    {
        $this->authorize('admin');

        try {
            $audit = $this->evaluateSidebarPermissionAudit(null, null);
            $missing = $audit['missing_permissions'] ?? [];

            if (count($missing) === 0) {
                return back()->with('info', 'Seluruh permission menu sidebar sudah tersedia di database.');
            }

            foreach ($missing as $permName) {
                Permission::firstOrCreate([
                    'name' => $permName,
                    'guard_name' => 'web',
                ]);
            }

            $superAdmin = Role::query()->where('name', 'Admin Super')->first();
            if ($superAdmin) {
                $superAdmin->syncPermissions(Permission::query()->pluck('id', 'id')->all());
            }

            app(PermissionRegistrar::class)->forgetCachedPermissions();
            Cache::forget('user_index_stats');

            activity('Sinkronisasi Permission Sidebar')
                ->causedBy(auth()->user())
                ->log((auth()->user()->name ?? 'System').' menyinkronkan '.count($missing).' permission sidebar ke database.');

            return back()->with('success', count($missing).' permission menu sidebar berhasil ditambahkan ke database.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menyinkronkan permission sidebar: '.$e->getMessage());
        }
    }

    public function testBridging(Request $request): JsonResponse
    {
        $this->authorize('admin');

        $target = (string) $request->input('target', 'all');
        $targets = $target === 'all'
            ? ['vclaim', 'antrian', 'aplicares', 'satusehat', 'kodemedis', 'whatsapp']
            : [$target];

        $results = [];
        foreach ($targets as $item) {
            $results[$item] = match ($item) {
                'vclaim' => $this->checkVclaim(),
                'antrian' => $this->checkAntrian(),
                'aplicares' => $this->checkAplicares(),
                'satusehat' => $this->checkSatusehat(),
                'kodemedis' => $this->checkKodemedis(),
                'whatsapp' => $this->checkWhatsapp(),
                default => ['status' => 'warning', 'detail' => 'Target bridging tidak dikenal.', 'duration_ms' => 0],
            };
        }

        return response()->json([
            'results' => $results,
            'ran_at' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    public function testPdf(): JsonResponse
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $pengaturan = Pengaturan::current();
            $html = '<html><body style="font-family: sans-serif; font-size: 12px;">'
                .'<h3>'.e($pengaturan->namaKop()).'</h3>'
                .'<p>'.e($pengaturan->alamatLengkap() ?: 'Alamat FKRTL').'</p>'
                .'<hr><p>Dokumen uji render PDF sistem SIMRS.</p>'
                .'</body></html>';

            $binary = Pdf::loadHTML($html)->setPaper('a4', 'portrait')->output();
            $bytes = strlen($binary);

            if ($bytes > 0) {
                $kb = number_format($bytes / 1024, 1);

                return response()->json([
                    'status' => 'pass',
                    'detail' => "DomPDF berhasil merender dokumen uji ({$kb} KB).",
                    'duration_ms' => $this->elapsedMs($start),
                ]);
            }

            return response()->json([
                'status' => 'fail',
                'detail' => 'Output PDF kosong (0 bytes).',
                'duration_ms' => $this->elapsedMs($start),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'fail',
                'detail' => 'Exception: '.$e->getMessage(),
                'duration_ms' => $this->elapsedMs($start),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function evaluateSidebarPermissionAudit(?string $role, ?int $userId): array
    {
        try {
            return app(SidebarPermissionAuditService::class)->audit($role, $userId);
        } catch (\Throwable $e) {
            return [
                'summary' => [
                    'total_menu_items' => 0,
                    'complete_items' => 0,
                    'missing_db_count' => 0,
                    'unassigned_role_count' => 0,
                    'without_can_count' => 0,
                    'unique_sidebar_permissions' => 0,
                    'db_permissions' => 0,
                    'total_roles' => 0,
                    'total_users' => 0,
                    'users_without_role' => 0,
                    'unused_in_sidebar_count' => 0,
                ],
                'items' => [],
                'missing_permissions' => [],
                'unused_in_sidebar' => [],
                'roles' => [],
                'simulation_label' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function evaluateServerChecks(): array
    {
        $checks = [];

        try {
            $checks[] = [
                'name' => 'Versi PHP',
                'status' => PHP_VERSION_ID >= 80300 ? 'pass' : 'warning',
                'detail' => 'PHP '.PHP_VERSION.(PHP_VERSION_ID >= 80300 ? ' (Sesuai minimal 8.3+)' : ' (Disarankan PHP 8.3+)'),
            ];

            $requiredExts = ['pdo_mysql', 'mbstring', 'openssl', 'curl', 'gd', 'zip', 'bcmath', 'intl'];
            $missingExts = array_values(array_filter($requiredExts, static fn (string $ext): bool => ! extension_loaded($ext)));
            $checks[] = [
                'name' => 'Ekstensi PHP Wajib',
                'status' => $missingExts === [] ? 'pass' : 'fail',
                'detail' => $missingExts === [] ? 'Semua ekstensi aktif ('.implode(', ', $requiredExts).')' : 'Belum aktif: '.implode(', ', $missingExts),
            ];

            $paths = [storage_path(), storage_path('logs'), storage_path('framework'), base_path('bootstrap/cache')];
            $notWritable = array_values(array_filter($paths, static fn (string $p): bool => ! is_dir($p) || ! is_writable($p)));
            $checks[] = [
                'name' => 'Permission Direktori Storage & Cache',
                'status' => $notWritable === [] ? 'pass' : 'fail',
                'detail' => $notWritable === [] ? 'Semua direktori dapat ditulis' : 'Tidak writable: '.implode(', ', $notWritable),
            ];

            $storageLinked = File::exists(public_path('storage'));
            $checks[] = [
                'name' => 'Symlink Storage (public/storage)',
                'status' => $storageLinked ? 'pass' : 'warning',
                'detail' => $storageLinked ? 'Symlink aktif (logo & upload dapat diakses)' : 'Belum ada. Jalankan php artisan storage:link',
            ];

            $viteBuilt = File::exists(public_path('build/manifest.json'));
            $checks[] = [
                'name' => 'Build Aset Frontend (Vite)',
                'status' => $viteBuilt ? 'pass' : 'warning',
                'detail' => $viteBuilt ? 'public/build/manifest.json tersedia' : 'Belum di-build. Jalankan npm run build',
            ];

            $appKeySet = ! empty(config('app.key'));
            $isDebug = (bool) config('app.debug');
            $appEnv = (string) config('app.env');
            $checks[] = [
                'name' => 'Konfigurasi APP_KEY & Mode Environment',
                'status' => ! $appKeySet ? 'fail' : ($appEnv === 'production' && $isDebug ? 'warning' : 'pass'),
                'detail' => "ENV: {$appEnv} | APP_DEBUG: ".($isDebug ? 'true' : 'false').' | APP_KEY: '.($appKeySet ? 'Terisi' : 'Kosong'),
            ];

            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            $checks[] = [
                'name' => 'Koneksi Database Aplikasi',
                'status' => 'pass',
                'detail' => "Terhubung ke '{$dbName}' (detail audit di halaman Pengetesan Database)",
            ];
        } catch (\Throwable $e) {
            $checks[] = [
                'name' => 'Diagnostik Server',
                'status' => 'fail',
                'detail' => 'Error: '.$e->getMessage(),
            ];
        }

        return $checks;
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkVclaim(): array
    {
        $start = microtime(true);

        try {
            $config = PengaturanVclaim::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
                return ['status' => 'warning', 'detail' => 'Konfigurasi PengaturanVclaim belum lengkap.', 'duration_ms' => $this->elapsedMs($start)];
            }

            $res = (new VclaimController)->ref_provinsi();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 200) {
                $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;

                return ['status' => 'pass', 'detail' => "Terhubung (HTTP 200, {$count} referensi provinsi).", 'duration_ms' => $this->elapsedMs($start)];
            }

            return ['status' => 'fail', 'detail' => "Gagal (Code {$code}): {$msg}", 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkAntrian(): array
    {
        $start = microtime(true);

        try {
            $config = PengaturanAntrian::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
                return ['status' => 'warning', 'detail' => 'Konfigurasi PengaturanAntrian belum lengkap.', 'duration_ms' => $this->elapsedMs($start)];
            }

            $res = (new AntrianController)->ref_poli();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 1 || $code === 200) {
                $count = is_array($res->response ?? null) ? count($res->response) : 0;

                return ['status' => 'pass', 'detail' => "Terhubung (Code {$code}, {$count} poli referensi).", 'duration_ms' => $this->elapsedMs($start)];
            }

            return ['status' => 'fail', 'detail' => "Gagal (Code {$code}): {$msg}", 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkAplicares(): array
    {
        $start = microtime(true);

        try {
            $kodePpk = Pengaturan::current()->kodeFaskes();
            $config = PengaturanVclaim::query()->first();

            if ($kodePpk === '' || ! $config || empty($config->kode) || empty($config->secretKey)) {
                return ['status' => 'warning', 'detail' => 'Kode PPK atau kredensial VClaim/Aplicares belum diisi.', 'duration_ms' => $this->elapsedMs($start)];
            }

            $res = (new AplicaresController)->referensi_kamar();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 1 || $code === 200) {
                $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;

                return ['status' => 'pass', 'detail' => "Terhubung (PPK {$kodePpk}, {$count} kelas kamar).", 'duration_ms' => $this->elapsedMs($start)];
            }

            return ['status' => 'fail', 'detail' => "Gagal (Code {$code}): {$msg}", 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkSatusehat(): array
    {
        $start = microtime(true);

        try {
            $config = PengaturanSatuSehat::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->userKey) || empty($config->secretKey)) {
                return ['status' => 'warning', 'detail' => 'Konfigurasi PengaturanSatuSehat belum lengkap.', 'duration_ms' => $this->elapsedMs($start)];
            }

            $res = (new SatuSehatController)->token_generate();
            $data = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : (array) $res;
            $hasToken = ! empty($data['access_token']) || ! empty(Cache::get('satusehat_access_token'));

            if ($hasToken) {
                $org = $config->kode ?: '-';

                return ['status' => 'pass', 'detail' => "Token OAuth2 aktif (Org ID: {$org}).", 'duration_ms' => $this->elapsedMs($start)];
            }

            $msg = (string) ($data['message'] ?? $data['issue'][0]['details']['text'] ?? 'Gagal mendapatkan token.');

            return ['status' => 'fail', 'detail' => $msg, 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkKodemedis(): array
    {
        $start = microtime(true);

        try {
            $config = PengaturanKodemedis::query()->first();
            $hasFaskesCred = $config && ! empty($config->kode) && ! empty($config->apiKeyFaskes);
            $hasEmailCred = $config && ! empty($config->email) && ! empty($config->apiKeyEmail);

            if (! $hasFaskesCred && ! $hasEmailCred) {
                return ['status' => 'warning', 'detail' => 'Konfigurasi PengaturanKodemedis belum diisi (opsional).', 'duration_ms' => $this->elapsedMs($start)];
            }

            $res = (new KodemedisController)->getTokenFaskes();
            $json = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : [];

            if (! empty(Cache::get('kodemedis_token')) || ! empty($json['token'])) {
                return ['status' => 'pass', 'detail' => 'Token Kodemedis berhasil diperoleh.', 'duration_ms' => $this->elapsedMs($start)];
            }

            return ['status' => 'fail', 'detail' => 'Gagal memperoleh token Kodemedis.', 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function checkWhatsapp(): array
    {
        $start = microtime(true);

        try {
            $config = PengaturanWhatsapp::query()->first();
            if (! $config || empty($config->baseUrl)) {
                return ['status' => 'warning', 'detail' => 'Konfigurasi PengaturanWhatsapp belum diisi (opsional).', 'duration_ms' => $this->elapsedMs($start)];
            }

            return ['status' => 'pass', 'detail' => 'Konfigurasi gateway WhatsApp tersedia ('.$config->baseUrl.').', 'duration_ms' => $this->elapsedMs($start)];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'detail' => 'Exception: '.$e->getMessage(), 'duration_ms' => $this->elapsedMs($start)];
        }
    }

    private function elapsedMs(float $start): int
    {
        return (int) round((microtime(true) - $start) * 1000);
    }
}
