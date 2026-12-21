<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RiltUserRolePermissionTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'sqlite') {
            return;
        }

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('user_verify')->nullable();
                $table->string('pic')->nullable();
                $table->string('password');
                $table->string('username')->nullable();
                $table->string('phone')->nullable();
                $table->rememberToken();
                $table->softDeletes();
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

        if (! Schema::hasTable('activity_log')) {
            Schema::create('activity_log', function (Blueprint $table): void {
                $table->id();
                $table->string('log_name')->nullable();
                $table->text('description');
                $table->nullableMorphs('subject', 'subject');
                $table->string('event')->nullable();
                $table->nullableMorphs('causer', 'causer');
                $table->text('attribute_changes')->nullable();
                $table->text('properties')->nullable();
                $table->uuid('batch_uuid')->nullable();
                $table->string('ip_address')->nullable();
                $table->string('user_agent')->nullable();
                $table->string('device')->nullable();
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->timestamps();
            });
        }
    }

    private function makeAdminUser(): User
    {
        $user = User::factory()->create([
            'username' => 'admin_'.uniqid(),
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        Permission::findOrCreate('admin', 'web');
        $user->givePermissionTo('admin');

        return $user;
    }

    public function test_user_index_includes_roles_and_permissions_props(): void
    {
        $admin = $this->makeAdminUser();

        $this->actingAs($admin)
            ->get('/rilt/user')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/UserIndex')
                ->has('roles')
                ->has('permissions')
            );
    }

    public function test_admin_can_crud_permission_and_blocks_delete_when_used_by_role(): void
    {
        $admin = $this->makeAdminUser();

        // Create (auto-slugged)
        $this->actingAs($admin)
            ->post('/rilt/permission', ['name' => 'Rilt Test Perm'])
            ->assertRedirect();

        $perm = Permission::where('name', 'rilt-test-perm')->first();
        $this->assertNotNull($perm);

        // Update
        $this->actingAs($admin)
            ->post('/rilt/permission', ['id' => $perm->id, 'name' => 'Rilt Test Perm Updated'])
            ->assertRedirect();

        $perm->refresh();
        $this->assertSame('rilt-test-perm-updated', $perm->name);

        // Attach to a role -> delete should be blocked
        $role = Role::create(['name' => 'Role_'.uniqid(), 'guard_name' => 'web']);
        $role->givePermissionTo($perm);

        $this->actingAs($admin)
            ->delete('/rilt/permission/'.$perm->id)
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('permissions', ['id' => $perm->id]);

        // Detach -> delete succeeds
        $role->revokePermissionTo($perm);
        $this->actingAs($admin)
            ->delete('/rilt/permission/'.$perm->id)
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('permissions', ['id' => $perm->id]);
    }

    public function test_admin_can_crud_role_and_blocks_delete_when_used_by_user(): void
    {
        $admin = $this->makeAdminUser();
        $perm = Permission::findOrCreate('rilt-role-perm-'.uniqid(), 'web');
        $roleName = 'RiltRole_'.uniqid();

        // Create role with permission
        $this->actingAs($admin)
            ->post('/rilt/role', [
                'name' => $roleName,
                'permissions' => [$perm->name],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $role = Role::where('name', $roleName)->first();
        $this->assertNotNull($role);
        $this->assertTrue($role->hasPermissionTo($perm));

        // Update role name and clear permissions
        $updatedName = $roleName.'_Updated';
        $this->actingAs($admin)
            ->post('/rilt/role', [
                'id' => $role->id,
                'name' => $updatedName,
                'permissions' => [],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $role->refresh();
        $this->assertSame($updatedName, $role->name);
        $this->assertCount(0, $role->permissions);

        // Assign to user -> delete should be blocked
        $target = User::factory()->create([
            'username' => 'user_'.uniqid(),
            'phone' => '081234567891',
        ]);
        $target->assignRole($role);

        $this->actingAs($admin)
            ->delete('/rilt/role/'.$role->id)
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', ['id' => $role->id]);

        // Remove from user -> delete succeeds
        $target->removeRole($role);
        $this->actingAs($admin)
            ->delete('/rilt/role/'.$role->id)
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    public function test_non_admin_cannot_access_role_or_permission_endpoints(): void
    {
        $user = User::factory()->create([
            'username' => 'nonadmin_'.uniqid(),
            'phone' => '081234567892',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->post('/rilt/role', ['name' => 'UnauthorizedRole'])
            ->assertForbidden();

        $this->actingAs($user)
            ->post('/rilt/permission', ['name' => 'unauthorized-perm'])
            ->assertForbidden();
    }
}
