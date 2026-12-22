<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Inertia\Inertia;
use Inertia\Response;

class SbomController extends Controller
{
    public function index(): Response
    {
        $composerData = $this->readComposerDependencies();
        $npmData = $this->readNpmDependencies();

        $allLicenses = [];
        foreach (array_merge($composerData['packages'], $npmData['packages']) as $pkg) {
            foreach ($pkg['licenses'] as $license) {
                $normalized = trim($license);
                if ($normalized === '') {
                    continue;
                }
                $allLicenses[$normalized] = ($allLicenses[$normalized] ?? 0) + 1;
            }
        }
        arsort($allLicenses);

        $licenseSummary = [];
        foreach ($allLicenses as $name => $count) {
            $licenseSummary[] = [
                'name' => $name,
                'count' => $count,
            ];
        }

        return Inertia::render('admin/SbomIndex', [
            'generatedAt' => now()->format('d/m/Y H:i:s'),
            'runtime' => [
                'appName' => (string) config('app.name', 'SIMRS'),
                'appEnv' => (string) config('app.env', 'production'),
                'appLicense' => $composerData['rootLicense'],
                'phpVersion' => PHP_VERSION,
                'laravelVersion' => Application::VERSION,
                'composerLockExists' => $composerData['lockExists'],
                'composerLockUpdatedAt' => $composerData['lockUpdatedAt'],
                'composerContentHash' => $composerData['contentHash'],
                'npmLockExists' => $npmData['lockExists'],
                'npmLockUpdatedAt' => $npmData['lockUpdatedAt'],
                'npmLockVersion' => $npmData['lockVersion'],
            ],
            'composerPackages' => $composerData['packages'],
            'npmPackages' => $npmData['packages'],
            'licenseSummary' => $licenseSummary,
            'maintenanceChecklist' => $this->buildMaintenanceChecklist(),
        ]);
    }

    /**
     * @return array{
     *     lockExists: bool,
     *     lockUpdatedAt: string|null,
     *     contentHash: string|null,
     *     rootLicense: string,
     *     packages: array<int, array{
     *         name: string,
     *         version: string,
     *         constraint: string|null,
     *         scope: string,
     *         isDirect: bool,
     *         type: string,
     *         licenses: array<int, string>,
     *         description: string,
     *         releasedAt: string|null,
     *         homepage: string|null,
     *     }>
     * }
     */
    private function readComposerDependencies(): array
    {
        $composerJsonPath = base_path('composer.json');
        $composerLockPath = base_path('composer.lock');

        $composerJson = $this->readJsonFile($composerJsonPath);
        $composerLock = $this->readJsonFile($composerLockPath);

        $directRequire = is_array($composerJson['require'] ?? null) ? $composerJson['require'] : [];
        $directRequireDev = is_array($composerJson['require-dev'] ?? null) ? $composerJson['require-dev'] : [];
        $rootLicense = is_string($composerJson['license'] ?? null)
            ? $composerJson['license']
            : (is_array($composerJson['license'] ?? null) ? implode(', ', $composerJson['license']) : 'Tidak diketahui');

        $packages = [];
        $lockExists = $composerLock !== null;
        $lockUpdatedAt = null;

        if (is_file($composerLockPath)) {
            $mtime = filemtime($composerLockPath);
            if ($mtime !== false) {
                $lockUpdatedAt = Carbon::createFromTimestamp($mtime)->format('d/m/Y H:i:s');
            }
        }

        if ($lockExists) {
            foreach (['packages' => 'production', 'packages-dev' => 'dev'] as $section => $scope) {
                $items = is_array($composerLock[$section] ?? null) ? $composerLock[$section] : [];
                foreach ($items as $item) {
                    if (! is_array($item) || ! isset($item['name'])) {
                        continue;
                    }

                    $name = (string) $item['name'];
                    $isDirect = array_key_exists($name, $directRequire) || array_key_exists($name, $directRequireDev);
                    $constraint = $directRequire[$name] ?? $directRequireDev[$name] ?? null;

                    $rawLicenses = $item['license'] ?? [];
                    $licenses = is_array($rawLicenses)
                        ? array_values(array_map('strval', $rawLicenses))
                        : (is_string($rawLicenses) && $rawLicenses !== '' ? [$rawLicenses] : ['Tidak tercantum']);

                    $releasedAt = null;
                    if (! empty($item['time']) && is_string($item['time'])) {
                        try {
                            $releasedAt = Carbon::parse($item['time'])->format('d/m/Y');
                        } catch (\Throwable) {
                            $releasedAt = $item['time'];
                        }
                    }

                    $homepage = null;
                    if (! empty($item['homepage']) && is_string($item['homepage'])) {
                        $homepage = $item['homepage'];
                    } elseif (! empty($item['source']['url']) && is_string($item['source']['url'])) {
                        $homepage = preg_replace('/\.git$/', '', $item['source']['url']);
                    }

                    $packages[] = [
                        'name' => $name,
                        'version' => ltrim((string) ($item['version'] ?? '-'), 'v'),
                        'constraint' => is_string($constraint) ? $constraint : null,
                        'scope' => $scope,
                        'isDirect' => $isDirect,
                        'type' => (string) ($item['type'] ?? 'library'),
                        'licenses' => $licenses,
                        'description' => (string) ($item['description'] ?? ''),
                        'releasedAt' => $releasedAt,
                        'homepage' => $homepage,
                    ];
                }
            }
        } else {
            // Fallback ke composer.json jika composer.lock belum tersedia
            foreach ([$directRequire => 'production', $directRequireDev => 'dev'] as $items => $scope) {
                foreach ($items as $name => $constraint) {
                    if ($name === 'php' || str_starts_with($name, 'ext-')) {
                        continue;
                    }
                    $packages[] = [
                        'name' => (string) $name,
                        'version' => (string) $constraint,
                        'constraint' => (string) $constraint,
                        'scope' => $scope,
                        'isDirect' => true,
                        'type' => 'library',
                        'licenses' => ['Tidak tercantum'],
                        'description' => '',
                        'releasedAt' => null,
                        'homepage' => null,
                    ];
                }
            }
        }

        usort($packages, static function (array $a, array $b): int {
            if ($a['isDirect'] !== $b['isDirect']) {
                return $a['isDirect'] ? -1 : 1;
            }
            if ($a['scope'] !== $b['scope']) {
                return $a['scope'] === 'production' ? -1 : 1;
            }

            return strcmp($a['name'], $b['name']);
        });

        return [
            'lockExists' => $lockExists,
            'lockUpdatedAt' => $lockUpdatedAt,
            'contentHash' => is_string($composerLock['content-hash'] ?? null) ? substr($composerLock['content-hash'], 0, 12) : null,
            'rootLicense' => $rootLicense,
            'packages' => $packages,
        ];
    }

