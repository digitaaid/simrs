<?php

declare(strict_types=1);

namespace Tests\Feature\Rilt;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SbomControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/sbom')->assertRedirect('/login');
    }

    public function test_user_without_admin_permission_cannot_access_sbom(): void
    {
        $user = User::factory()->create([
            'username' => 'user_non_admin_sbom',
            'phone' => '081234567890',
        ]);

        $this->actingAs($user)->get('/sbom')->assertForbidden();
    }

    public function test_admin_can_view_sbom_page_with_dependencies(): void
    {
        Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_sbom_test',
            'phone' => '081234567891',
        ]);
        $admin->givePermissionTo('admin');

        $this->actingAs($admin)
            ->get('/sbom')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/SbomIndex')
                ->has('runtime')
                ->has('composerPackages')
                ->has('npmPackages')
                ->has('licenseSummary')
                ->has('maintenanceChecklist')
                ->where('runtime.composerLockExists', true)
            );
    }

    public function test_legacy_rilt_sbom_url_redirects_to_sbom(): void
    {
        Permission::findOrCreate('admin', 'web');

        $admin = User::factory()->create([
            'username' => 'admin_sbom_redirect',
            'phone' => '081234567892',
        ]);
        $admin->givePermissionTo('admin');

        $this->actingAs($admin)
            ->get('/rilt/sbom')
            ->assertRedirect('/sbom');
    }
}
