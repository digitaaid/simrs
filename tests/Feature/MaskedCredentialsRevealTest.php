<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex;
use App\Models\ActivityLog;
use App\Models\PengaturanVclaim;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MaskedCredentialsRevealTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (! class_exists(PengaturanVclaimIndex::class)) {
            $this->markTestSkipped('Komponen Livewire PengaturanVclaimIndex sudah dihapus (dimigrasikan ke VclaimRiltController).');
        }

        if (! Schema::hasTable('pengaturan_vclaims') || ! Schema::hasTable('activity_log')) {
            $this->markTestSkipped('Tabel pengaturan_vclaims / activity_log tidak tersedia di environment test ini.');
        }

        PengaturanVclaim::query()->delete();
        PengaturanVclaim::create([
            'nama' => 'RS Test VClaim',
            'kode' => '12345',
            'baseUrl' => 'https://example.test/vclaim-rest/',
            'authUrl' => '',
            'userKey' => 'REAL_USER_KEY_999',
            'secretKey' => 'REAL_SECRET_KEY_888',
        ]);
    }

    public function test_mount_masks_credentials_and_hides_real_values(): void
    {
        $admin = $this->createUserWithRole('Super Admin');

        Livewire::actingAs($admin)
            ->test(PengaturanVclaimIndex::class)
            ->assertSet('userKey', '')
            ->assertSet('secretKey', '')
            ->assertSet('hasUserKey', true)
            ->assertSet('hasSecretKey', true)
            ->assertSet('maskedUserKey', 'REA***********999')
            ->assertSet('maskedSecretKey', 'REA*************888')
            ->assertSet('revealedUserKey', null)
            ->assertSet('revealedSecretKey', null)
            ->assertDontSee('REAL_USER_KEY_999')
            ->assertDontSee('REAL_SECRET_KEY_888')
            ->assertSee('Lihat Full');
    }

    public function test_super_admin_can_reveal_and_hide_secret_with_activity_log(): void
    {
        $admin = $this->createUserWithRole('Super Admin');

        Livewire::actingAs($admin)
            ->test(PengaturanVclaimIndex::class)
            ->call('toggleRevealCredential', 'secretKey')
            ->assertSet('showSecretKey', true)
            ->assertSet('revealedSecretKey', 'REAL_SECRET_KEY_888')
            ->assertSee('REAL_SECRET_KEY_888')
            ->assertSee('Sembunyikan')
            ->call('toggleRevealCredential', 'secretKey')
            ->assertSet('showSecretKey', false)
            ->assertSet('revealedSecretKey', null)
            ->assertDontSee('REAL_SECRET_KEY_888');

        $log = ActivityLog::query()
            ->where('log_name', 'Keamanan - Lihat Kredensial BPJS VClaim')
            ->where('causer_id', $admin->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringContainsString('Secret Key', $log->description);
        $serialized = json_encode($log->toArray()) ?: '';
        $this->assertStringNotContainsString('REAL_SECRET_KEY_888', $serialized);
    }

    public function test_non_super_admin_cannot_reveal_secret_and_attempt_is_logged(): void
    {
        $role = Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web']);
        $user = $this->createUserWithRole($role->name);

        Livewire::actingAs($user)
            ->test(PengaturanVclaimIndex::class)
            ->assertDontSee('Lihat Full')
            ->call('toggleRevealCredential', 'secretKey')
            ->assertSet('showSecretKey', false)
            ->assertSet('revealedSecretKey', null)
            ->assertDontSee('REAL_SECRET_KEY_888');

        $log = ActivityLog::query()
            ->where('log_name', 'Keamanan - Lihat Kredensial BPJS VClaim')
            ->where('causer_id', $user->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringContainsString('tidak sah', $log->description);
    }

    public function test_save_with_empty_credentials_preserves_existing_values(): void
    {
        $admin = $this->createUserWithRole('Super Admin');

        Livewire::actingAs($admin)
            ->test(PengaturanVclaimIndex::class)
            ->set('nama', 'RS Test VClaim Updated')
            ->call('save')
            ->assertHasNoErrors();

        $record = PengaturanVclaim::first();
        $this->assertSame('RS Test VClaim Updated', $record?->nama);
        $this->assertSame('REAL_USER_KEY_999', $record?->userKey);
        $this->assertSame('REAL_SECRET_KEY_888', $record?->secretKey);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $unique = uniqid('cred_', true);

        $user = User::factory()->create([
            'username' => substr($unique, 0, 20),
            'phone' => '081234567890',
        ]);
        $user->assignRole($role);

        return $user;
    }
}
