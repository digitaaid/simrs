<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BpjsTimestamp
{
    public const CACHE_KEY = 'bpjs_clock_offset_seconds';

    /**
     * Dapatkan Unix timestamp (detik) yang tersinkronisasi dengan jam server BPJS.
     *
     * Jika offset belum ada di cache dan $probeUrl tersedia, lakukan probe HEAD
     * ringan sekali untuk mendeteksi selisih jam OS server terhadap header Date BPJS.
     */
    public static function nowTimestamp(?string $probeUrl = null): int
    {
        $offset = Cache::get(self::CACHE_KEY);

        if ($offset === null && $probeUrl !== null && trim($probeUrl) !== '') {
            $offset = self::probeOffset($probeUrl);
        }

        return time() + (int) ($offset ?? 0);
    }

    /**
     * Perbarui cache offset jam dari header HTTP Date pada respons BPJS.
     */
    public static function syncFromResponse(?Response $response): void
    {
        if (!$response) {
            return;
        }

        $dateHeader = $response->header('Date');
        if (!is_string($dateHeader) || trim($dateHeader) === '') {
            return;
        }

        $serverTime = strtotime($dateHeader);
        if ($serverTime === false) {
            return;
        }

        $diff = $serverTime - time();
        $newOffset = abs($diff) > 15 ? $diff : 0;
        $currentOffset = Cache::get(self::CACHE_KEY);

        if ($currentOffset === null || abs($newOffset - (int) $currentOffset) > 15) {
            Cache::put(self::CACHE_KEY, $newOffset, now()->addHours(6));
        }
    }

    /**
     * Probe ringan ke endpoint BPJS untuk mengukur selisih jam server.
     */
    protected static function probeOffset(string $probeUrl): int
    {
        try {
            $response = Http::timeout(3)->head($probeUrl);
            $dateHeader = $response->header('Date');

            if (is_string($dateHeader) && trim($dateHeader) !== '') {
                $serverTime = strtotime($dateHeader);
                if ($serverTime !== false) {
                    $diff = $serverTime - time();
                    $offset = abs($diff) > 15 ? $diff : 0;
                    Cache::put(self::CACHE_KEY, $offset, now()->addHours(6));

                    return $offset;
                }
            }
        } catch (\Throwable) {
            // Abaikan kegagalan probe; fallback ke waktu lokal sementara.
        }

        return 0;
    }
}
