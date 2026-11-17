<?php

namespace App\Providers;

use App\Models\Pengaturan;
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
            if ($pengaturan = Pengaturan::first()) {
                $logoImg = $this->resolvePengaturanImage($pengaturan->logo_icon, 'vendor/adminlte/dist/img/AdminLTELogo.png');
                $authImg = $this->resolvePengaturanImage($pengaturan->auth_img, 'vendor/adminlte/dist/img/AdminLTELogo.png');
                $logoKarcis = $this->resolvePengaturanImage($pengaturan->logo_karcis, 'vendor/adminlte/dist/img/AdminLTELogo.png');
                $anjunganQr = $this->resolvePengaturanImage($pengaturan->anjungan_qr, 'img/image-placeholder.jpg');
                $anjunganImgInfo = $this->resolvePengaturanImage($pengaturan->anjungan_img_info, 'img/image-placeholder.jpg');

                Config::set('adminlte.title', $pengaturan->nama);
                Config::set('adminlte.logo', '<b>' . $pengaturan->nama . '</b>');
                Config::set('adminlte.logo_img_alt', $pengaturan->nama);
                Config::set('adminlte.logo_img', $logoImg);
                Config::set('adminlte.auth_img', asset($authImg));
                Config::set('adminlte.logo_karcis', $logoKarcis);
                Config::set('adminlte.anjungan_color', $pengaturan->anjungan_color ?? 'green');
                Config::set('adminlte.anjungan_qr', $anjunganQr);
                Config::set('adminlte.anjungan_img_info', $anjunganImgInfo);
            }
        } catch (\Throwable $th) {
            //
        }
    }

    protected function resolvePengaturanImage(?string $filename, string $default): string
    {
        if (! $filename) {
            return $default;
        }
        if (file_exists(public_path('pengaturan/' . $filename))) {
            return 'pengaturan/' . $filename;
        }
        if (file_exists(public_path('storage/pengaturan/' . $filename))) {
            return 'storage/pengaturan/' . $filename;
        }
        return $default;
    }
}
