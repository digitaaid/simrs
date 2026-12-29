<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class VclaimActivityLogTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        if (DB::connection()->getDriverName() === 'sqlite' && DB::connection()->getDatabaseName() === ':memory:') {
            $this->ensureSqliteTestTables();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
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

    private function makeAuthorizedUser(): User
    {
        $user = User::factory()->create([
            'username' => 'vclaim_log_'.uniqid(),
            'phone' => '081200000001',
        ]);

        Permission::findOrCreate('bpjs-vclaim', 'web');
        $user->givePermissionTo('bpjs-vclaim');

        return $user;
    }

    public function test_sep_page_query_logs_vclaim_activity(): void
    {
        $user = $this->makeAuthorizedUser();

        $this->actingAs($user)
            ->get(route('vclaim.sep', ['jenispelayanan' => '2', 'tanggal' => '2026-12-21']))
            ->assertOk();

        $log = ActivityLog::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('causer_id', $user->id)
            ->where('properties->action', 'sep_list')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertSame('2026-12-21', $log->properties->get('tanggal'));
        $this->assertSame('2', $log->properties->get('jenispelayanan'));
        $this->assertMatchesRegularExpression('/^(Berhasil|Gagal) memuat daftar SEP VClaim$/', $log->description);
    }

    public function test_sep_detail_logs_activity_without_sensitive_no_sep(): void
    {
        $user = $this->makeAuthorizedUser();
        $fakeNoSep = '0123R0011226V999999';

        $this->actingAs($user)
            ->postJson(route('vclaim.sep.detail'), ['noSep' => $fakeNoSep]);

        $log = ActivityLog::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('causer_id', $user->id)
            ->where('properties->action', 'sep_nomor')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringNotContainsString($fakeNoSep, $log->description);
        $this->assertStringNotContainsString($fakeNoSep, json_encode($log->properties));
    }

    public function test_referensi_search_and_test_koneksi_log_activity(): void
    {
        $user = $this->makeAuthorizedUser();

        $this->actingAs($user)
            ->postJson(route('vclaim.referensi.search'), ['type' => 'diagnosa', 'q' => 'A00']);

        $this->actingAs($user)
            ->postJson(route('pengaturan.vclaim.test-koneksi'));

        $refLog = ActivityLog::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('causer_id', $user->id)
            ->where('properties->action', 'ref_diagnosa')
            ->latest('id')
            ->first();

        $connLog = ActivityLog::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('causer_id', $user->id)
            ->where('properties->action', 'test_koneksi')
            ->latest('id')
            ->first();

        $this->assertNotNull($refLog);
        $this->assertMatchesRegularExpression('/^(Berhasil|Gagal) mencari referensi diagnosa VClaim$/', $refLog->description);

        $this->assertNotNull($connLog);
        $this->assertMatchesRegularExpression('/^(Berhasil|Gagal) test koneksi VClaim BPJS$/', $connLog->description);
    }

    public function test_peserta_search_does_not_leak_nomorkartu_in_activity_log(): void
    {
        $user = $this->makeAuthorizedUser();
        $fakeNoka = '0001234567890';

        $this->actingAs($user)
            ->get(route('vclaim.peserta.bpjs', [
                'tanggal' => '2026-12-21',
                'mode' => 'noka',
                'nomor' => $fakeNoka,
            ]))
            ->assertOk();

        $log = ActivityLog::query()
            ->where('log_name', 'bpjs-vclaim')
            ->where('causer_id', $user->id)
            ->where('properties->action', 'peserta_nomorkartu')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringNotContainsString($fakeNoka, $log->description);
        $this->assertStringNotContainsString($fakeNoka, json_encode($log->properties));
    }

    public function test_referensi_search_supports_all_vclaim_reference_types_and_kabupaten_uses_kodeprovinsi(): void
    {
        $user = $this->makeAuthorizedUser();

        $types = [
            'diagnosa' => 'A00',
            'poliklinik' => 'INT',
            'faskes' => 'RS',
            'dokter' => 'INT',
            'provinsi' => '',
            'kabupaten' => '32',
            'kecamatan' => '3201',
            'diagnosaprb' => '',
            'obatprb' => 'metformin',
            'procedure' => '01',
            'kelasrawat' => '',
            'dokter_lpk' => 'andi',
            'spesialistik' => '',
            'ruangrawat' => '',
            'carakeluar' => '',
            'pascapulang' => '',
        ];

        foreach ($types as $type => $q) {
            $response = $this->actingAs($user)
                ->postJson(route('vclaim.referensi.search'), ['type' => $type, 'q' => $q])
                ->assertOk();

            if ($type === 'kabupaten') {
                $this->assertStringNotContainsString('kodeprovinsi', (string) $response->json('message'));
            }
        }
    }
}
