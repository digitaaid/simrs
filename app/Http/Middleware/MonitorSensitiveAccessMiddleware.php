<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\SecurityMonitorService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MonitorSensitiveAccessMiddleware
{
    /**
     * Prefix path modul penting & sensitif (ERM, pasien, farmasi, kasir/keuangan,
     * penunjang, kepegawaian/absensi, bridging, klaim, admin, dan log).
     */
    private const SENSITIVE_PREFIXES = [
        // Pasien & ERM / Klinis
        'pasien',
        'kunjungan-pasien',
        'label-pasien',
        'upload-berkas',
        'erm',
        'rajal',
        'ranap',
        'igd',
        'rekammedis',
        'rilt',
        // Farmasi
        'farmasi',
        'apotek',
        'kemoterapi',
        'obat',
        // Kasir & Keuangan
        'kasir',
        'keuangan',
        // Penunjang
        'laboratorium',
        'radiologi',
        'penunjang-lainnya',
        'penunjang',
        // Kepegawaian & Absensi
        'pegawai',
        'absensi-proses',
        'absensi-masuk',
        'absensi-pulang',
        'laporan-absensi',
        'shift-absensi',
        'shift-pegawai',
        'lokasi-absensi',
        // Bridging & Klaim
        'satusehat',
        'bpjs',
        'vclaim',
        'casemix',
        'eklaim',
        'inacbg',
        // Admin, User & Log
        'user',
        'role',
        'pengaturan-aplikasi',
        'pengaturan-spatie',
        'ip-allowlist',
        'backup',
        'monitoring',
        'pengetesan',
        'log-aktifitas',
        'log-viewer',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $path = ltrim($request->path(), '/');
            foreach (self::SENSITIVE_PREFIXES as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                    SecurityMonitorService::recordSensitiveAccess($request);
                    break;
                }
            }
        }

        return $next($request);
    }
}
