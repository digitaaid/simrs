<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanSatuSehat;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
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
    }
}
