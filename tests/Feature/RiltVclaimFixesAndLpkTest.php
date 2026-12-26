<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanVclaim;
use App\Models\User;
use App\Support\BpjsTimestamp;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use LZCompressor\LZString;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RiltVclaimFixesAndLpkTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() === 'sqlite' && DB::connection()->getDatabaseName() === ':memory:') {
            $this->ensureSqliteTestTables();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Cache::put(BpjsTimestamp::CACHE_KEY, 0);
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

    private function makeVclaimUser(): User
    {
        $user = User::factory()->create([
            'username' => 'vclaim_fix_'.uniqid(),
            'phone' => '08123456789',
            'email_verified_at' => now(),
        ]);

        Permission::findOrCreate('bpjs-vclaim', 'web');
        $user->givePermissionTo('bpjs-vclaim');

        return $user;
    }

    private function seedVclaimConfig(): void
    {
        $config = PengaturanVclaim::first() ?? new PengaturanVclaim;
        $config->nama = 'Test VClaim Fixes';
        $config->kode = '12345';
        $config->baseUrl = 'https://example.test/vclaim-rest/';
        $config->authUrl = '';
        $config->userKey = 'test-user-key';
        $config->secretKey = 'test-secret-key';
        $config->save();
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

    public function test_referensi_kabupaten_and_all_lpk_tabs_work(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake(function (HttpRequest $request) {
            $this->assertFalse($request->hasHeader('decrypt_key'), 'Header decrypt_key tidak boleh terkirim ke BPJS');
            $this->assertStringNotContainsString('test-secret-key', json_encode($request->headers()));
            $tStamp = $request->header('X-timestamp')[0] ?? null;

            return Http::response([
                'metaData' => ['code' => '200', 'message' => 'OK'],
                'response' => $this->encryptVclaimPayload([
                    'list' => [['kode' => '01', 'nama' => 'Item Uji']],
                ], $tStamp),
            ], 200);
        });

        $cases = [
            ['type' => 'kabupaten', 'q' => '32'],
            ['type' => 'kelasrawat', 'q' => ''],
            ['type' => 'dokter_lpk', 'q' => 'Budi'],
            ['type' => 'spesialistik', 'q' => ''],
            ['type' => 'ruangrawat', 'q' => ''],
            ['type' => 'carakeluar', 'q' => ''],
            ['type' => 'pascapulang', 'q' => ''],
        ];

        foreach ($cases as $case) {
            $this->actingAs($user)
                ->postJson('/bpjs/vclaim/referensi/search', $case)
                ->assertOk()
                ->assertJsonPath('ok', true)
                ->assertJsonPath('items.0.kode', '01');
        }
    }

    public function test_surat_kontrol_list_by_tanggal_sends_tglawal_and_tglakhir(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake(function (HttpRequest $request) {
            $tStamp = $request->header('X-timestamp')[0] ?? null;
            if (str_contains($request->url(), 'ListRencanaKontrol/tglAwal/2026-12-01/tglAkhir/2026-12-26/filter/2')) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload([
                        'list' => [['noSuratKontrol' => '0301R0011226K000001']],
                    ], $tStamp),
                ], 200);
            }

            return Http::response(['metaData' => ['code' => '404', 'message' => 'Not found']], 404);
        });

        $this->actingAs($user)
            ->get('/bpjs/vclaim/surat-kontrol?formatfilter=2&tanggalAwal=2026-12-01&tanggalAkhir=2026-12-26')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('bpjs/vclaim/SuratKontrolIndex')
                ->where('errorMsg', null)
                ->has('suratkontrols', 1)
            );
    }

    public function test_lpk_insert_update_and_delete_endpoints(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake(function (HttpRequest $request) {
            $tStamp = $request->header('X-timestamp')[0] ?? null;
            if (
                str_contains($request->url(), '/LPK/insert') ||
                str_contains($request->url(), '/LPK/update') ||
                str_contains($request->url(), '/LPK/delete')
            ) {
                return Http::response([
                    'metaData' => ['code' => '200', 'message' => 'OK'],
                    'response' => $this->encryptVclaimPayload(['noSep' => '0301R0011226V000015'], $tStamp),
                ], 200);
            }

            return Http::response(['metaData' => ['code' => '404', 'message' => 'Not found']], 404);
        });

        $payload = [
            'noSep' => '0301R0011226V000015',
            'tglMasuk' => '2026-12-20',
            'tglKeluar' => '2026-12-22',
            'jaminan' => '1',
            'poli' => 'INT',
            'ruangRawat' => '1',
            'kelasRawat' => '1',
            'spesialistik' => '1',
            'caraKeluar' => '1',
            'kondisiPulang' => '1',
            'diagnosa' => [['kode' => 'A00.1', 'level' => '1']],
            'procedure' => [['kode' => '00.82']],
            'tindakLanjut' => '1',
            'DPJP' => '3',
        ];

        $this->actingAs($user)
            ->postJson('/lpk/insert', $payload)
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->actingAs($user)
            ->postJson('/lpk/update', $payload)
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->actingAs($user)
            ->deleteJson('/lpk', ['noSep' => '0301R0011226V000015'])
            ->assertOk()
            ->assertJsonPath('ok', true);
    }

    public function test_sep_update_pulang_requires_no_surat_meninggal_when_status_pulang_is_4(): void
    {
        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->post('/bpjs/vclaim/sep/update-pulang', [
                'noSep' => '0301R0011226V000015',
                'statusPulang' => '4',
                'tglPulang' => '2026-12-26',
                'noSuratMeninggal' => '123',
            ])
            ->assertSessionHasErrors('noSuratMeninggal');
    }
}
