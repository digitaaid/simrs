<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanSatuSehat;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RiltBatchFourSatusehatTest extends TestCase
{
    use DatabaseTransactions;

    private function makeSatusehatUser(array $permissions = ['satusehat']): User
    {
        $user = User::factory()->create([
            'username' => 'ss_'.uniqid(),
            'phone' => '08123456789',
            'email_verified_at' => now(),
        ]);

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        if ($permissions !== []) {
            $user->givePermissionTo($permissions);
        }

        return $user;
    }

    public function test_satusehat_user_can_open_all_satusehat_pages(): void
    {
        $user = $this->makeSatusehatUser();

        $pages = [
            '/rilt/satusehat/master-resource' => 'satusehat/MasterResourceIndex',
            '/rilt/satusehat/patient' => 'satusehat/PatientIndex',
            '/rilt/satusehat/practitioner' => 'satusehat/PractitionerIndex',
            '/rilt/satusehat/organization' => 'satusehat/OrganizationIndex',
            '/rilt/satusehat/location' => 'satusehat/LocationIndex',
            '/rilt/satusehat/encounter' => 'satusehat/EncounterIndex',
            '/rilt/satusehat/encounter/demo-encounter-id' => 'satusehat/EncounterEdit',
            '/rilt/satusehat/condition' => 'satusehat/ConditionIndex',
            '/rilt/satusehat/pengaturan' => 'satusehat/PengaturanSatusehatIndex',
        ];

        foreach ($pages as $url => $component) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }
    }

    public function test_unauthorized_user_is_forbidden_from_satusehat_pages(): void
    {
        $user = $this->makeSatusehatUser([]);

        $this->actingAs($user)->get('/rilt/satusehat/patient')->assertForbidden();
        $this->actingAs($user)->get('/rilt/satusehat/pengaturan')->assertForbidden();
    }

    public function test_can_save_pengaturan_satusehat(): void
    {
        $user = $this->makeSatusehatUser();

        $this->actingAs($user)
            ->post('/rilt/satusehat/pengaturan', [
                'nama' => 'RSU Uji SatuSehat',
                'kode' => '100028999',
                'baseUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1',
                'authUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1',
                'userKey' => 'client-id',
                'secretKey' => 'client-secret',
                'phone' => '0231000000',
                'email' => 'it@rsu.test',
                'url' => 'https://rsu.test',
                'address' => 'Jl. Kesehatan No 1',
                'postalCode' => '45100',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas(PengaturanSatuSehat::class, [
            'kode' => '100028999',
            'nama' => 'RSU Uji SatuSehat',
        ]);

        // Simpan ulang tanpa mengisi ulang userKey/secretKey harus mempertahankan kredensial lama
        $this->actingAs($user)
            ->post('/rilt/satusehat/pengaturan', [
                'nama' => 'RSU Uji SatuSehat Updated',
                'kode' => '100028999',
                'baseUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1',
                'authUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1',
                'userKey' => '',
                'secretKey' => '',
                'province' => '32',
                'city' => '3274',
                'district' => '327401',
                'village' => '3274011001',
            ])
            ->assertRedirect();

        $saved = PengaturanSatuSehat::query()->first();
        $this->assertSame('RSU Uji SatuSehat Updated', $saved?->nama);
        $this->assertSame('client-id', $saved?->userKey);
        $this->assertSame('client-secret', $saved?->secretKey);
        $this->assertSame('32', $saved?->province);
    }

    public function test_reveal_credential_requires_super_admin_role(): void
    {
        $user = $this->makeSatusehatUser();
        PengaturanSatuSehat::query()->updateOrCreate([], [
            'nama' => 'RSU Uji',
            'kode' => '100028999',
            'baseUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1',
            'authUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1',
            'userKey' => 'secret-client-id',
            'secretKey' => 'secret-client-key',
        ]);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/reveal-credential', ['field' => 'userKey'])
            ->assertForbidden()
            ->assertJson(['ok' => false]);

        $superAdminRole = Role::findOrCreate('Super Admin', 'web');
        $user->assignRole($superAdminRole);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/reveal-credential', ['field' => 'userKey'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'field' => 'userKey',
                'value' => 'secret-client-id',
            ]);
    }

    public function test_token_koneksi_and_patient_endpoints(): void
    {
        $user = $this->makeSatusehatUser();
        Cache::forget('satusehat_access_token');

        PengaturanSatuSehat::query()->updateOrCreate([], [
            'nama' => 'RSU Uji',
            'kode' => '100028999',
            'baseUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1',
            'authUrl' => 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1',
            'userKey' => 'client-id',
            'secretKey' => 'client-secret',
        ]);

        Http::fake([
            '*/oauth2/v1/accesstoken*' => Http::response([
                'access_token' => 'fake-access-token-123',
                'expires_in' => 3600,
                'organization_name' => 'RSU Uji',
                'application_name' => 'SIMRS',
            ], 200),
            '*/fhir-r4/v1/Organization/100028999' => Http::response([
                'resourceType' => 'Organization',
                'id' => '100028999',
                'name' => 'RSU Uji',
                'active' => true,
            ], 200),
            '*/fhir-r4/v1/Patient?*' => Http::response([
                'resourceType' => 'Bundle',
                'total' => 1,
                'entry' => [
                    [
                        'resource' => [
                            'id' => 'P123456789',
                            'name' => [['text' => 'Budi Santoso']],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/test-token', [])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'code' => 200,
                'token' => 'fake-access-token-123',
            ]);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/test-koneksi', [])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'code' => 200,
            ]);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/test-patient', ['testNik' => '123'])
            ->assertUnprocessable()
            ->assertJson(['ok' => false]);

        $this->actingAs($user)
            ->postJson('/rilt/satusehat/pengaturan/test-patient', ['testNik' => '9271060312000001'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'code' => 200,
            ]);
    }
}
