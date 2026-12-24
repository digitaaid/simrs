<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class DataMasker
{
    /**
     * Hanya pengguna dengan permission `admin` yang dapat melihat PII asli di UI.
     */
    public static function canViewUnmasked(?Authenticatable $user = null): bool
    {
        $user ??= Auth::user();

        if ($user === null || ! method_exists($user, 'hasPermissionTo')) {
            return false;
        }

        try {
            return (bool) $user->hasPermissionTo('admin');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * Samarkan identifier numerik/alfanumerik dengan mempertahankan prefix dan suffix.
     * Contoh: 3209020905980007 -> 320**********007.
     */
    public static function maskIdentifier(
        ?string $value,
        int $prefix = 3,
        int $suffix = 3,
        ?Authenticatable $user = null,
    ): string {
        if ($value === null) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        if (self::canViewUnmasked($user)) {
            return $trimmed;
        }

        $length = mb_strlen($trimmed);

        if ($length <= 2) {
            return str_repeat('*', $length);
        }

        if ($length <= $prefix + $suffix) {
            return mb_substr($trimmed, 0, 1)
                .str_repeat('*', $length - 2)
                .mb_substr($trimmed, -1);
        }

        $maskedLength = $length - $prefix - $suffix;

        return mb_substr($trimmed, 0, $prefix)
            .str_repeat('*', $maskedLength)
            .mb_substr($trimmed, -$suffix);
    }

    public static function nik(?string $value, ?Authenticatable $user = null): string
    {
        return self::maskIdentifier($value, 3, 3, $user);
    }

    /**
     * Selalu samarkan NIK tanpa memandang permission (untuk tampilan default UI yang dapat diklik/reveal).
     */
    public static function nikMasked(?string $value, int $prefix = 3, int $suffix = 3): string
    {
        if ($value === null) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        $length = mb_strlen($trimmed);

        if ($length <= 2) {
            return str_repeat('*', $length);
        }

        if ($length <= $prefix + $suffix) {
            return mb_substr($trimmed, 0, 1)
                .str_repeat('*', $length - 2)
                .mb_substr($trimmed, -1);
        }

        $maskedLength = $length - $prefix - $suffix;

        return mb_substr($trimmed, 0, $prefix)
            .str_repeat('*', $maskedLength)
            .mb_substr($trimmed, -$suffix);
    }

    public static function bpjs(?string $value, ?Authenticatable $user = null): string
    {
        return self::maskIdentifier($value, 3, 3, $user);
    }

    public static function phone(?string $value, ?Authenticatable $user = null): string
    {
        return self::maskIdentifier($value, 3, 3, $user);
    }

    public static function email(?string $value, ?Authenticatable $user = null): string
    {
        if ($value === null) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        if (self::canViewUnmasked($user)) {
            return $trimmed;
        }

        $parts = explode('@', $trimmed, 2);
        if (count($parts) !== 2) {
            return self::maskIdentifier($trimmed, 2, 1, $user);
        }

        [$local, $domain] = $parts;
        $localLength = mb_strlen($local);
        $maskedLocal = $localLength <= 2
            ? str_repeat('*', $localLength)
            : mb_substr($local, 0, 2).str_repeat('*', $localLength - 2);

        return "{$maskedLocal}@{$domain}";
    }
}
