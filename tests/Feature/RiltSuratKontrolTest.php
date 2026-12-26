<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltSuratKontrolTest extends TestCase
{
    use DatabaseTransactions;

    private function makeVclaimUser(array $permissions = ['bpjs-vclaim']): User
    {
        $user = User::factory()->create([
            'username' => 'sk_'.uniqid(),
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

    public function test_surat_kontrol_page_renders_inertia_component(): void
    {
        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->get('/bpjs/vclaim/surat-kontrol')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('bpjs/vclaim/SuratKontrolIndex')
                ->has('filters')
                ->has('suratkontrols'));
    }

    public function test_unauthorized_user_is_forbidden_from_surat_kontrol_endpoints(): void
    {
        $user = $this->makeVclaimUser([]);

        $endpoints = [
            '/bpjs/vclaim/surat-kontrol/detail',
            '/bpjs/vclaim/surat-kontrol/cari-sep',
            '/bpjs/vclaim/surat-kontrol/by-noka',
            '/bpjs/vclaim/surat-kontrol/poli',
            '/bpjs/vclaim/surat-kontrol/dokter',
            '/bpjs/vclaim/surat-kontrol/insert',
            '/bpjs/vclaim/surat-kontrol/update',
            '/bpjs/vclaim/surat-kontrol/spri/insert',
            '/bpjs/vclaim/surat-kontrol/spri/update',
        ];

        foreach ($endpoints as $url) {
            $this->actingAs($user)->postJson($url, [])->assertForbidden();
        }
    }

    public function test_surat_kontrol_endpoints_validate_required_fields(): void
    {
        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/detail', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noSuratKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/cari-sep', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noSep']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/by-noka', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noKartu', 'bulan', 'tahun', 'filter']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/poli', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['jenisKontrol', 'nomor', 'tglRencanaKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/dokter', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['jenisKontrol', 'kodePoli', 'tglRencanaKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/insert', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noSEP', 'kodeDokter', 'poliKontrol', 'tglRencanaKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/update', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noSuratKontrol', 'noSEP', 'kodeDokter', 'poliKontrol', 'tglRencanaKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/spri/insert', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noKartu', 'kodeDokter', 'poliKontrol', 'tglRencanaKontrol']);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/spri/update', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['noSPRI', 'kodeDokter', 'poliKontrol', 'tglRencanaKontrol']);
    }

    public function test_surat_kontrol_insert_v2_and_dokter_endpoints_call_expected_bpjs_urls(): void
    {
        Http::fake([
            '*RencanaKontrol/v2/Insert*' => Http::response([
                'metaData' => ['code' => '201', 'message' => 'Mock BPJS Validation'],
                'response' => null,
            ], 200),
            '*RencanaKontrol/JadwalPraktekDokter/JnsKontrol/1/KdPoli/BED/TglRencanaKontrol/*' => Http::response([
                'metaData' => ['code' => '201', 'message' => 'Mock Dokter Empty'],
                'response' => null,
            ], 200),
        ]);

        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/insert', [
                'noSEP' => '0301R0111018V000006',
                'kodeDokter' => '12345',
                'poliKontrol' => 'INT',
                'tglRencanaKontrol' => '2026-12-30',
                'useV2' => true,
                'formPRB' => [
                    'kdStatusPRB' => '01',
                    'data' => ['HBA1C' => '7.5'],
                ],
            ])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/surat-kontrol/dokter', [
                'jenisKontrol' => '1',
                'kodePoli' => 'BED',
                'tglRencanaKontrol' => '2026-12-30',
            ])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'RencanaKontrol/v2/Insert'));
        Http::assertSent(fn ($request) => str_contains($request->url(), 'JadwalPraktekDokter/JnsKontrol/1/KdPoli/BED'));
    }
}
