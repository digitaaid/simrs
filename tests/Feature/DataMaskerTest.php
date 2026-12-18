<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Support\DataMasker;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DataMaskerTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_non_admin_and_guest_receive_masked_pii(): void
    {
        $nonAdminPermission = Permission::firstOrCreate([
            'name' => 'data-pasien',
            'guard_name' => 'web',
        ]);

        $staff = User::factory()->create([
            'username' => 'staff_'.uniqid(),
            'phone' => '081200000001',
        ]);
        $staff->givePermissionTo($nonAdminPermission);

        $this->assertSame('320**********007', DataMasker::nik('3209020905980007', $staff));
        $this->assertSame('000*******890', DataMasker::bpjs('0001234567890', $staff));
        $this->assertSame('081******890', DataMasker::phone('081234567890', $staff));
        $this->assertSame('bu**********@example.com', DataMasker::email('budi.santoso@example.com', $staff));

        $this->assertSame('320**********007', DataMasker::nik('3209020905980007'));
        $this->assertSame('', DataMasker::nik(null, $staff));
        $this->assertSame('', DataMasker::nik('   ', $staff));
        $this->assertSame('1**4', DataMasker::maskIdentifier('1234', 3, 3, $staff));
        $this->assertSame('**', DataMasker::maskIdentifier('12', 3, 3, $staff));
    }

    public function test_user_with_admin_permission_receives_unmasked_pii(): void
    {
        $adminPermission = Permission::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create([
            'username' => 'admin_'.uniqid(),
            'phone' => '081200000002',
        ]);
        $admin->givePermissionTo($adminPermission);

        $this->actingAs($admin);

        $this->assertTrue(DataMasker::canViewUnmasked());
        $this->assertSame('3209020905980007', DataMasker::nik('3209020905980007'));
        $this->assertSame('0001234567890', DataMasker::bpjs('0001234567890'));
        $this->assertSame('081234567890', DataMasker::phone('081234567890'));
        $this->assertSame('budi.santoso@example.com', DataMasker::email('budi.santoso@example.com'));
    }
}
