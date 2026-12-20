<?php

declare(strict_types=1);

namespace App\Services\Rilt;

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
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Port stateless dari Livewire PengetesanAplikasi untuk RILT.
 */
class PengetesanAplikasiService
{
    /** @var array<int, string> */
    public const BRIDGING_KEYS = ['vclaim', 'antrian', 'aplicares', 'satusehat', 'kodemedis', 'whatsapp'];

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bridgingPlaceholders(): array
    {
        $labels = [
            'vclaim' => 'BPJS VClaim (Referensi Provinsi)',
            'antrian' => 'BPJS Antrian RS (Referensi Poli)',
            'aplicares' => 'BPJS Aplicares (Referensi Kamar)',
            'satusehat' => 'SatuSehat Kemenkes (OAuth2 Token)',
            'kodemedis' => 'Kodemedis (Token Faskes)',
            'whatsapp' => 'Gateway WhatsApp',
        ];

        $out = [];
        foreach ($labels as $key => $label) {
            $out[$key] = ['label' => $label, 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null];
        }

        return $out;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function operationalPlaceholders(): array
    {
        return [
            'pdf' => ['label' => 'Uji Render Cetak PDF (DomPDF + Kop FKRTL)', 'status' => 'idle', 'detail' => 'Belum dites', 'duration_ms' => null],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function sidebarAudit(?string $role, ?int $userId): array
    {
        try {
            return app(SidebarPermissionAuditService::class)->audit($role !== '' ? $role : null, $userId ?: null);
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
     * @return array{roles: array<int, string>, users: array<int, array<string, mixed>>}
     */
    public function simulationOptions(): array
    {
        try {
            $roles = Schema::hasTable('roles') ? Role::query()->orderBy('name')->pluck('name')->all() : [];
            $users = Schema::hasTable('users')
                ? User::query()->orderBy('name')->limit(100)->get(['id', 'name', 'username'])
                    ->map(static fn (User $u): array => ['id' => $u->id, 'name' => $u->name, 'username' => $u->username])->all()
                : [];
        } catch (\Throwable) {
            $roles = [];
            $users = [];
        }

        return ['roles' => $roles, 'users' => $users];
    }

    /**
     * @return array{message: string, type: string}
     */
    public function syncMissingSidebarPermissions(?string $role, ?int $userId): array
    {
        try {
            $audit = $this->sidebarAudit($role, $userId);
            $missing = $audit['missing_permissions'] ?? [];

            if (count($missing) === 0) {
                return ['message' => 'Seluruh permission menu sidebar sudah tersedia di database.', 'type' => 'info'];
            }

            foreach ($missing as $permName) {
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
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

            return ['message' => count($missing).' permission menu sidebar berhasil ditambahkan ke database.', 'type' => 'success'];
        } catch (\Throwable $e) {
            return ['message' => 'Gagal menyinkronkan permission sidebar: '.$e->getMessage(), 'type' => 'error'];
        }
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    public function runBridging(string $key): array
    {
        $start = microtime(true);

        try {
            [$status, $detail] = match ($key) {
                'vclaim' => $this->testVclaim(),
                'antrian' => $this->testAntrian(),
                'aplicares' => $this->testAplicares(),
                'satusehat' => $this->testSatusehat(),
                'kodemedis' => $this->testKodemedis(),
                'whatsapp' => $this->testWhatsapp(),
            };
        } catch (\Throwable $e) {
            [$status, $detail] = ['fail', 'Exception: '.$e->getMessage()];
        }

        return $this->result($status, $detail, $start);
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    public function runPdf(): array
    {
        $start = microtime(true);

        try {
            $pengaturan = Pengaturan::current();
            $html = '<html><body style="font-family: sans-serif; font-size: 12px;">'
                .'<h3>'.e($pengaturan->namaKop()).'</h3>'
                .'<p>'.e($pengaturan->alamatLengkap() ?: 'Alamat FKRTL').'</p>'
                .'<hr><p>Dokumen uji render PDF sistem SIMRS.</p>'
                .'</body></html>';

            $bytes = strlen(Pdf::loadHTML($html)->setPaper('a4', 'portrait')->output());

            if ($bytes > 0) {
                $kb = number_format($bytes / 1024, 1);

                return $this->result('pass', "DomPDF berhasil merender dokumen uji ({$kb} KB).", $start);
            }

            return $this->result('fail', 'Output PDF kosong (0 bytes).', $start);
        } catch (\Throwable $e) {
            return $this->result('fail', 'Exception: '.$e->getMessage(), $start);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function evaluateServerChecks(): array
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
     * @return array{0: string, 1: string}
     */
    private function testVclaim(): array
    {
        $config = PengaturanVclaim::query()->first();
        if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
            return ['warning', 'Konfigurasi PengaturanVclaim belum lengkap.'];
        }

        $res = (new VclaimController)->ref_provinsi();
        $code = (int) ($res->metadata->code ?? 0);
        $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

        if ($code === 200) {
            $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;

            return ['pass', "Terhubung (HTTP 200, {$count} referensi provinsi)."];
        }

        return ['fail', "Gagal (Code {$code}): {$msg}"];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function testAntrian(): array
    {
        $config = PengaturanAntrian::query()->first();
        if (! $config || empty($config->baseUrl) || empty($config->kode) || empty($config->secretKey)) {
            return ['warning', 'Konfigurasi PengaturanAntrian belum lengkap.'];
        }

        $res = (new AntrianController)->ref_poli();
        $code = (int) ($res->metadata->code ?? 0);
        $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

        if ($code === 1 || $code === 200) {
            $count = is_array($res->response ?? null) ? count($res->response) : 0;

            return ['pass', "Terhubung (Code {$code}, {$count} poli referensi)."];
        }

        return ['fail', "Gagal (Code {$code}): {$msg}"];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function testAplicares(): array
    {
        $kodePpk = Pengaturan::current()->kodeFaskes();
        $config = PengaturanVclaim::query()->first();

        if ($kodePpk === '' || ! $config || empty($config->kode) || empty($config->secretKey)) {
            return ['warning', 'Kode PPK atau kredensial VClaim/Aplicares belum diisi.'];
        }

        $res = (new AplicaresController)->referensi_kamar();
        $code = (int) ($res->metadata->code ?? 0);
        $msg = (string) ($res->metadata->message ?? 'Tidak ada pesan');

        if ($code === 1 || $code === 200) {
            $count = is_array($res->response->list ?? null) ? count($res->response->list) : 0;

            return ['pass', "Terhubung (PPK {$kodePpk}, {$count} kelas kamar)."];
        }

        return ['fail', "Gagal (Code {$code}): {$msg}"];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function testSatusehat(): array
    {
        $config = PengaturanSatuSehat::query()->first();
        if (! $config || empty($config->baseUrl) || empty($config->userKey) || empty($config->secretKey)) {
            return ['warning', 'Konfigurasi PengaturanSatuSehat belum lengkap.'];
        }

        $res = (new SatuSehatController)->token_generate();
        $data = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : (array) $res;
        $hasToken = ! empty($data['access_token']) || ! empty(Cache::get('satusehat_access_token'));

        if ($hasToken) {
            $org = $config->kode ?: '-';

            return ['pass', "Token OAuth2 aktif (Org ID: {$org})."];
        }

        return ['fail', (string) ($data['message'] ?? $data['issue'][0]['details']['text'] ?? 'Gagal mendapatkan token.')];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function testKodemedis(): array
    {
        $config = PengaturanKodemedis::query()->first();
        $hasFaskesCred = $config && ! empty($config->kode) && ! empty($config->apiKeyFaskes);
        $hasEmailCred = $config && ! empty($config->email) && ! empty($config->apiKeyEmail);

        if (! $hasFaskesCred && ! $hasEmailCred) {
            return ['warning', 'Konfigurasi PengaturanKodemedis belum diisi (opsional).'];
        }

        $res = (new KodemedisController)->getTokenFaskes();
        $json = is_object($res) && method_exists($res, 'getData') ? $res->getData(true) : [];

        if (! empty(Cache::get('kodemedis_token')) || ! empty($json['token'])) {
            return ['pass', 'Token Kodemedis berhasil diperoleh.'];
        }

        return ['fail', 'Gagal memperoleh token Kodemedis.'];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function testWhatsapp(): array
    {
        $config = PengaturanWhatsapp::query()->first();
        if (! $config || empty($config->baseUrl)) {
            return ['warning', 'Konfigurasi PengaturanWhatsapp belum diisi (opsional).'];
        }

        return ['pass', 'Konfigurasi gateway WhatsApp tersedia ('.$config->baseUrl.').'];
    }

    /**
     * @return array{status: string, detail: string, duration_ms: int}
     */
    private function result(string $status, string $detail, float $start): array
    {
        return [
            'status' => $status,
            'detail' => $detail,
            'duration_ms' => (int) round((microtime(true) - $start) * 1000),
        ];
    }
}
