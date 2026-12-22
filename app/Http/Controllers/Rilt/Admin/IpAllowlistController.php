<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\IpUtils;

class IpAllowlistController extends Controller
{
    public function index(Request $request): Response
    {
        $clientIp = (string) $request->ip();
        $globalEnabled = (bool) config('security.ip_allowlist.enabled', false);
        $globalIps = array_values(array_filter(array_map('strval', (array) config('security.ip_allowlist.allowed_ips', []))));
        $adminEnabled = (bool) config('security.ip_allowlist.admin_enabled', false);
        $adminIps = array_values(array_filter(array_map('strval', (array) config('security.ip_allowlist.admin_allowed_ips', []))));

        $entries = [];
        $nextId = 1;

        foreach ($globalIps as $ip) {
            $entries[] = [
                'id' => $nextId++,
                'ip_or_cidr' => $ip,
                'scope' => 'global',
                'label' => $this->guessLabel($ip, 'global'),
                'is_active' => true,
                'source' => 'env',
                'is_current_ip' => $this->matchesIp($clientIp, $ip),
            ];
        }

        foreach ($adminIps as $ip) {
            $entries[] = [
                'id' => $nextId++,
                'ip_or_cidr' => $ip,
                'scope' => 'admin',
                'label' => $this->guessLabel($ip, 'admin'),
                'is_active' => true,
                'source' => 'env',
                'is_current_ip' => $this->matchesIp($clientIp, $ip),
            ];
        }

        $blockedLogs = [];
        $blockedTotal = 0;

        try {
            $blockedQuery = ActivityLog::with('causer')
                ->where('log_name', 'Security Alert - IP Diblokir')
                ->orderByDesc('created_at');

            $blockedTotal = (clone $blockedQuery)->count();
            $blockedLogs = $blockedQuery
                ->limit(15)
                ->get()
                ->map(static fn (ActivityLog $log): array => [
                    'id' => $log->id,
                    'created_at' => $log->created_at?->format('d/m/Y H:i:s'),
                    'created_human' => $log->created_at?->diffForHumans(),
                    'ip_address' => $log->ip_address,
                    'causer' => $log->causer?->name ?? 'Anonim',
                    'description' => $log->description,
                ])
                ->all();
        } catch (\Throwable) {
            $blockedLogs = [];
            $blockedTotal = 0;
        }

        return Inertia::render('admin/IpAllowlistIndex', [
            'previewMode' => true,
            'clientIp' => $clientIp,
            'config' => [
                'globalEnabled' => $globalEnabled,
                'adminEnabled' => $adminEnabled,
                'globalAllowedCurrentIp' => $globalIps === [] || IpUtils::checkIp($clientIp, $globalIps),
                'adminAllowedCurrentIp' => $adminIps === [] || IpUtils::checkIp($clientIp, $adminIps),
                'emptyBehavior' => 'allow_all',
            ],
            'entries' => $entries,
            'blockedLogs' => $blockedLogs,
            'blockedTotal' => $blockedTotal,
            'securityChecks' => $this->buildSecurityChecks(),
            'networkInventory' => $this->buildNetworkInventory(),
        ]);
    }

