<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Terminologi\TerminologiIndex;
use App\Models\User;
use App\Services\TerminologiService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class TerminologiTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget(TerminologiService::CACHE_TOKEN_KEY);
    }

    public function test_terminologi_service_fetches_token_and_searches_all_types(): void
    {
        Http::fake([
            'http://simrs.rsudwaled.com/api/antrian/token' => Http::response([
                'response' => ['token' => 'test-bearer-token'],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/snomed*' => Http::response([
                'response' => [
                    'items' => [
                        ['code' => '386661006', 'display' => 'Fever', 'domain' => 'condition'],
                    ],
                    'total' => 1,
                ],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/kfa*' => Http::response([
                'response' => [
                    'items' => [
                        ['kfa_code' => '93001001', 'name' => 'Paracetamol 500 mg', 'product_type' => 'farmasi'],
                    ],
                    'total' => 1,
                ],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/loinc*' => Http::response([
                'response' => [
                    'items' => [
                        ['loinc_num' => '718-7', 'long_common_name' => 'Hemoglobin [Mass/volume] in Blood', 'scope' => 'observation'],
                    ],
                    'total' => 1,
                ],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/kptl*' => Http::response([
                'response' => [
                    'items' => [
                        ['code' => '12027', 'name' => 'Konsultasi Dokter', 'mode' => 'code'],
                    ],
                    'total' => 1,
                ],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
        ]);

        $service = app(TerminologiService::class);

        $snomed = $service->search('snomed', ['q' => 'fever', 'source' => 'all', 'domain' => 'all', 'count' => 25, 'offset' => 0]);
        $this->assertTrue($snomed['ok']);
        $this->assertCount(1, $service->extractItems($snomed['data']));

        $kfa = $service->search('kfa', ['q' => 'paracetamol', 'source' => 'all', 'product_type' => 'farmasi', 'page' => 1, 'size' => 20]);
        $this->assertTrue($kfa['ok']);
        $this->assertSame('93001001', $service->extractItems($kfa['data'])[0]['kfa_code']);

        $loinc = $service->search('loinc', ['q' => 'hemoglobin', 'source' => 'all', 'scope' => 'observation', 'count' => 25, 'offset' => 0]);
        $this->assertTrue($loinc['ok']);
        $this->assertSame('718-7', $service->extractItems($loinc['data'])[0]['loinc_num']);

        $kptl = $service->search('kptl', ['q' => '12027', 'source' => 'all', 'mode' => 'code', 'limit' => 20, 'offset' => 0]);
        $this->assertTrue($kptl['ok']);
        $this->assertSame('12027', $service->extractItems($kptl['data'])[0]['code']);

        Http::assertSent(function ($request) {
            return $request->url() === 'http://simrs.rsudwaled.com/api/antrian/token'
                && $request->hasHeader('x-username', 'antrianbpjs')
                && $request->hasHeader('x-password', 'antrianbpjs');
        });
    }

    public function test_terminologi_service_refreshes_token_on_401(): void
    {
        Cache::put(TerminologiService::CACHE_TOKEN_KEY, 'expired-token', now()->addMinutes(10));

        Http::fake([
            'http://simrs.rsudwaled.com/api/antrian/token' => Http::response([
                'response' => ['token' => 'fresh-token'],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/snomed/386661006*' => Http::sequence()
                ->push(['message' => 'Unauthenticated'], 401)
                ->push(['response' => ['code' => '386661006', 'display' => 'Fever']], 200),
        ]);

        $service = app(TerminologiService::class);
        $res = $service->lookup('snomed', '386661006', 'all');

        $this->assertTrue($res['ok']);
        $this->assertSame('386661006', $service->extractDetail($res['data'])['code']);
        $this->assertSame('fresh-token', Cache::get(TerminologiService::CACHE_TOKEN_KEY));
    }

    public function test_terminologi_livewire_requires_permission_and_performs_search_and_lookup(): void
    {
        $unauthorizedUser = User::factory()->create([
            'username' => 'test_unauth_' . uniqid(),
            'phone' => '081200000001',
        ]);
        $this->actingAs($unauthorizedUser)
            ->get(route('terminologi.index'))
            ->assertForbidden();

        Permission::findOrCreate('inacbg', 'web');
        $authorizedUser = User::factory()->create([
            'username' => 'test_auth_' . uniqid(),
            'phone' => '081200000002',
        ]);
        $authorizedUser->givePermissionTo('inacbg');

        Http::fake([
            'http://simrs.rsudwaled.com/api/antrian/token' => Http::response([
                'response' => ['token' => 'livewire-token'],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/snomed?*' => Http::response([
                'response' => [
                    'items' => [
                        [
                            'code' => '386661006',
                            'display' => 'Fever',
                            'display_id' => 'Demam',
                            'fsn' => 'Fever (finding)',
                            'semantic_tag' => 'finding',
                            'source' => 'local',
                        ],
                    ],
                    'total' => 1,
                ],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/snomed/386661006*' => Http::response([
                'response' => [
                    'code' => '386661006',
                    'display' => 'Fever',
                    'display_id' => 'Demam',
                    'domain' => 'condition',
                ],
            ], 200),
        ]);

        $this->actingAs($authorizedUser);

        Livewire::test(TerminologiIndex::class)
            ->set('snomedQuery', 'fever')
            ->call('searchSnomed', 0)
            ->assertSet('snomedTotal', 1)
            ->assertSee('386661006')
            ->assertSee('Demam')
            ->assertSee('Fever')
            ->call('lookupCode', 'snomed', '386661006')
            ->assertSet('showDetailModal', true)
            ->assertSet('detailCode', '386661006');
    }
}
