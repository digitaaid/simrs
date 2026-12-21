<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;

class UiMode
{
    public const MODE_LIVEWIRE = 'livewire';

    public const MODE_RILT = 'rilt';

    public const SESSION_KEY = 'ui_mode';

    public static function current(Request $request): string
    {
        if (! $request->hasSession()) {
            return self::MODE_LIVEWIRE;
        }

        $mode = $request->session()->get(self::SESSION_KEY, self::MODE_LIVEWIRE);

        return in_array($mode, [self::MODE_LIVEWIRE, self::MODE_RILT], true)
            ? $mode
            : self::MODE_LIVEWIRE;
    }

    public static function isValid(string $mode): bool
    {
        return in_array($mode, [self::MODE_LIVEWIRE, self::MODE_RILT], true);
    }

    /**
     * Daftar path Livewire yang sudah memiliki padanan halaman RILT aktif.
     * Tambahkan mapping di sini saat modul baru selesai dimigrasi ke RILT.
     *
     * @return array<string, string>
     */
    public static function migratedRoutes(): array
    {
        return [
            'rilt' => '/rilt',
            'rilt/check' => '/rilt/check',
            'rajal/pendaftaran' => '/rilt/rajal/pendaftaran',
            'rajal/keperawatan' => '/rilt/rajal/keperawatan',
            'rajal/pemakaian-bmhp' => '/rilt/rajal/pemakaian-bmhp',
            'rajal/pemeriksaan' => '/rilt/rajal/pemeriksaan',
            'unit' => '/rilt/unit',
            'rajal/pendaftaran/jadwaldokter' => '/rilt/rajal/pendaftaran/jadwaldokter',
            'wilayah-indonesia' => '/rilt/wilayah-indonesia',
            'laboratorium' => '/rilt/laboratorium',
            'radiologi' => '/rilt/radiologi',
            'penunjang-lainnya' => '/rilt/penunjang-lainnya',
            'upload-berkas' => '/rilt/upload-berkas',
            'kemoterapi' => '/rilt/kemoterapi',
            'monitoring-rajal' => '/rilt/monitoring-rajal',
            'diagnosa' => '/rilt/diagnosa',
            'bank-darah' => '/rilt/bank-darah',
            'lembur-index' => '/rilt/lembur-index',
            'lokasi-pegawai' => '/rilt/lokasi-pegawai',
            'lokasi-index' => '/rilt/lokasi-index',
        ];
    }

    public static function resolveTargetUrl(string $targetMode, ?string $currentPath = null): string
    {
        $normalized = self::normalizePath($currentPath);

        if ($targetMode === self::MODE_RILT) {
            if ($normalized === '' || $normalized === 'home') {
                return '/rilt';
            }

            if ($normalized === 'rilt' || str_starts_with($normalized, 'rilt/')) {
                return '/'.$normalized;
            }

            $migrated = self::migratedRoutes();
            if (isset($migrated[$normalized])) {
                return $migrated[$normalized];
            }

            return '/rilt/'.$normalized;
        }

        // Target: MODE_LIVEWIRE
        if ($normalized === '' || $normalized === 'rilt' || $normalized === 'rilt/check') {
            return '/home';
        }

        if (str_starts_with($normalized, 'rilt/')) {
            $stripped = substr($normalized, strlen('rilt/'));

            return $stripped !== '' ? '/'.$stripped : '/home';
        }

        return '/'.$normalized;
    }

    public static function normalizePath(?string $path): string
    {
        if ($path === null) {
            return '';
        }

        $parsed = parse_url(trim($path), PHP_URL_PATH);
        $clean = is_string($parsed) ? $parsed : trim($path);

        return trim($clean, '/');
    }
}
