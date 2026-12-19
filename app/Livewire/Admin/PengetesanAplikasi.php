<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AplicaresController;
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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Title('Pengetesan Aplikasi SIMRS')]
class PengetesanAplikasi extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $serverChecks = [];

    /** @var array<string, mixed> */
    public array $sidebarAudit = [];

    public string $sidebarFilter = 'all';

    public string $sidebarSearch = '';

    public string $simulateRole = '';

    public ?int $simulateUserId = null;

    /** @var array<string, array<string, mixed>> */
    public array $bridgingChecks = [];

    /** @var array<string, array<string, mixed>> */
    public array $operationalChecks = [];

    public ?string $lastRunAt = null;

    public function mount(): void
    {
        $this->authorize('admin');
        $this->initBridgingPlaceholders();
        $this->initOperationalPlaceholders();
        $this->runEnvironmentAndAuditChecks();
    }

    public function runEnvironmentAndAuditChecks(): void
    {
        $this->authorize('admin');

        $this->evaluateSidebarPermissionAudit();
        $this->serverChecks = $this->evaluateServerChecks();
        $this->lastRunAt = now()->format('d/m/Y H:i:s');
    }

    public function evaluateSidebarPermissionAudit(): void
    {
        $this->authorize('admin');

        try {
            $role = $this->simulateRole !== '' ? $this->simulateRole : null;
            $userId = $this->simulateUserId ?: null;

            $this->sidebarAudit = app(SidebarPermissionAuditService::class)->audit($role, $userId);
        } catch (\Throwable $e) {
            $this->sidebarAudit = [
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

    public function updatedSimulateRole(): void
    {
        if ($this->simulateRole !== '') {
            $this->simulateUserId = null;
        }
        $this->evaluateSidebarPermissionAudit();
    }

    public function updatedSimulateUserId(): void
    {
        if ($this->simulateUserId !== null) {
            $this->simulateRole = '';
        }
        $this->evaluateSidebarPermissionAudit();
    }

    public function resetSimulation(): void
    {
        $this->simulateRole = '';
        $this->simulateUserId = null;
        $this->evaluateSidebarPermissionAudit();
    }

    public function syncMissingSidebarPermissions(): void
    {
        $this->authorize('admin');

        try {
            $this->evaluateSidebarPermissionAudit();
            $missing = $this->sidebarAudit['missing_permissions'] ?? [];

            if (count($missing) === 0) {
                $this->notify('Seluruh permission menu sidebar sudah tersedia di database.', 'info');

                return;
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

            try {
                activity('Sinkronisasi Permission Sidebar')->log((auth()->user()->name ?? 'System').' menyinkronkan '.count($missing).' permission sidebar ke database.');
            } catch (\Throwable) {
            }

            $this->evaluateSidebarPermissionAudit();
            $this->notify(count($missing).' permission menu sidebar berhasil ditambahkan ke database.', 'success');
        } catch (\Throwable $e) {
            $this->notify('Gagal menyinkronkan permission sidebar: '.$e->getMessage(), 'danger');
        }
    }

    public function runAllTests(): void
    {
        $this->authorize('admin');

        $this->runEnvironmentAndAuditChecks();
        $this->runAllBridgingTests();
        $this->testPdfRender();
        $this->lastRunAt = now()->format('d/m/Y H:i:s');

        $this->notify('Seluruh rangkaian pengetesan aplikasi selesai dijalankan.', 'success');
    }

    public function runAllBridgingTests(): void
    {
        $this->authorize('admin');

        $this->testBridgingVclaim();
        $this->testBridgingAntrian();
        $this->testBridgingAplicares();
        $this->testBridgingSatusehat();
        $this->testBridgingKodemedis();
        $this->testBridgingWhatsapp();
        $this->lastRunAt = now()->format('d/m/Y H:i:s');
    }

    public function testBridgingVclaim(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $config = PengaturanVclaim::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
                $this->setBridgingResult('vclaim', 'warning', 'Konfigurasi PengaturanVclaim belum lengkap.', $start);

                return;
            }

            $res = (new VclaimController)->ref_provinsi();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 200) {
                $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;
                $this->setBridgingResult('vclaim', 'pass', "Terhubung (HTTP 200, {$count} referensi provinsi).", $start);
            } else {
                $this->setBridgingResult('vclaim', 'fail', "Gagal (Code {$code}): {$msg}", $start);
            }
        } catch (\Throwable $e) {
            $this->setBridgingResult('vclaim', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testBridgingAntrian(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $config = PengaturanAntrian::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
                $this->setBridgingResult('antrian', 'warning', 'Konfigurasi PengaturanAntrian belum lengkap.', $start);

                return;
            }

            $res = (new AntrianController)->ref_poli();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 1 || $code === 200) {
                $count = is_array($res->response ?? null) ? count($res->response) : 0;
                $this->setBridgingResult('antrian', 'pass', "Terhubung (Code {$code}, {$count} poli referensi).", $start);
            } else {
                $this->setBridgingResult('antrian', 'fail', "Gagal (Code {$code}): {$msg}", $start);
            }
        } catch (\Throwable $e) {
            $this->setBridgingResult('antrian', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testBridgingAplicares(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $kodePpk = Pengaturan::current()->kodeFaskes();
            $config = PengaturanVclaim::query()->first();

            if ($kodePpk === '' || ! $config || empty($config->kode) || empty($config->secretKey)) {
                $this->setBridgingResult('aplicares', 'warning', 'Kode PPK atau kredensial VClaim/Aplicares belum diisi.', $start);

                return;
            }

            $res = (new AplicaresController)->referensi_kamar();
            $code = (int) ($res->metadata->code ?? 0);
            $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

            if ($code === 1 || $code === 200) {
                $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;
                $this->setBridgingResult('aplicares', 'pass', "Terhubung (PPK {$kodePpk}, {$count} kelas kamar).", $start);
            } else {
                $this->setBridgingResult('aplicares', 'fail', "Gagal (Code {$code}): {$msg}", $start);
            }
        } catch (\Throwable $e) {
            $this->setBridgingResult('aplicares', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testBridgingSatusehat(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $config = PengaturanSatuSehat::query()->first();
            if (! $config || empty($config->baseUrl) || empty($config->userKey) || empty($config->secretKey)) {
                $this->setBridgingResult('satusehat', 'warning', 'Konfigurasi PengaturanSatuSehat belum lengkap.', $start);

                return;
            }

            $res = (new SatuSehatController)->token_generate();
            $data = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : (array) $res;
            $hasToken = ! empty($data['access_token']) || ! empty(Cache::get('satusehat_access_token'));

            if ($hasToken) {
                $org = $config->kode ?: '-';
                $this->setBridgingResult('satusehat', 'pass', "Token OAuth2 aktif (Org ID: {$org}).", $start);
            } else {
                $msg = (string) ($data['message'] ?? $data['issue'][0]['details']['text'] ?? 'Gagal mendapatkan token.');
                $this->setBridgingResult('satusehat', 'fail', $msg, $start);
            }
        } catch (\Throwable $e) {
            $this->setBridgingResult('satusehat', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testBridgingKodemedis(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $config = PengaturanKodemedis::query()->first();
            $hasFaskesCred = $config && ! empty($config->kode) && ! empty($config->apiKeyFaskes);
            $hasEmailCred = $config && ! empty($config->email) && ! empty($config->apiKeyEmail);

            if (! $hasFaskesCred && ! $hasEmailCred) {
                $this->setBridgingResult('kodemedis', 'warning', 'Konfigurasi PengaturanKodemedis belum diisi (opsional).', $start);

                return;
            }

            $res = (new KodemedisController)->getTokenFaskes();
            $json = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : [];

            if (! empty(Cache::get('kodemedis_token')) || ! empty($json['token'])) {
                $this->setBridgingResult('kodemedis', 'pass', 'Token Kodemedis berhasil diperoleh.', $start);
            } else {
                $this->setBridgingResult('kodemedis', 'fail', 'Gagal memperoleh token Kodemedis.', $start);
            }
        } catch (\Throwable $e) {
            $this->setBridgingResult('kodemedis', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testBridgingWhatsapp(): void
    {
        $this->authorize('admin');
        $start = microtime(true);

        try {
            $config = PengaturanWhatsapp::query()->first();
            if (! $config || empty($config->baseUrl)) {
                $this->setBridgingResult('whatsapp', 'warning', 'Konfigurasi PengaturanWhatsapp belum diisi (opsional).', $start);

                return;
            }

            $this->setBridgingResult('whatsapp', 'pass', 'Konfigurasi gateway WhatsApp tersedia ('.$config->baseUrl.').', $start);
        } catch (\Throwable $e) {
            $this->setBridgingResult('whatsapp', 'fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    public function testPdfRender(): void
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
                $this->setOperationalResult('pdf', 'pass', "DomPDF berhasil merender dokumen uji ({$kb} KB).", $start);
                $this->notify("Uji render PDF berhasil ({$kb} KB).", 'success');
            } else {
                $this->setOperationalResult('pdf', 'fail', 'Output PDF kosong (0 bytes).', $start);
                $this->notify('Uji render PDF gagal: output kosong.', 'danger');
            }
        } catch (\Throwable $e) {
            $this->setOperationalResult('pdf', 'fail', 'Exception: '.$e->getMessage(), $start);
            $this->notify('Uji render PDF gagal: '.$e->getMessage(), 'danger');
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function evaluateServerChecks(): array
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

    protected function initBridgingPlaceholders(): void
    {
        $this->bridgingChecks = [
            'vclaim' => ['label' => 'BPJS VClaim (Referensi Provinsi)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingVclaim'],
            'antrian' => ['label' => 'BPJS Antrian RS (Referensi Poli)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingAntrian'],
            'aplicares' => ['label' => 'BPJS Aplicares (Referensi Kamar)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingAplicares'],
            'satusehat' => ['label' => 'SatuSehat Kemenkes (OAuth2 Token)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingSatusehat'],
            'kodemedis' => ['label' => 'Kodemedis (Token Faskes)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingKodemedis'],
            'whatsapp' => ['label' => 'Gateway WhatsApp', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testBridgingWhatsapp'],
        ];
    }

    protected function initOperationalPlaceholders(): void
    {
        $this->operationalChecks = [
            'pdf' => ['label' => 'Uji Render Cetak PDF (DomPDF + Kop FKRTL)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null, 'method' => 'testPdfRender'],
        ];
    }

    protected function setBridgingResult(string $key, string $status, string $detail, float $start): void
    {
        $this->bridgingChecks[$key]['status'] = $status;
        $this->bridgingChecks[$key]['detail'] = $detail;
        $this->bridgingChecks[$key]['duration_ms'] = (int) round((microtime(true) - $start) * 1000);
    }

    protected function setOperationalResult(string $key, string $status, string $detail, float $start): void
    {
        $this->operationalChecks[$key]['status'] = $status;
        $this->operationalChecks[$key]['detail'] = $detail;
        $this->operationalChecks[$key]['duration_ms'] = (int) round((microtime(true) - $start) * 1000);
    }

    protected function notify(string $message, string $type = 'success'): void
    {
        flash($message, $type);
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        $allItems = array_merge(
            $this->serverChecks,
            array_values($this->bridgingChecks),
            array_values($this->operationalChecks)
        );

        $summary = [
            'pass' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'pass')),
            'warning' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'warning')),
            'fail' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'fail')),
            'idle' => count(array_filter($allItems, static fn (array $i): bool => ($i['status'] ?? '') === 'idle')),
        ];

        $sidebarSearch = Str::lower(trim($this->sidebarSearch));
        $sidebarItems = $this->sidebarAudit['items'] ?? [];
        $filteredSidebarItems = array_values(array_filter($sidebarItems, function (array $item) use ($sidebarSearch): bool {
            if ($this->sidebarFilter !== 'all' && ($item['status'] ?? '') !== $this->sidebarFilter) {
                return false;
            }
            if ($sidebarSearch !== '') {
                $haystack = Str::lower(
                    ($item['label'] ?? '').' '.
                    ($item['url'] ?? '').' '.
                    implode(' ', $item['can'] ?? [])
                );
                if (! str_contains($haystack, $sidebarSearch)) {
                    return false;
                }
            }

            return true;
        }));

        try {
            $availableRoles = Schema::hasTable('roles')
                ? Role::query()->orderBy('name')->pluck('name')->all()
                : [];
            $availableUsers = Schema::hasTable('users')
                ? User::query()->with('roles:id,name')->orderBy('name')->limit(100)->get(['id', 'name', 'username'])
                : collect();
        } catch (\Throwable) {
            $availableRoles = [];
            $availableUsers = collect();
        }

        return view('livewire.admin.pengetesan-aplikasi', compact(
            'summary',
            'filteredSidebarItems',
            'availableRoles',
            'availableUsers'
        ));
    }
}