    /**
     * @return array<int, array{key: string, label: string, value: string, status: string, note: string}>
     */
    private function buildSecurityChecks(): array
    {
        $appEnv = (string) config('app.env', 'production');
        $appDebug = (bool) config('app.debug', false);
        $appUrl = (string) config('app.url', '');
        $usesHttps = str_starts_with(strtolower($appUrl), 'https://');
        $secureCookie = (bool) config('session.secure', false);
        $httpOnlyCookie = (bool) config('session.http_only', true);
        $sameSite = strtolower((string) config('session.same_site', 'lax'));

        return [
            [
                'key' => 'app_env',
                'label' => 'Environment Aplikasi (APP_ENV)',
                'value' => $appEnv,
                'status' => $appEnv === 'production' ? 'ok' : 'info',
                'note' => $appEnv === 'production'
                    ? 'Berjalan pada mode production.'
                    : 'Non-production terdeteksi; pastikan server live menggunakan production.',
            ],
            [
                'key' => 'app_debug',
                'label' => 'Mode Debug (APP_DEBUG)',
                'value' => $appDebug ? 'Aktif (true)' : 'Nonaktif (false)',
                'status' => $appDebug ? 'warning' : 'ok',
                'note' => $appDebug
                    ? 'Matikan APP_DEBUG di production agar detail error/stack trace tidak terekspos.'
                    : 'Aman: detail error tidak ditampilkan ke pengguna.',
            ],
            [
                'key' => 'app_url_https',
                'label' => 'Protokol APP_URL',
                'value' => $usesHttps ? 'HTTPS' : 'HTTP',
                'status' => $usesHttps ? 'ok' : 'warning',
                'note' => $usesHttps
                    ? 'URL aplikasi menggunakan protokol terenkripsi HTTPS.'
                    : 'Gunakan HTTPS (TLS) pada production untuk melindungi data pasien & sesi.',
            ],
            [
                'key' => 'session_secure',
                'label' => 'Cookie Sesi Aman (SESSION_SECURE_COOKIE)',
                'value' => $secureCookie ? 'Aktif (true)' : 'Nonaktif (false)',
                'status' => $secureCookie ? 'ok' : 'warning',
                'note' => $secureCookie
                    ? 'Cookie sesi hanya dikirim melalui koneksi HTTPS.'
                    : 'Aktifkan saat aplikasi sudah berjalan penuh di HTTPS.',
            ],
            [
                'key' => 'session_http_only',
                'label' => 'Cookie HttpOnly',
                'value' => $httpOnlyCookie ? 'Aktif (true)' : 'Nonaktif (false)',
                'status' => $httpOnlyCookie ? 'ok' : 'warning',
                'note' => $httpOnlyCookie
                    ? 'Cookie sesi tidak dapat dibaca melalui JavaScript.'
                    : 'Sebaiknya diaktifkan untuk mencegah pencurian sesi lewat XSS.',
            ],
            [
                'key' => 'session_same_site',
                'label' => 'Atribut SameSite Cookie',
                'value' => $sameSite,
                'status' => in_array($sameSite, ['lax', 'strict'], true) ? 'ok' : 'warning',
                'note' => in_array($sameSite, ['lax', 'strict'], true)
                    ? 'Membantu melindungi aplikasi dari serangan CSRF lintas situs.'
                    : 'Pertimbangkan menggunakan lax atau strict kecuali ada kebutuhan khusus.',
            ],
        ];
    }

    /**
     * @return array<int, array{id: string, direction: string, service: string, protocol: string, endpoint: string, exposure: string, justification: string, status: string}>
     */
    private function buildNetworkInventory(): array
    {
        $items = [
            [
                'id' => 'web-https',
                'direction' => 'inbound',
                'service' => 'Web Server SIMRS (Reverse Proxy)',
                'protocol' => 'HTTPS (TCP/TLS)',
                'endpoint' => 'Port 443',
                'exposure' => 'Terbatas IP Allowlist / Jaringan Faskes',
                'justification' => 'Akses utama staf faskes ke antarmuka web SIMRS dan endpoint internal secara terenkripsi.',
                'status' => 'wajib',
            ],
            [
                'id' => 'web-http',
                'direction' => 'inbound',
                'service' => 'Redirect HTTP ke HTTPS',
                'protocol' => 'HTTP (TCP)',
                'endpoint' => 'Port 80',
                'exposure' => 'Opsional (hanya redirect 301 ke 443)',
                'justification' => 'Hanya dipakai untuk mengalihkan akses HTTP ke HTTPS; tidak melayani data pasien langsung.',
                'status' => 'opsional',
            ],
            [
                'id' => 'ssh-admin',
                'direction' => 'inbound',
                'service' => 'Administrasi Server (SSH)',
                'protocol' => 'SSH (TCP)',
                'endpoint' => 'Port 22 / kustom',
                'exposure' => 'Wajib dibatasi IP Admin / VPN (di OS Firewall)',
                'justification' => 'Akses pemeliharaan server oleh tim IT. Tidak boleh terbuka ke seluruh internet.',
                'status' => 'terbatas',
            ],
        ];

        $dbDriver = (string) config('database.default', 'mysql');
        $dbConfig = (array) config("database.connections.{$dbDriver}", []);
        $dbHost = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $dbPort = (string) ($dbConfig['port'] ?? ($dbDriver === 'pgsql' ? '5432' : '3306'));
        $dbLocal = in_array($dbHost, ['127.0.0.1', 'localhost', '::1'], true);
        $items[] = [
            'id' => 'database',
            'direction' => 'internal',
            'service' => 'Database Utama ('.strtoupper($dbDriver).')',
            'protocol' => 'TCP',
            'endpoint' => "Port {$dbPort}".($dbLocal ? ' (localhost)' : ' (internal)'),
            'exposure' => $dbLocal ? 'Lokal (127.0.0.1)' : 'Jaringan Privat / VLAN DB',
            'justification' => 'Penyimpanan data operasional SIMRS. Port tidak boleh dibuka ke publik.',
            'status' => $dbLocal ? 'ok' : 'periksa',
        ];

        $usesRedis = config('cache.default') === 'redis'
            || config('session.driver') === 'redis'
            || config('queue.default') === 'redis';
        if ($usesRedis) {
            $redisPort = (string) config('database.redis.default.port', '6379');
            $redisHost = (string) config('database.redis.default.host', '127.0.0.1');
            $redisLocal = in_array($redisHost, ['127.0.0.1', 'localhost', '::1'], true);
            $items[] = [
                'id' => 'redis',
                'direction' => 'internal',
                'service' => 'Redis (Cache / Session / Queue)',
                'protocol' => 'TCP',
                'endpoint' => "Port {$redisPort}".($redisLocal ? ' (localhost)' : ' (internal)'),
                'exposure' => $redisLocal ? 'Lokal (127.0.0.1)' : 'Jaringan Privat',
                'justification' => 'Mempercepat cache, sesi, atau antrean job. Wajib tertutup dari jaringan publik.',
                'status' => $redisLocal ? 'ok' : 'periksa',
            ];
        }

        $mailer = (string) config('mail.default', 'log');
        if ($mailer === 'smtp') {
            $mailHost = (string) config('mail.mailers.smtp.host', '');
            $mailPort = (string) config('mail.mailers.smtp.port', '587');
            $mailEnc = strtoupper((string) (config('mail.mailers.smtp.encryption') ?: 'none'));
            $items[] = [
                'id' => 'mail-smtp',
                'direction' => 'outbound',
                'service' => 'Email / Notifikasi (SMTP)',
                'protocol' => "SMTP / {$mailEnc} (TCP)",
                'endpoint' => ($mailHost !== '' ? $mailHost : 'belum dikonfigurasi').":{$mailPort}",
                'exposure' => 'Outbound saja',
                'justification' => 'Pengiriman notifikasi sistem atau verifikasi akun.',
                'status' => $mailHost !== '' ? 'aktif' : 'nonaktif',
            ];
        }

        $bpjsUrl = (string) config('bpjs.aplicares_base_url', '');
        $items[] = $this->externalServiceItem(
            id: 'bpjs-aplicares',
            service: 'Bridging BPJS Kesehatan (Aplicares / VClaim)',
            url: $bpjsUrl,
            justification: 'Integrasi klaim, SEP, antrean, dan ketersediaan kamar dengan server BPJS.',
        );

        $satusehatUrl = (string) (config('security.satusehat.base_url') ?: config('security.satusehat.auth_url', ''));
        $items[] = $this->externalServiceItem(
            id: 'satusehat',
            service: 'Bridging SATUSEHAT Kemenkes',
            url: $satusehatUrl,
            justification: 'Pengiriman resume medis dan sumber daya FHIR ke platform SATUSEHAT.',
        );

        return $items;
    }

