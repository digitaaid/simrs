<?php

namespace App\Providers;

use App\Listeners\LogOutboundApiTransaction;
use App\Models\Pengaturan;
use App\Services\LivewirePerformanceTracker;
use App\Support\Health\DiskSpaceCheck;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Livewire\Livewire;
use Spatie\Health\Checks\Checks\BackupsCheck;
use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\DatabaseConnectionCountCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Facades\Health;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LivewirePerformanceTracker::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('viewLogViewer', function ($user = null) {
            return $user !== null && ($user->hasAnyRole(['Admin', 'Admin Super', 'Super Admin']) || $user->checkPermissionTo('admin'));
        });

        $this->registerLivewirePerformanceHooks();
        $this->registerHealthChecks();
        Event::listen(ResponseReceived::class, LogOutboundApiTransaction::class);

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
                    'nama' => $pengaturan->namaSingkat(),
                    'nama_panjang' => $pengaturan->namaPanjang(),
                    'logo_img' => Pengaturan::resolveImagePath($pengaturan->logo_icon, 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                    'auth_img' => Pengaturan::resolveImagePath($pengaturan->auth_img),
                    'logo_karcis' => Pengaturan::resolveImagePath($pengaturan->logo_karcis, 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                    'anjungan_color' => $pengaturan->anjungan_color ?? 'green',
                    'anjungan_qr' => Pengaturan::resolveImagePath($pengaturan->anjungan_qr, 'img/image-placeholder.jpg'),
                    'anjungan_img_info' => Pengaturan::resolveImagePath($pengaturan->anjungan_img_info, 'img/image-placeholder.jpg'),
                ];
            });

            if ($config) {
                Config::set('app.name', $config['nama']);
                Config::set('app.name_long', $config['nama_panjang']);
                Config::set('adminlte.title', $config['nama']);
                Config::set('adminlte.logo', '<b>'.e($config['nama']).'</b>');
                Config::set('adminlte.logo_img_alt', $config['nama']);
                Config::set('adminlte.logo_img', $config['logo_img']);
                Config::set('adminlte.auth_img', $config['auth_img'] ? asset($config['auth_img']) : null);
                Config::set('adminlte.logo_karcis', $config['logo_karcis']);
                Config::set('adminlte.anjungan_color', $config['anjungan_color']);
                Config::set('adminlte.anjungan_qr', $config['anjungan_qr']);
                Config::set('adminlte.anjungan_img_info', $config['anjungan_img_info']);
            } else {
                $fallbackName = (string) config('app.name', 'SIMRS');
                Config::set('adminlte.title', $fallbackName);
                Config::set('adminlte.logo', '<b>'.e($fallbackName).'</b>');
                Config::set('adminlte.logo_img_alt', $fallbackName);
            }
        } catch (\Throwable $th) {
            //
        }
    }

    private function registerLivewirePerformanceHooks(): void
    {
        if (! class_exists(Livewire::class)) {
            return;
        }

        Livewire::listen('mount', function ($component): void {
            $tracker = app(LivewirePerformanceTracker::class);
            if ($tracker->isActive()) {
                $tracker->beginMount((string) $component->getId(), (string) $component->getName());
            }
        });

        Livewire::listen('hydrate', function ($component, $memo): void {
            $tracker = app(LivewirePerformanceTracker::class);
            if ($tracker->isActive()) {
                $tracker->beginHydrate(
                    (string) $component->getId(),
                    (string) $component->getName(),
                    is_array($memo) ? $memo : []
                );
            }
        });

        Livewire::listen('call', function ($component, $method): void {
            $tracker = app(LivewirePerformanceTracker::class);
            if ($tracker->isActive() && is_string($method)) {
                $tracker->recordCall((string) $component->getId(), $method);
            }
        });

        Livewire::listen('destroy', function ($component, $context): void {
            $tracker = app(LivewirePerformanceTracker::class);
            if ($tracker->isActive()) {
                $memo = is_object($context) && property_exists($context, 'memo') && is_array($context->memo)
                    ? $context->memo
                    : [];
                $tracker->endComponent((string) $component->getId(), $memo);
            }
        });
    }

    private function registerHealthChecks(): void
    {
        Health::checks([
            DatabaseCheck::new()->label('Database Utama'),
            DatabaseConnectionCountCheck::new()
                ->label('Koneksi Database')
                ->warnWhenMoreConnectionsThan(100)
                ->failWhenMoreConnectionsThan(200),
            CacheCheck::new()->label('Cache Sistem'),
            DiskSpaceCheck::new()
                ->label('Kapasitas Disk')
                ->warnWhenUsedSpaceIsAbovePercentage(75)
                ->failWhenUsedSpaceIsAbovePercentage(90),
            DebugModeCheck::new()->label('Mode Debug'),
            EnvironmentCheck::new()->label('Environment Aplikasi'),
            OptimizedAppCheck::new()->label('Optimasi Aplikasi'),
            QueueCheck::new()
                ->label('Antrean (Queue)')
                ->failWhenHealthJobTakesLongerThanMinutes(5),
            BackupsCheck::new()
                ->label('Backup Aplikasi')
                ->onDisk((string) (config('backup.backup.destination.disks')[0] ?? 'local'))
                ->locatedAt(config('backup.backup.name', 'laravel-backup').'/*.zip')
                ->youngestBackShouldHaveBeenMadeBefore(now()->subDay()),
        ]);
    }
}