    /**
     * @return array{
     *     lockExists: bool,
     *     lockUpdatedAt: string|null,
     *     lockVersion: int|null,
     *     packages: array<int, array{
     *         name: string,
     *         version: string,
     *         constraint: string|null,
     *         scope: string,
     *         isDirect: bool,
     *         licenses: array<int, string>,
     *         resolved: string|null,
     *     }>
     * }
     */
    private function readNpmDependencies(): array
    {
        $packageJsonPath = base_path('package.json');
        $packageLockPath = base_path('package-lock.json');

        $packageJson = $this->readJsonFile($packageJsonPath);
        $packageLock = $this->readJsonFile($packageLockPath);

        $directDeps = is_array($packageJson['dependencies'] ?? null) ? $packageJson['dependencies'] : [];
        $directDevDeps = is_array($packageJson['devDependencies'] ?? null) ? $packageJson['devDependencies'] : [];

        $packages = [];
        $lockExists = $packageLock !== null;
        $lockUpdatedAt = null;

        if (is_file($packageLockPath)) {
            $mtime = filemtime($packageLockPath);
            if ($mtime !== false) {
                $lockUpdatedAt = Carbon::createFromTimestamp($mtime)->format('d/m/Y H:i:s');
            }
        }

        if ($lockExists && is_array($packageLock['packages'] ?? null)) {
            foreach ($packageLock['packages'] as $path => $meta) {
                if (! is_string($path) || $path === '' || ! is_array($meta)) {
                    continue;
                }

                // Ambil nama paket dari segmen terakhir node_modules/
                $parts = explode('node_modules/', $path);
                $name = end($parts);
                if (! is_string($name) || $name === '') {
                    continue;
                }

                $isDirect = array_key_exists($name, $directDeps) || array_key_exists($name, $directDevDeps);
                $constraint = $directDeps[$name] ?? $directDevDeps[$name] ?? null;
                $isDev = (bool) ($meta['dev'] ?? false);
                $rawLicense = $meta['license'] ?? null;
                $licenses = is_string($rawLicense) && $rawLicense !== ''
                    ? [$rawLicense]
                    : ['Tidak tercantum'];

                $packages[] = [
                    'name' => $name,
                    'version' => (string) ($meta['version'] ?? '-'),
                    'constraint' => is_string($constraint) ? $constraint : null,
                    'scope' => $isDev ? 'dev' : 'production',
                    'isDirect' => $isDirect,
                    'licenses' => $licenses,
                    'resolved' => is_string($meta['resolved'] ?? null) ? $meta['resolved'] : null,
                ];
            }
        } else {
            foreach ([$directDeps => 'production', $directDevDeps => 'dev'] as $items => $scope) {
                foreach ($items as $name => $constraint) {
                    $packages[] = [
                        'name' => (string) $name,
                        'version' => (string) $constraint,
                        'constraint' => (string) $constraint,
                        'scope' => $scope,
                        'isDirect' => true,
                        'licenses' => ['Tidak tercantum'],
                        'resolved' => null,
                    ];
                }
            }
        }

        usort($packages, static function (array $a, array $b): int {
            if ($a['isDirect'] !== $b['isDirect']) {
                return $a['isDirect'] ? -1 : 1;
            }
            if ($a['scope'] !== $b['scope']) {
                return $a['scope'] === 'production' ? -1 : 1;
            }

            return strcmp($a['name'], $b['name']);
        });

        return [
            'lockExists' => $lockExists,
            'lockUpdatedAt' => $lockUpdatedAt,
            'lockVersion' => isset($packageLock['lockfileVersion']) ? (int) $packageLock['lockfileVersion'] : null,
            'packages' => $packages,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function readJsonFile(string $path): ?array
    {
        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return null;
        }

        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @return array<int, array{id: string, title: string, frequency: string, command: string|null, description: string, category: string}>
     */
    private function buildMaintenanceChecklist(): array
    {
        return [
            [
                'id' => 'composer-audit',
                'title' => 'Audit Kerentanan Dependency PHP (Composer)',
                'frequency' => 'Mingguan / Sebelum Rilis',
                'command' => 'composer audit',
                'description' => 'Memeriksa daftar CVE dan security advisory aktif pada seluruh library PHP di composer.lock.',
                'category' => 'Keamanan',
            ],
            [
                'id' => 'npm-audit',
                'title' => 'Audit Kerentanan Dependency Frontend (NPM)',
                'frequency' => 'Mingguan / Sebelum Rilis',
                'command' => 'npm audit',
                'description' => 'Memeriksa kerentanan paket JavaScript/CSS yang digunakan pada proses build frontend.',
                'category' => 'Keamanan',
            ],
            [
                'id' => 'outdated-review',
                'title' => 'Evaluasi Pembaruan Versi Library',
                'frequency' => 'Bulanan',
                'command' => 'composer outdated --direct && npm outdated',
                'description' => 'Mengidentifikasi dependency utama yang tertinggal patch atau minor release tanpa memutus kompatibilitas.',
                'category' => 'Pemeliharaan',
            ],
            [
                'id' => 'patch-critical',
                'title' => 'SLA Patch Kerentanan Kritis / Tinggi',
                'frequency' => 'Sesuai Temuan Advisory',
                'command' => null,
                'description' => 'Kerentanan dengan tingkat Critical/High diprioritaskan untuk diperbarui di staging, diuji regresi, lalu dirilis segera.',
                'category' => 'Kepatuhan',
            ],
            [
                'id' => 'regression-test',
                'title' => 'Uji Regresi & Verifikasi Build Sebelum Production',
                'frequency' => 'Setiap Pembaruan Dependency',
                'command' => 'npm run build && npm run typecheck',
                'description' => 'Pastikan perubahan composer.lock atau package-lock.json melewati pengujian fitur terkait sebelum deploy.',
                'category' => 'Kualitas',
            ],
            [
                'id' => 'sbom-archive',
                'title' => 'Arsip & Ekspor Dokumen SBOM',
                'frequency' => 'Setiap Rilis / Audit Vendor',
                'command' => null,
                'description' => 'Simpan ekspor JSON/CSV SBOM bersama catatan rilis untuk kebutuhan audit keamanan informasi dan kepatuhan faskes.',
                'category' => 'Kepatuhan',
            ],
        ];
    }
}