    /**
     * @return array{id: string, direction: string, service: string, protocol: string, endpoint: string, exposure: string, justification: string, status: string}
     */
    private function externalServiceItem(string $id, string $service, string $url, string $justification): array
    {
        if (trim($url) === '') {
            return [
                'id' => $id,
                'direction' => 'outbound',
                'service' => $service,
                'protocol' => 'HTTPS (TCP/TLS)',
                'endpoint' => 'Belum dikonfigurasi',
                'exposure' => 'Outbound saja',
                'justification' => $justification,
                'status' => 'nonaktif',
            ];
        }

        $parts = parse_url($url);
        $scheme = strtoupper((string) ($parts['scheme'] ?? 'https'));
        $host = (string) ($parts['host'] ?? 'tidak valid');
        $port = isset($parts['port']) ? (string) $parts['port'] : ($scheme === 'HTTPS' ? '443' : '80');

        return [
            'id' => $id,
            'direction' => 'outbound',
            'service' => $service,
            'protocol' => "{$scheme} (TCP".($scheme === 'HTTPS' ? '/TLS' : '').')',
            'endpoint' => "{$host}:{$port}",
            'exposure' => 'Outbound saja',
            'justification' => $justification,
            'status' => $scheme === 'HTTPS' ? 'aktif' : 'periksa',
        ];
    }

    private function matchesIp(string $clientIp, string $rule): bool
    {
        try {
            return IpUtils::checkIp($clientIp, $rule);
        } catch (\Throwable) {
            return false;
        }
    }

    private function guessLabel(string $ip, string $scope): string
    {
        if (in_array($ip, ['127.0.0.1', '::1'], true)) {
            return 'Localhost / Server Lokal';
        }

        if (str_contains($ip, '/')) {
            return $scope === 'admin' ? 'Subnet Jaringan Admin' : 'Subnet Jaringan Faskes';
        }

        return $scope === 'admin' ? 'IP Akses Admin (.env)' : 'IP Akses Global (.env)';
    }
}
