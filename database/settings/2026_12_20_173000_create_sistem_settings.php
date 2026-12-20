<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('sistem.mode_pemeliharaan_info', false);
        $this->migrator->add('sistem.pesan_pengumuman', '');
        $this->migrator->add('sistem.registrasi_mandiri_aktif', true);
        $this->migrator->add('sistem.notif_health_enabled', false);
        $this->migrator->add('sistem.retensi_log_hari', 30);
        $this->migrator->add('sistem.catatan_admin', null);
    }
};
