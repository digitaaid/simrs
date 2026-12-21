<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltAdminPengaturanRedirectTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() === 'sqlite' && config('database.connections.sqlite.database') === ':memory:') {
            $this->ensureSqliteTestTables();
        }
    }

    public function test_non_admin_cannot_access_pengaturan_admin_routes(): void
    {
        $user = User::factory()->create([
            'username' => 'nonadmin_rilt_'.uniqid(),
            'phone' => '081234567801',
        ]);

        foreach ([
            'rilt.user.index',
            'rilt.pengaturan-aplikasi.index',
            'rilt.log-viewer.index',
            'rilt.log-aktifitas.index',
            'rilt.monitoring-performa.index',
            'rilt.health-check.index',
            'rilt.backup-sistem.index',
            'rilt.pengetesan-aplikasi.index',
            'rilt.pengetesan-database.index',
        ] as $routeName) {
            $this->actingAs($user)
                ->get(route($routeName))
                ->assertForbidden();
        }
    }

    public function test_admin_rilt_pengaturan_routes_use_clean_urls_and_redirect_legacy_rilt_paths(): void
    {
        $permission = Permission::findOrCreate('admin', 'web');
        $admin = User::factory()->create([
            'username' => 'admin_rilt_'.uniqid(),
            'phone' => '081234567802',
        ]);
        $admin->givePermissionTo($permission);

        $riltPaths = [
            'rilt.user.index' => '/user',
            'rilt.pengaturan-aplikasi.index' => '/pengaturan-aplikasi',
            'rilt.log-viewer.index' => '/log-viewer',
            'rilt.log-aktifitas.index' => '/log-aktifitas',
            'rilt.monitoring-performa.index' => '/monitoring-performa',
            'rilt.health-check.index' => '/health-check',
            'rilt.backup-sistem.index' => '/backup-sistem',
            'rilt.pengetesan-aplikasi.index' => '/pengetesan-aplikasi',
            'rilt.pengetesan-database.index' => '/pengetesan-database',
        ];

        foreach ($riltPaths as $routeName => $expectedPath) {
            $this->assertSame($expectedPath, route($routeName, absolute: false));

            $this->actingAs($admin)
                ->get('/rilt'.$expectedPath)
                ->assertRedirect($expectedPath);
        }
    }

    public function test_adminlte_menu_pengaturan_uses_clean_urls(): void
    {
        $menu = collect(config('adminlte.menu', []));
        $pengaturan = $menu->firstWhere('text', 'Pengaturan');

        $this->assertIsArray($pengaturan);

        $urls = collect($pengaturan['submenu'] ?? [])
            ->pluck('url')
            ->filter()
            ->values()
            ->all();

        $this->assertSame([
            'user',
            'pengaturan-aplikasi',
            'log-viewer',
            'log-aktifitas',
            'monitoring-performa',
            'health-check',
            'backup-sistem',
            'pengetesan-aplikasi',
            'pengetesan-database',
        ], $urls);
    }

    private function ensureSqliteTestTables(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('username')->unique();
                $table->string('phone')->nullable();
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('model_has_permissions')) {
            Schema::create('model_has_permissions', function (Blueprint $table): void {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->primary(['permission_id', 'model_id', 'model_type']);
            });
        }

        if (! Schema::hasTable('model_has_roles')) {
            Schema::create('model_has_roles', function (Blueprint $table): void {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->primary(['role_id', 'model_id', 'model_type']);
            });
        }

        if (! Schema::hasTable('role_has_permissions')) {
            Schema::create('role_has_permissions', function (Blueprint $table): void {
                $table->unsignedBigInteger('permission_id');
                $table->unsignedBigInteger('role_id');
                $table->primary(['permission_id', 'role_id']);
            });
        }
    }
}
