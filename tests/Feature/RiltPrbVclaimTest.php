<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanVclaim;
use App\Models\User;
use App\Support\BpjsTimestamp;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use LZCompressor\LZString;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RiltPrbVclaimTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() === 'sqlite' && DB::connection()->getDatabaseName() === ':memory:') {
            $this->ensureSqliteTestTables();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->freezeTime();
    }

    private function ensureSqliteTestTables(): void
    {

        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('username')->unique();
                $table->string('phone');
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
            });
        }

        if (! Schema::hasTable('model_has_roles')) {
            Schema::create('model_has_roles', function (Blueprint $table): void {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
            });
        }

        if (! Schema::hasTable('role_has_permissions')) {
            Schema::create('role_has_permissions', function (Blueprint $table): void {
                $table->unsignedBigInteger('permission_id');
                $table->unsignedBigInteger('role_id');
            });
        }

        if (! Schema::hasTable('activity_log')) {
            Schema::create('activity_log', function (Blueprint $table): void {
                $table->id();
                $table->string('log_name')->nullable();
                $table->text('description');
                $table->nullableMorphs('subject');
                $table->string('event')->nullable();
                $table->nullableMorphs('causer');
                $table->json('attribute_changes')->nullable();
                $table->json('properties')->nullable();
                $table->uuid('batch_uuid')->nullable();
                $table->string('ip_address')->nullable();
                $table->text('user_agent')->nullable();
                $table->string('device')->nullable();
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengaturan_vclaims')) {
            Schema::create('pengaturan_vclaims', function (Blueprint $table): void {
                $table->id();
                $table->string('nama')->nullable();
                $table->string('kode')->nullable();
                $table->string('baseUrl')->nullable();
                $table->string('authUrl')->nullable();
                $table->string('userKey')->nullable();
                $table->string('secretKey')->nullable();
                $table->timestamps();
            });
        }
    }

    private function makeVclaimUser(array $permissions = ['bpjs-vclaim']): User
    {
        $user = User::factory()->create([
            'username' => 'prb_'.uniqid(),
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

    private function seedVclaimConfig(): PengaturanVclaim
    {
        $config = PengaturanVclaim::first() ?? new PengaturanVclaim;
        $config->nama = 'Test VClaim PRB';
        $config->kode = '12345';
        $config->baseUrl = 'https://example.test/vclaim-rest/';
        $config->authUrl = '';
        $config->userKey = 'test-user-key';
        $config->secretKey = 'test-secret-key';
        $config->save();

        return $config;
    }

    private function encryptVclaimPayload(array $payload, ?string $tStamp = null): string
    {
        $tStamp = $tStamp ?? (string) BpjsTimestamp::nowTimestamp('https://example.test/vclaim-rest/');
        $key = '12345test-secret-key'.$tStamp;
        $keyHash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $compressed = LZString::compressToEncodedURIComponent(json_encode($payload));

        return base64_encode(openssl_encrypt($compressed, 'AES-256-CBC', $keyHash, OPENSSL_RAW_DATA, $iv));
    }

    public function test_prb_page_requires_permission_and_renders_component(): void
    {
        $unauthorized = $this->makeVclaimUser([]);
        $this->actingAs($unauthorized)->get('/vclaim/prb')->assertForbidden();

        $user = $this->makeVclaimUser();
        $this->actingAs($user)
            ->get('/vclaim/prb')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('bpjs/vclaim/PrbIndex'));
    }

    public function test_prb_detail_insert_update_delete_and_potensi_actions(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake(function (HttpRequest $request) {
            $tStamp = $request->header('X-timestamp')[0] ?? null;

            if (str_contains($request->url(), '/prb/91141924/nosep/0301R0011117V000008')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'prb' => [
                            'noSRB' => '91141924',
                            'noSEP' => '0301R0011117V000008',
                            'peserta' => ['nama' => 'PASIEN UJI', 'noKartu' => '0001234567890'],
                        ],
                    ], $tStamp),
                ], 200);
            }

            if (str_contains($request->url(), '/PRB/insert')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'noSRB' => '91141924',
                        'tglSRB' => '2026-12-26',
                    ], $tStamp),
                ], 200);
            }

            if (str_contains($request->url(), '/PRB/Update')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload(['noSRB' => '91141924'], $tStamp),
                ], 200);
            }

            if (str_contains($request->url(), '/PRB/Delete')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([], $tStamp),
                ], 200);
            }

            if (str_contains($request->url(), '/prbpotensi/tahun/2026/bulan/12')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'list' => [
                            ['noKartu' => '0001234567890', 'nama' => 'PASIEN POTENSI'],
                        ],
                    ], $tStamp),
                ], 200);
            }

            return Http::response(['metaData' => ['code' => '404', 'message' => 'Not found']], 404);
        });

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'detail',
                'noSrb' => '91141924',
                'noSep' => '0301R0011117V000008',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('detail.noSRB', '91141924');

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'insert',
                'noSep' => '0301R0011117V000008',
                'noKartu' => '0001234567890',
                'alamat' => 'Jl. Uji No. 1',
                'email' => 'uji@example.test',
                'programPRB' => '01',
                'kodeDPJP' => '12345',
                'keterangan' => 'Kecukupan obat 30 hari',
                'saran' => 'Kontrol rutin ke FKTP',
                'obat' => [
                    ['kdObat' => '00196120924', 'signa1' => '1', 'signa2' => '1', 'jmlObat' => '30'],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.noSRB', '91141924');

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'update',
                'noSrb' => '91141924',
                'noSep' => '0301R0011117V000008',
                'alamat' => 'Jl. Uji No. 2',
                'email' => 'uji@example.test',
                'kodeDPJP' => '12345',
                'keterangan' => 'Update obat 30 hari',
                'saran' => 'Kontrol rutin',
                'obat' => [
                    ['kdObat' => '00196120924', 'signa1' => '2', 'signa2' => '1', 'jmlObat' => '60'],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'potensi',
                'tahun' => '2026',
                'bulan' => '12',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('list.0.nama', 'PASIEN POTENSI');

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'delete',
                'noSrb' => '91141924',
                'noSep' => '0301R0011117V000008',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);
    }

    public function test_prb_insert_validates_required_obat(): void
    {
        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->postJson('/vclaim/prb/action', [
                'action' => 'insert',
                'noSep' => '0301R0011117V000008',
                'noKartu' => '0001234567890',
                'alamat' => 'Jl. Uji No. 1',
                'email' => 'uji@example.test',
                'programPRB' => '01',
                'kodeDPJP' => '12345',
                'keterangan' => 'Keterangan',
                'saran' => 'Saran',
                'obat' => [],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['obat']);
    }

    public function test_referensi_search_supports_diagnosaprb_and_obatprb(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake(function (HttpRequest $request) {
            $tStamp = $request->header('X-timestamp')[0] ?? null;

            if (str_contains($request->url(), '/referensi/diagnosaprb')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'list' => [['kode' => '01', 'nama' => 'Diabetes Melitus']],
                    ], $tStamp),
                ], 200);
            }

            if (str_contains($request->url(), '/referensi/obatprb/metformin')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'list' => [['kode' => '00196120924', 'nama' => 'Metformin HCl 500 mg']],
                    ], $tStamp),
                ], 200);
            }

            return Http::response(['metaData' => ['code' => '404', 'message' => 'Not found']], 404);
        });

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/referensi/search', ['type' => 'diagnosaprb', 'q' => ''])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('items.0.kode', '01');

        $this->actingAs($user)
            ->postJson('/bpjs/vclaim/referensi/search', ['type' => 'obatprb', 'q' => 'metformin'])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('items.0.kode', '00196120924');
    }
}
