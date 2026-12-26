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
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class RiltRujukanVclaimTest extends TestCase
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
            'username' => 'rujukan_'.uniqid(),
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
        $config = PengaturanVclaim::first();
        if (! $config) {
            $config = new PengaturanVclaim;
        }
        $config->nama = 'Test VClaim Rujukan';
        $config->kode = '12345';
        $config->baseUrl = 'https://example.test/vclaim-rest/';
        $config->authUrl = '';
        $config->userKey = 'test-user-key';
        $config->secretKey = 'test-secret-key';
        $config->save();

        return $config;
    }

    private function encryptVclaimPayload(
        array $payload,
        ?string $tStamp = null,
        string $consId = '12345',
        string $secretKey = 'test-secret-key',
    ): string {
        $tStamp = $tStamp ?? (string) BpjsTimestamp::nowTimestamp('https://example.test/vclaim-rest/');
        $key = $consId.$secretKey.$tStamp;
        $keyHash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $compressed = LZString::compressToEncodedURIComponent(json_encode($payload));

        return base64_encode(openssl_encrypt($compressed, 'AES-256-CBC', $keyHash, OPENSSL_RAW_DATA, $iv));
    }

    private function fakeVclaimResponder(array $data): \Closure
    {
        return function (HttpRequest $request) use ($data) {
            $tStamp = $request->header('x-timestamp')[0] ?? null;

            return Http::response([
                'metaData' => ['code' => '200', 'message' => 'OK'],
                'response' => $this->encryptVclaimPayload($data, $tStamp),
            ], 200);
        };
    }

    public function test_rujukan_page_renders_and_enforces_permission(): void
    {
        $unauthorized = $this->makeVclaimUser([]);
        $this->actingAs($unauthorized)->get(route('vclaim.rujukan'))->assertForbidden();

        $user = $this->makeVclaimUser();
        $this->actingAs($user)
            ->get(route('vclaim.rujukan'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('bpjs/vclaim/RujukanIndex'));
    }

    public function test_rujukan_insert_requires_poli_for_penuh_and_partial_but_allows_empty_for_balik_prb(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        // Tipe 0 (Penuh) tanpa poliRujukan harus 422
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.insert'), [
                'noSep' => '0301R0010321V000003',
                'tglRujukan' => '2026-12-26',
                'tglRencanaKunjungan' => '2026-12-27',
                'ppkDirujuk' => '03010402',
                'jnsPelayanan' => '2',
                'diagRujukan' => 'A15',
                'tipeRujukan' => '0',
                'poliRujukan' => '',
                'catatan' => 'test',
            ])
            ->assertStatus(422)
            ->assertJsonPath('ok', false);

        Http::fake([
            'https://example.test/vclaim-rest/Rujukan/2.0/insert' => $this->fakeVclaimResponder([
                'rujukan' => [
                    'noRujukan' => '0301R0011226B000001',
                ],
            ]),
        ]);

        // Tipe 2 (Balik PRB) boleh tanpa poliRujukan
        $fakeNoSep = '0301R0010321V999999';
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.insert'), [
                'noSep' => $fakeNoSep,
                'tglRujukan' => '2026-12-26',
                'tglRencanaKunjungan' => '2026-12-27',
                'ppkDirujuk' => '03010402',
                'jnsPelayanan' => '1',
                'diagRujukan' => 'A15',
                'tipeRujukan' => '2',
                'poliRujukan' => 'INT', // harus dikosongkan otomatis oleh backend
                'catatan' => 'balik prb',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.rujukan.noRujukan', '0301R0011226B000001');

        Http::assertSent(function (HttpRequest $request): bool {
            return $request->method() === 'POST'
                && str_ends_with($request->url(), 'Rujukan/2.0/insert')
                && data_get($request->data(), 'request.t_rujukan.poliRujukan') === '';
        });

        $log = Activity::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('properties->action', 'rujukan_insert')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringNotContainsString($fakeNoSep, json_encode($log->properties));
    }

    public function test_rujukan_update_delete_khusus_and_referensi_endpoints_work(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();

        Http::fake([
            'https://example.test/vclaim-rest/Rujukan/2.0/Update' => $this->fakeVclaimResponder(['rujukan' => ['noRujukan' => '0301R0011226B000002']]),
            'https://example.test/vclaim-rest/Rujukan/delete' => $this->fakeVclaimResponder(['status' => 'deleted']),
            'https://example.test/vclaim-rest/Rujukan/Keluar/*' => $this->fakeVclaimResponder(['rujukan' => ['noRujukan' => '0301R0011226B000002', 'nama' => 'Pasien Uji']]),
            'https://example.test/vclaim-rest/Rujukan/JumlahSEP/*' => $this->fakeVclaimResponder(['jumlahSEP' => '2']),
            'https://example.test/vclaim-rest/Rujukan/Khusus/List/*' => $this->fakeVclaimResponder(['rujukan' => [['idrujukan' => '98865', 'norujukan' => '0301U0331019P003283']]]),
            'https://example.test/vclaim-rest/Rujukan/Khusus/insert' => $this->fakeVclaimResponder(['rujukan' => ['norujukan' => '0301U0331019P003283']]),
            'https://example.test/vclaim-rest/Rujukan/Khusus/delete' => $this->fakeVclaimResponder(['status' => 'deleted']),
            'https://example.test/vclaim-rest/Rujukan/ListSpesialistik/*' => $this->fakeVclaimResponder(['list' => [['kodeSpesialis' => 'INT', 'namaSpesialis' => 'PENYAKIT DALAM']]]),
            'https://example.test/vclaim-rest/Rujukan/ListSarana/*' => $this->fakeVclaimResponder(['list' => [['kodeSarana' => '01', 'namaSarana' => 'ICU']]]),
        ]);

        // Update
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.update'), [
                'noRujukan' => '0301R0011226B000002',
                'tglRujukan' => '2026-12-26',
                'tglRencanaKunjungan' => '2026-12-28',
                'ppkDirujuk' => '03010402',
                'jnsPelayanan' => '2',
                'diagRujukan' => 'A15',
                'tipeRujukan' => '0',
                'poliRujukan' => 'INT',
                'catatan' => 'update',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Delete
        $this->actingAs($user)
            ->deleteJson(route('vclaim.rujukan.delete'), ['noRujukan' => '0301R0011226B000002'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Detail keluar
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.keluar.detail'), ['noRujukan' => '0301R0011226B000002'])
            ->assertOk()
            ->assertJsonPath('detail.noRujukan', '0301R0011226B000002');

        // Jumlah SEP
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.jumlah-sep'), [
                'jenisRujukan' => '1',
                'nomorRujukan' => '0301R0011226B000002',
            ])
            ->assertOk()
            ->assertJsonPath('data.jumlahSEP', '2');

        // Khusus list, insert, delete
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.khusus.list'), ['bulan' => 12, 'tahun' => 2026])
            ->assertOk()
            ->assertJsonPath('items.0.idrujukan', '98865');

        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.khusus.insert'), [
                'noRujukan' => '0301U0331019P003283',
                'diagnosa' => [['kode' => 'P;N18']],
                'procedure' => [['kode' => '39.95']],
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->actingAs($user)
            ->deleteJson(route('vclaim.rujukan.khusus.delete'), [
                'idRujukan' => '98865',
                'noRujukan' => '0301U0331019P003283',
            ])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Spesialistik & Sarana
        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.spesialistik'), [
                'ppkRujukan' => '0301R001',
                'tglRujukan' => '2026-12-26',
            ])
            ->assertOk()
            ->assertJsonPath('items.0.kodeSpesialis', 'INT');

        $this->actingAs($user)
            ->postJson(route('vclaim.rujukan.sarana'), [
                'ppkRujukan' => '0301R001',
            ])
            ->assertOk()
            ->assertJsonPath('items.0.kodeSarana', '01');
    }

    public function test_rujukan_keluar_print_returns_pdf_and_logs_without_sensitive_data(): void
    {
        $this->seedVclaimConfig();
        $user = $this->makeVclaimUser();
        $fakeNoRujukan = '0301R0011226B999888';

        Http::fake([
            'https://example.test/vclaim-rest/Rujukan/Keluar/*' => $this->fakeVclaimResponder([
                'rujukan' => [
                    'noRujukan' => $fakeNoRujukan,
                    'noSep' => '0301R0011226V000001',
                    'noKartu' => '0001234567890',
                    'nama' => 'Pasien Cetak Uji',
                    'tglRujukan' => '2026-12-26',
                    'tglRencanaKunjungan' => '2026-12-28',
                    'ppkDirujuk' => '03010402',
                    'namaPpkDirujuk' => 'RS Tujuan Uji',
                    'jnsPelayanan' => '2',
                    'diagRujukan' => 'A15',
                    'namaDiagRujukan' => 'Tuberculosis',
                    'tipeRujukan' => '0',
                    'namaTipeRujukan' => 'Penuh',
                    'poliRujukan' => 'INT',
                    'namaPoliRujukan' => 'PENYAKIT DALAM',
                    'catatan' => 'Catatan cetak',
                ],
            ]),
        ]);

        $response = $this->actingAs($user)
            ->get(route('vclaim.rujukan.keluar.print', ['noRujukan' => $fakeNoRujukan]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));

        $log = Activity::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('properties->action', 'rujukan_keluar_print')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringNotContainsString($fakeNoRujukan, json_encode($log->properties));

        $unauthorized = $this->makeVclaimUser([]);
        $this->actingAs($unauthorized)
            ->get(route('vclaim.rujukan.keluar.print', ['noRujukan' => $fakeNoRujukan]))
            ->assertForbidden();
    }
}
