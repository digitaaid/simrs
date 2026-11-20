<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        try {
            $config = Cache::remember('pengaturan_aplikasi_boot', 3600, function () {
                $pengaturan = Pengaturan::first();
                if (! $pengaturan) {
                    return null;
                }

                return [
                    'nama' => $pengaturan->nama,
                    'logo_img' => Pengaturan::resolveImagePath($pengaturan->logo_icon, 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                    'auth_img' => Pengaturan::resolveImagePath($pengaturan->auth_img, 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                    'logo_karcis' => Pengaturan::resolveImagePath($pengaturan->logo_karcis, 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                    'anjungan_color' => $pengaturan->anjungan_color ?? 'green',
                    'anjungan_qr' => Pengaturan::resolveImagePath($pengaturan->anjungan_qr, 'img/image-placeholder.jpg'),
                    'anjungan_img_info' => Pengaturan::resolveImagePath($pengaturan->anjungan_img_info, 'img/image-placeholder.jpg'),
                ];
            });

            if ($config) {
                Config::set('adminlte.title', $config['nama']);
                Config::set('adminlte.logo', '<b>' . $config['nama'] . '</b>');
                Config::set('adminlte.logo_img_alt', $config['nama']);
                Config::set('adminlte.logo_img', $config['logo_img']);
                Config::set('adminlte.auth_img', asset($config['auth_img']));
                Config::set('adminlte.logo_karcis', $config['logo_karcis']);
                Config::set('adminlte.anjungan_color', $config['anjungan_color']);
                Config::set('adminlte.anjungan_qr', $config['anjungan_qr']);
                Config::set('adminlte.anjungan_img_info', $config['anjungan_img_info']);
            }
        } catch (\Throwable $th) {
            //
        }
    }
}
