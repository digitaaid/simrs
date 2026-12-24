<?php

namespace App\Models;

use App\Models\Concerns\LogsSimrsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $nama_panjang
 * @property string|null $badan_hukum
 * @property string|null $kode_faskes
 * @property string|null $no_izin_sarana
 * @property string|null $tagline
 * @property string|null $alamat
 * @property string|null $alamat_baris_2
 * @property string|null $kota
 * @property string|null $telepon
 * @property string|null $whatsapp
 * @property string|null $email
 * @property string|null $website
 * @property string|null $kop_baris_kontak
 * @property bool $landing_page_aktif
 * @property string|null $ip_public
 * @property string|null $logo_icon
 * @property string|null $auth_img
 * @property string|null $anjungan_color
 * @property string|null $anjungan_qr
 * @property string|null $anjungan_img_info
 * @property string|null $logo_karcis
 * @property string|null $logo_kop
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Pengaturan extends Model
{
    use HasFactory;
    use LogsSimrsActivity;

    public const IMAGE_DISK = 'public';

    public const IMAGE_DIRECTORY = 'pengaturan';

    public const CACHE_KEY_BOOT = 'pengaturan_aplikasi_boot';

    public const CACHE_KEY_CURRENT = 'pengaturan_aplikasi_current';

    protected $guarded = ['id'];

    protected $casts = [
        'landing_page_aktif' => 'boolean',
    ];

    protected static ?self $resolvedCurrent = null;

    protected static function booted(): void
    {
        static::saved(static function (): void {
            static::clearCache();
        });

        static::deleted(static function (): void {
            static::clearCache();
        });
    }

    public static function clearCache(): void
    {
        self::$resolvedCurrent = null;
        Cache::forget(self::CACHE_KEY_BOOT);
        Cache::forget(self::CACHE_KEY_CURRENT);
    }

    public static function current(): self
    {
        if (self::$resolvedCurrent !== null) {
            return self::$resolvedCurrent;
        }

        try {
            $record = Cache::remember(self::CACHE_KEY_CURRENT, 3600, static fn () => static::first());
            if ($record instanceof self) {
                return self::$resolvedCurrent = $record;
            }
        } catch (\Throwable $th) {
            // Fallback gracefully before migration or if database is unavailable
        }

        return self::$resolvedCurrent = new self([
            'nama' => config('app.name', 'SIMRS'),
            'nama_panjang' => config('app.name_long', config('app.name', 'SIMRS')),
            'tagline' => 'Layanan Pendaftaran Terpadu',
            'anjungan_color' => 'green',
            'landing_page_aktif' => true,
        ]);
    }

    public function isLandingPageAktif(): bool
    {
        return (bool) ($this->landing_page_aktif ?? true);
    }

    public function namaSingkat(): string
    {
        $nama = trim((string) ($this->nama ?? ''));

        return $nama !== '' ? $nama : (string) config('app.name', 'SIMRS');
    }

    public function namaPanjang(): string
    {
        $namaPanjang = trim((string) ($this->nama_panjang ?? ''));
        if ($namaPanjang !== '') {
            return $namaPanjang;
        }

        $nama = trim((string) ($this->nama ?? ''));
        if ($nama !== '') {
            return $nama;
        }

        return (string) config('app.name_long', $this->namaSingkat());
    }

    public function namaKop(): string
    {
        return strtoupper($this->namaPanjang());
    }

    public function taglineText(): string
    {
        $tagline = trim((string) ($this->tagline ?? ''));

        return $tagline !== '' ? $tagline : 'Layanan Pendaftaran Terpadu';
    }

    /**
     * Preset palet warna tema anjungan & display antrian yang ramah pengguna.
     *
     * @return array<string, array<string, string>>
     */
    public static function anjunganColorPresets(): array
    {
        return [
            'green' => [
                'label' => 'Hijau Emerald (Default)',
                'primary_dark' => '#047857',
                'primary' => '#059669',
                'mid' => '#0d9488',
                'accent' => '#0284c7',
                'accent_dark' => '#0369a1',
                'accent_light' => '#0ea5e9',
                'bg_start' => '#e0f2fe',
                'bg_end' => '#f0fdf4',
                'soft' => '#ecfdf5',
                'accent_soft' => '#e0f2fe',
                'border' => '#bbf7d0',
                'border_accent' => '#bae6fd',
                'shadow_rgb' => '4, 120, 87',
                'accent_shadow_rgb' => '2, 132, 199',
            ],
            'teal' => [
                'label' => 'Teal Medis',
                'primary_dark' => '#0f766e',
                'primary' => '#0d9488',
                'mid' => '#0891b2',
                'accent' => '#0284c7',
                'accent_dark' => '#0369a1',
                'accent_light' => '#06b6d4',
                'bg_start' => '#cffafe',
                'bg_end' => '#f0fdfa',
                'soft' => '#f0fdfa',
                'accent_soft' => '#ecfeff',
                'border' => '#99f6e4',
                'border_accent' => '#a5f3fc',
                'shadow_rgb' => '15, 118, 110',
                'accent_shadow_rgb' => '8, 145, 178',
            ],
            'blue' => [
                'label' => 'Biru Klinik',
                'primary_dark' => '#1d4ed8',
                'primary' => '#2563eb',
                'mid' => '#0284c7',
                'accent' => '#0ea5e9',
                'accent_dark' => '#0369a1',
                'accent_light' => '#38bdf8',
                'bg_start' => '#dbeafe',
                'bg_end' => '#f0f9ff',
                'soft' => '#eff6ff',
                'accent_soft' => '#e0f2fe',
                'border' => '#bfdbfe',
                'border_accent' => '#bae6fd',
                'shadow_rgb' => '29, 78, 216',
                'accent_shadow_rgb' => '2, 132, 199',
            ],
            'indigo' => [
                'label' => 'Indigo Modern',
                'primary_dark' => '#3730a3',
                'primary' => '#4f46e5',
                'mid' => '#4338ca',
                'accent' => '#2563eb',
                'accent_dark' => '#1d4ed8',
                'accent_light' => '#6366f1',
                'bg_start' => '#e0e7ff',
                'bg_end' => '#eef2ff',
                'soft' => '#eef2ff',
                'accent_soft' => '#dbeafe',
                'border' => '#c7d2fe',
                'border_accent' => '#bfdbfe',
                'shadow_rgb' => '55, 48, 163',
                'accent_shadow_rgb' => '79, 70, 229',
            ],
            'purple' => [
                'label' => 'Ungu Elegan',
                'primary_dark' => '#6b21a8',
                'primary' => '#7e22ce',
                'mid' => '#9333ea',
                'accent' => '#6366f1',
                'accent_dark' => '#4f46e5',
                'accent_light' => '#a855f7',
                'bg_start' => '#f3e8ff',
                'bg_end' => '#eef2ff',
                'soft' => '#faf5ff',
                'accent_soft' => '#eef2ff',
                'border' => '#e9d5ff',
                'border_accent' => '#c7d2fe',
                'shadow_rgb' => '107, 33, 168',
                'accent_shadow_rgb' => '147, 51, 234',
            ],
            'rose' => [
                'label' => 'Merah Rose',
                'primary_dark' => '#be123c',
                'primary' => '#e11d48',
                'mid' => '#db2777',
                'accent' => '#f43f5e',
                'accent_dark' => '#9f1239',
                'accent_light' => '#fb7185',
                'bg_start' => '#ffe4e6',
                'bg_end' => '#fff1f2',
                'soft' => '#fff1f2',
                'accent_soft' => '#fce7f3',
                'border' => '#fecdd3',
                'border_accent' => '#fbcfe8',
                'shadow_rgb' => '190, 18, 60',
                'accent_shadow_rgb' => '225, 29, 72',
            ],
            'amber' => [
                'label' => 'Oranye Hangat',
                'primary_dark' => '#b45309',
                'primary' => '#d97706',
                'mid' => '#ea580c',
                'accent' => '#f59e0b',
                'accent_dark' => '#92400e',
                'accent_light' => '#fbbf24',
                'bg_start' => '#fef3c7',
                'bg_end' => '#fffbeb',
                'soft' => '#fffbeb',
                'accent_soft' => '#ffedd5',
                'border' => '#fde68a',
                'border_accent' => '#fed7aa',
                'shadow_rgb' => '180, 83, 9',
                'accent_shadow_rgb' => '217, 119, 6',
            ],
            'slate' => [
                'label' => 'Abu-abu Profesional',
                'primary_dark' => '#1e293b',
                'primary' => '#334155',
                'mid' => '#475569',
                'accent' => '#0284c7',
                'accent_dark' => '#0369a1',
                'accent_light' => '#0ea5e9',
                'bg_start' => '#e2e8f0',
                'bg_end' => '#f8fafc',
                'soft' => '#f1f5f9',
                'accent_soft' => '#e0f2fe',
                'border' => '#cbd5e1',
                'border_accent' => '#bae6fd',
                'shadow_rgb' => '30, 41, 59',
                'accent_shadow_rgb' => '51, 65, 85',
            ],
        ];
    }

    /**
     * Resolusi palet tema anjungan dari pengaturan `anjungan_color` (preset atau hex).
     *
     * @return array<string, string>
     */
    public function anjunganTheme(): array
    {
        $presets = self::anjunganColorPresets();
        $raw = strtolower(trim((string) ($this->anjungan_color ?: config('adminlte.anjungan_color', 'green'))));

        $aliases = [
            'emerald' => 'green',
            'hijau' => 'green',
            'cyan' => 'teal',
            'tosca' => 'teal',
            'biru' => 'blue',
            'navy' => 'indigo',
            'ungu' => 'purple',
            'violet' => 'purple',
            'red' => 'rose',
            'merah' => 'rose',
            'pink' => 'rose',
            'orange' => 'amber',
            'kuning' => 'amber',
            'yellow' => 'amber',
            'gray' => 'slate',
            'grey' => 'slate',
            'dark' => 'slate',
        ];

        $key = $aliases[$raw] ?? $raw;
        if (isset($presets[$key])) {
            return $presets[$key] + ['key' => $key];
        }

        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $raw, $m)) {
            $hex = $m[1];
            if (strlen($hex) === 3) {
                $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            }
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));

            $mix = static function (int $r1, int $g1, int $b1, int $r2, int $g2, int $b2, float $ratio): string {
                $nr = (int) round($r1 * (1 - $ratio) + $r2 * $ratio);
                $ng = (int) round($g1 * (1 - $ratio) + $g2 * $ratio);
                $nb = (int) round($b1 * (1 - $ratio) + $b2 * $ratio);

                return sprintf('#%02x%02x%02x', max(0, min(255, $nr)), max(0, min(255, $ng)), max(0, min(255, $nb)));
            };

            $primaryDark = $mix($r, $g, $b, 0, 0, 0, 0.25);
            $primary = sprintf('#%02x%02x%02x', $r, $g, $b);
            $mid = $mix($r, $g, $b, 15, 118, 110, 0.22);
            $accent = $mix($r, $g, $b, 255, 255, 255, 0.14);
            $accentDark = $mix($r, $g, $b, 0, 0, 0, 0.32);
            $accentLight = $mix($r, $g, $b, 255, 255, 255, 0.28);

            return [
                'key' => $primary,
                'label' => 'Kustom ('.strtoupper($primary).')',
                'primary_dark' => $primaryDark,
                'primary' => $primary,
                'mid' => $mid,
                'accent' => $accent,
                'accent_dark' => $accentDark,
                'accent_light' => $accentLight,
                'bg_start' => $mix($r, $g, $b, 255, 255, 255, 0.88),
                'bg_end' => $mix($r, $g, $b, 255, 255, 255, 0.93),
                'soft' => $mix($r, $g, $b, 255, 255, 255, 0.91),
                'accent_soft' => $mix($r, $g, $b, 255, 255, 255, 0.87),
                'border' => $mix($r, $g, $b, 255, 255, 255, 0.72),
                'border_accent' => $mix($r, $g, $b, 255, 255, 255, 0.68),
                'shadow_rgb' => "{$r}, {$g}, {$b}",
                'accent_shadow_rgb' => "{$r}, {$g}, {$b}",
            ];
        }

        return $presets['green'] + ['key' => 'green'];
    }

    /**
     * Hasilkan CSS variables Tailwind v4 (--color-teal-50..950) dari tema anjungan aktif
     * agar seluruh komponen RILT mengikuti tema warna Pengaturan Aplikasi.
     *
     * @return array<string, string>
     */
    public function riltCssVariables(): array
    {
        $theme = $this->anjunganTheme();
        $hex = ltrim((string) ($theme['primary'] ?? '#0d9488'), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            $hex = '0d9488';
        }

        $r = (int) hexdec(substr($hex, 0, 2));
        $g = (int) hexdec(substr($hex, 2, 2));
        $b = (int) hexdec(substr($hex, 4, 2));

        $mix = static function (int $r1, int $g1, int $b1, int $r2, int $g2, int $b2, float $ratio): string {
            $nr = (int) round($r1 * (1 - $ratio) + $r2 * $ratio);
            $ng = (int) round($g1 * (1 - $ratio) + $g2 * $ratio);
            $nb = (int) round($b1 * (1 - $ratio) + $b2 * $ratio);

            return sprintf('#%02x%02x%02x', max(0, min(255, $nr)), max(0, min(255, $ng)), max(0, min(255, $nb)));
        };

        $primary = (string) ($theme['primary'] ?? sprintf('#%02x%02x%02x', $r, $g, $b));
        $primaryDark = (string) ($theme['primary_dark'] ?? $mix($r, $g, $b, 0, 0, 0, 0.22));
        $ring = $mix($r, $g, $b, 255, 255, 255, 0.12);
        $soft = (string) ($theme['soft'] ?? $mix($r, $g, $b, 255, 255, 255, 0.93));
        $softBorder = (string) ($theme['border'] ?? $mix($r, $g, $b, 255, 255, 255, 0.72));

        return [
            '--color-teal-50' => $soft,
            '--color-teal-100' => $mix($r, $g, $b, 255, 255, 255, 0.85),
            '--color-teal-200' => $softBorder,
            '--color-teal-300' => $mix($r, $g, $b, 255, 255, 255, 0.52),
            '--color-teal-400' => $mix($r, $g, $b, 255, 255, 255, 0.28),
            '--color-teal-500' => $ring,
            '--color-teal-600' => $primary,
            '--color-teal-700' => $primaryDark,
            '--color-teal-800' => $mix($r, $g, $b, 0, 0, 0, 0.42),
            '--color-teal-900' => $mix($r, $g, $b, 0, 0, 0, 0.58),
            '--color-teal-950' => $mix($r, $g, $b, 0, 0, 0, 0.74),
            '--rilt-brand' => $primary,
            '--rilt-brand-hover' => $primaryDark,
            '--rilt-brand-ring' => $ring,
            '--rilt-brand-soft' => $soft,
            '--rilt-brand-soft-border' => $softBorder,
            '--rilt-brand-soft-text' => $primaryDark,
        ];
    }

    public function alamatBaris1(): string
    {
        return trim((string) ($this->alamat ?? ''));
    }

    public function alamatBaris2(): string
    {
        return trim((string) ($this->alamat_baris_2 ?? ''));
    }

    public function alamatLengkap(): string
    {
        $parts = array_filter([
            $this->alamatBaris1(),
            $this->alamatBaris2(),
        ], static fn (string $value): bool => $value !== '');

        return implode(', ', $parts);
    }

    public function kopAlamatHtml(): string
    {
        $lines = array_filter([
            $this->alamatBaris1(),
            $this->alamatBaris2(),
        ], static fn (string $value): bool => $value !== '');

        return implode('<br>', array_map(static fn (string $line): string => e($line), $lines));
    }

    public function kotaTtd(): string
    {
        $kota = trim((string) ($this->kota ?? ''));

        return $kota !== '' ? $kota : '-';
    }

    public function kodeFaskes(): string
    {
        $kode = trim((string) ($this->kode_faskes ?? ''));

        return $kode !== '' ? $kode : trim((string) config('bpjs.kode_ppk', ''));
    }

    public function kontakKop(): string
    {
        $override = trim((string) ($this->kop_baris_kontak ?? ''));
        if ($override !== '') {
            return $override;
        }

        $parts = [];
        $website = trim((string) ($this->website ?? ''));
        if ($website !== '') {
            $parts[] = preg_replace('#^https?://#i', '', $website);
        }

        $wa = trim((string) ($this->whatsapp ?? ''));
        $telp = trim((string) ($this->telepon ?? ''));
        if ($wa !== '') {
            $parts[] = $wa.' (Whatsapp)';
        } elseif ($telp !== '') {
            $parts[] = 'Telp. '.$telp;
        }

        $email = trim((string) ($this->email ?? ''));
        if ($email !== '' && count($parts) < 2) {
            $parts[] = $email;
        }

        return implode(' - ', $parts);
    }

    public function waUrl(): ?string
    {
        $raw = trim((string) ($this->whatsapp ?: $this->telepon ?: ''));
        if ($raw === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        if (! is_string($digits) || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    public function websiteUrl(): ?string
    {
        $website = trim((string) ($this->website ?? ''));
        if ($website === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $website)) {
            return 'https://'.$website;
        }

        return $website;
    }

    public static function resolveImagePath(?string $filename, ?string $default = null): ?string
    {
        if (! $filename) {
            return $default;
        }

        $storagePath = self::IMAGE_DIRECTORY.'/'.$filename;
        if (Storage::disk(self::IMAGE_DISK)->exists($storagePath)) {
            return 'storage/'.$storagePath;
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

    public static function resolveLogoWebPath(): string
    {
        $current = self::current();
        $candidates = [
            $current->logo_icon,
            $current->logo_karcis,
            $current->logo_kop,
        ];

        foreach ($candidates as $filename) {
            $resolved = self::resolveImagePath($filename);
            if ($resolved) {
                return $resolved;
            }
        }

        $configured = config('adminlte.logo_img', 'vendor/adminlte/dist/img/AdminLTELogo.png');

        return is_string($configured) && $configured !== ''
            ? $configured
            : 'vendor/adminlte/dist/img/AdminLTELogo.png';
    }

    public static function resolveLogoKarcisWebPath(): string
    {
        $current = self::current();
        $candidates = [
            $current->logo_karcis,
            $current->logo_kop,
            $current->logo_icon,
        ];

        foreach ($candidates as $filename) {
            $resolved = self::resolveImagePath($filename);
            if ($resolved) {
                return $resolved;
            }
        }

        return self::resolveLogoWebPath();
    }

    protected static function resolveLocalFilePath(?string $relativePath): ?string
    {
        if (! is_string($relativePath) || $relativePath === '') {
            return null;
        }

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

        return null;
    }

    public static function resolveLogoKopPath(): string
    {
        $current = self::current();
        $candidates = [
            self::resolveImagePath($current->logo_kop),
            self::resolveImagePath($current->logo_karcis),
            self::resolveImagePath($current->logo_icon),
            config('adminlte.logo_karcis'),
            config('adminlte.logo_img'),
        ];

        foreach ($candidates as $relativePath) {
            $fullPath = self::resolveLocalFilePath($relativePath);
            if ($fullPath !== null) {
                return $fullPath;
            }
        }

        return public_path('vendor/adminlte/dist/img/AdminLTELogo.png');
    }

    public static function resolveLogoKarcisPath(): string
    {
        $current = self::current();
        $candidates = [
            self::resolveImagePath($current->logo_karcis),
            self::resolveImagePath($current->logo_kop),
            self::resolveImagePath($current->logo_icon),
            config('adminlte.logo_karcis'),
            config('adminlte.logo_img'),
        ];

        foreach ($candidates as $relativePath) {
            $fullPath = self::resolveLocalFilePath($relativePath);
            if ($fullPath !== null) {
                return $fullPath;
            }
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
                            return 'data:image/png;base64,'.base64_encode($pngBytes);
                        }
                    } else {
                        imagedestroy($src);
                    }
                }
            }

            $raw = @file_get_contents($filePath);

            return is_string($raw) && $raw !== ''
                ? 'data:image/png;base64,'.base64_encode($raw)
                : '';
        };

        try {
            $mtime = @filemtime($filePath) ?: 0;
            self::$cachedLogoBpjsSrc = Cache::remember('pdf_logo_bpjs_data_uri_'.$mtime, 86400, $buildDataUri);
        } catch (\Throwable $th) {
            self::$cachedLogoBpjsSrc = $buildDataUri();
        }

        return self::$cachedLogoBpjsSrc;
    }
}
