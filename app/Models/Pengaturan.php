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
}
