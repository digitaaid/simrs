<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SistemSettings extends Settings
{
    public bool $mode_pemeliharaan_info;

    public string $pesan_pengumuman;

    public bool $registrasi_mandiri_aktif;

    public bool $notif_health_enabled;

    public int $retensi_log_hari;

    public ?string $catatan_admin;

    public static function group(): string
    {
        return 'sistem';
    }
}
