<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteSecurityTest extends TestCase
{
    /**
     * @var list<string>
     */
    private array $printRouteNames = [
        'print.kemoterapi',
        'print.resep',
        'print.resepfarmasi',
        'print.copy_resep',
        'print.penjualanobat',
        'print.etiket',
        'print.gelang',
        'print.notapenjualanobat',
        'print.notarajal',
        'print.notarajalf',
        'resume.rajal',
        'resume.rajalf',
        'print.cpptranap',
        'print.handoverranap',
        'print.dischargeplanningranap',
        'print.resumeranap',
        'rekammedis.rajal.print',
        'rekammedis.rajal.printf',
        'print.triase.igd',
        'print.asesmen.igd',
        'print.asesmen.keperawatan.igd',
        'print.asesmen.keperawatan.rajal',
        'print.asesmen.medis.rajal',
        'print.berkas.rajal',
        'print.observasi.igd',
        'print.discharge.planning.igd',
        'print.resume.medis.igd',
        'print.berkas.igd',
        'print.spri.ranap',
        'print.asesmen.ranap',
        'print.implementasi.evaluasi.ranap',
        'print.grafik.ranap',
        'print.perintah.lisan.ranap',
        'print.resume.keperawatan.ranap',
    ];

    public function test_all_print_routes_require_auth_and_verified_middleware(): void
    {
        foreach ($this->printRouteNames as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Route [{$name}] tidak ditemukan.");

            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, "Route [{$name}] wajib memiliki middleware auth.");
            $this->assertContains('verified', $middleware, "Route [{$name}] wajib memiliki middleware verified.");
        }
    }

    public function test_guests_cannot_access_print_and_protected_routes(): void
    {
        $urls = [
            '/farmasi/print_resep/TEST001',
            '/apoteker/print_nota_penjualanobat/TEST001',
            '/kasir/print_notarajal/TEST001',
            '/resumerajal/TEST001',
            '/rekammedis/rajal_print/TEST001',
            '/igd/triase/print/TEST001',
            '/ranap/asesmen/print/TEST001',
            '/kemoterapi/print/TEST001',
            '/penunjang-lainnya',
            '/upload-berkas',
            '/kamar-bed',
            '/bpjs/vclaim/refspesialis',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_protected_routes_have_permission_middleware(): void
    {
        $routesToCheck = array_merge($this->printRouteNames, [
            'penunjang-lainnya.index',
            'upload-berkas.index',
            'kamar.bed.index',
            'pcare.refspesialis',
        ]);

        foreach ($routesToCheck as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Route [{$name}] tidak ditemukan.");

            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, "Route [{$name}] wajib memiliki middleware auth.");
            $this->assertContains('verified', $middleware, "Route [{$name}] wajib memiliki middleware verified.");

            $hasPermissionMiddleware = collect($middleware)->contains(
                static fn (string $m): bool => str_starts_with($m, 'can:')
                    || str_starts_with($m, 'Spatie\\Permission\\Middleware\\PermissionMiddleware:')
                    || str_starts_with($m, 'permission:')
            );

            $this->assertTrue($hasPermissionMiddleware, "Route [{$name}] wajib memiliki middleware otorisasi.");
        }
    }
}
