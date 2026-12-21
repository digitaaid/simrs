<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Terminologi\TerminologiIndex;
use App\Models\User;
use App\Services\TerminologiService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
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
            'http://simrs.rsudwaled.com/api/terminologi/icd10*' => Http::response([
                'response' => [
                    'items' => [
                        ['code' => 'A09', 'display' => 'Infectious gastroenteritis and colitis, unspecified'],
                    ],
                    'total' => 1,
                ],
                'metadata' => ['message' => 'Ok', 'code' => 200],
            ], 200),
            'http://simrs.rsudwaled.com/api/terminologi/icd9*' => Http::response([
                'response' => [
                    'items' => [
                        ['code' => '99.04', 'display' => 'Transfusion of packed cells'],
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

        $icd10 = $service->search('icd10', ['q' => 'A09', 'source' => 'all', 'count' => 25, 'offset' => 0]);
        $this->assertTrue($icd10['ok']);
        $this->assertSame('A09', $service->extractItems($icd10['data'])[0]['code']);

        $icd9 = $service->search('icd9', ['q' => '99.04', 'source' => 'all', 'count' => 25, 'offset' => 0]);
        $this->assertTrue($icd9['ok']);
        $this->assertSame('99.04', $service->extractItems($icd9['data'])[0]['code']);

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
        $this->ensureSqliteMemorySchema();

        $unauthorizedUser = User::factory()->create([
            'username' => 'test_unauth_'.uniqid(),
            'phone' => '081200000001',
        ]);
        $this->actingAs($unauthorizedUser)
            ->get(route('terminologi.snomed'))
            ->assertForbidden();

        Permission::findOrCreate('inacbg', 'web');
        $authorizedUser = User::factory()->create([
            'username' => 'test_auth_'.uniqid(),
            'phone' => '081200000002',
        ]);
        $authorizedUser->givePermissionTo('inacbg');

        $this->actingAs($authorizedUser)
            ->get(route('terminologi.index'))
            ->assertRedirect(route('terminologi.snomed'));

        foreach (['snomed', 'kfa', 'loinc', 'kptl', 'icd10', 'icd9'] as $routeSuffix) {
            $this->actingAs($authorizedUser)
                ->get(route("terminologi.{$routeSuffix}"))
                ->assertOk();
        }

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

        Livewire::test(TerminologiIndex::class, ['type' => 'snomed'])
            ->set('query', 'fever')
            ->call('search', 0)
            ->assertSet('total', 1)
            ->assertSee('386661006')
            ->assertSee('Demam')
            ->assertSee('Fever')
            ->call('lookupCode', '386661006')
            ->assertSet('showDetailModal', true)
            ->assertSet('detailCode', '386661006');
    }

    private function ensureSqliteMemorySchema(): void
    {
        if (DB::getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            return;
        }

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('username')->nullable();
                $table->string('phone')->nullable();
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
