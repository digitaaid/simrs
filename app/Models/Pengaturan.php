<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $nama_panjang
 * @property string|null $ip_public
 * @property string|null $logo_icon
 * @property string|null $auth_img
 * @property string|null $anjungan_color
 * @property string|null $anjungan_qr
 * @property string|null $anjungan_img_info
 * @property string|null $logo_karcis
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Pengaturan extends Model
{
    use HasFactory;

    public const IMAGE_DISK = 'public';
    public const IMAGE_DIRECTORY = 'pengaturan';

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('pengaturan_aplikasi_boot'));
        static::deleted(fn () => Cache::forget('pengaturan_aplikasi_boot'));
    }

    public static function resolveImagePath(?string $filename, ?string $default = null): ?string
    {
        if (! $filename) {
            return $default;
        }

        $storagePath = self::IMAGE_DIRECTORY . '/' . $filename;
        if (Storage::disk(self::IMAGE_DISK)->exists($storagePath)) {
            return 'storage/' . $storagePath;
        }

        if (file_exists(public_path($storagePath))) {
            return $storagePath;
        }

        return $default;
    }

    public static function resolveImageUrl(?string $filename, ?string $default = null): ?string
    {
        $path = self::resolveImagePath($filename, $default);

        return $path ? asset($path) : null;
    }

    public static function resolveLogoKarcisPath(): string
    {
        $relativePath = config('adminlte.logo_karcis', 'vendor/adminlte/dist/img/AdminLTELogo.png');

        if (is_string($relativePath) && $relativePath !== '') {
            if (str_starts_with($relativePath, 'storage/')) {
                $diskPath = substr($relativePath, strlen('storage/'));
                if (Storage::disk(self::IMAGE_DISK)->exists($diskPath)) {
                    $fullPath = Storage::disk(self::IMAGE_DISK)->path($diskPath);

                    return realpath($fullPath) ?: $fullPath;
                }
            }

            $publicPath = public_path($relativePath);
            if (file_exists($publicPath)) {
                return realpath($publicPath) ?: $publicPath;
            }
        }

        $fallback = public_path('kitasehat/logokitasehat.png');
        if (file_exists($fallback)) {
            return realpath($fallback) ?: $fallback;
        }

        return public_path('vendor/adminlte/dist/img/AdminLTELogo.png');
    }

    protected static ?string $cachedLogoBpjsSrc = null;

    public static function resolveLogoBpjsSrc(): string
    {
        if (self::$cachedLogoBpjsSrc !== null) {
            return self::$cachedLogoBpjsSrc;
        }

        $candidates = [
            public_path('img/logo_bpjs_panjang.png'),
            base_path('public/img/logo_bpjs_panjang.png'),
        ];

        $filePath = null;
        foreach ($candidates as $candidate) {
            if ($candidate && file_exists($candidate)) {
                $filePath = realpath($candidate) ?: $candidate;
                break;
            }
        }

        if (! $filePath) {
            return '';
        }

        $buildDataUri = static function () use ($filePath): string {
            if (function_exists('imagecreatefrompng') && function_exists('imagepng')) {
                $src = @imagecreatefrompng($filePath);
                if ($src !== false) {
                    $width = imagesx($src);
                    $height = imagesy($src);
                    $targetHeight = min($height, 100);
                    $targetWidth = max(1, (int) round($width * ($targetHeight / max(1, $height))));

                    $dst = imagecreatetruecolor($targetWidth, $targetHeight);
                    if ($dst !== false) {
                        $white = imagecolorallocate($dst, 255, 255, 255);
                        imagefill($dst, 0, 0, $white);
                        imagealphablending($dst, true);
                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

                        ob_start();
                        imagepng($dst);
                        $pngBytes = ob_get_clean();

                        imagedestroy($dst);
                        imagedestroy($src);

                        if (is_string($pngBytes) && $pngBytes !== '') {
                            return 'data:image/png;base64,' . base64_encode($pngBytes);
                        }
                    } else {
                        imagedestroy($src);
                    }
                }
            }

            $raw = @file_get_contents($filePath);

            return is_string($raw) && $raw !== ''
                ? 'data:image/png;base64,' . base64_encode($raw)
                : '';
        };

        try {
            $mtime = @filemtime($filePath) ?: 0;
            self::$cachedLogoBpjsSrc = Cache::remember('pdf_logo_bpjs_data_uri_' . $mtime, 86400, $buildDataUri);
        } catch (\Throwable $th) {
            self::$cachedLogoBpjsSrc = $buildDataUri();
        }

        return self::$cachedLogoBpjsSrc;
    }
}
