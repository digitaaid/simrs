<?php

namespace Tests\Feature;

use App\Models\PengaturanAntrian;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class PengaturanAntrianKredensialLogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            $this->markTestSkipped('Test ini membutuhkan SQLite :memory: karena membangun ulang skema tabel.');
        }

        Schema::dropIfExists('activity_log');
        Schema::create('activity_log', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableMorphs('subject', 'subject');
            $table->string('event')->nullable();
            $table->nullableMorphs('causer', 'causer');
            $table->json('properties')->nullable();
            $table->json('attribute_changes')->nullable();
            $table->uuid('batch_uuid')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device')->nullable();
            $table->string('browser')->nullable();
            $table->string('platform')->nullable();
            $table->timestamps();
            $table->index('log_name');
        });
    }

    private function makeUser(int $id, string $name = 'Tester BPJS', bool $allowed = true): User
    {
        $user = new class($allowed) extends User
        {
            public function __construct(private bool $allowed = false)
            {
                parent::__construct();
            }

            public function getRoleNames(): Collection
            {
                return collect();
            }

            public function getAllPermissions(): Collection
            {
                return $this->allowed ? collect(['bpjs-antrian']) : collect();
            }

            public function hasPermissionTo($permission, $guardName = null): bool
            {
                return $this->allowed && $permission === 'bpjs-antrian';
            }

            public function checkPermissionTo($permission, $guardName = null): bool
            {
                return $this->allowed && $permission === 'bpjs-antrian';
            }

            public function hasAnyRole(...$roles): bool
            {
                return false;
            }
        };
        $user->forceFill([
            'id' => $id,
            'name' => $name,
            'email' => "tester{$id}@example.com",
            'username' => "tester_bpjs_{$id}",
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        return $user;
    }

    public function test_it_logs_credential_view_and_copy_without_storing_secret_values(): void
    {
        $user = $this->makeUser(10, 'Budi Admin', true);

        $this->actingAs($user)
            ->postJson('/bpjs/antrian/pengaturan/log-kredensial', [
                'field' => 'userKey',
                'action' => 'lihat',
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->actingAs($user)
            ->postJson('/bpjs/antrian/pengaturan/log-kredensial', [
                'field' => 'secretKey',
                'action' => 'salin',
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $logs = Activity::query()
            ->where('log_name', 'Akses Kredensial Antrian BPJS')
            ->where('causer_id', $user->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $logs);
        $this->assertSame('User Budi Admin telah melihat User Key Antrian BPJS', $logs[0]->description);
        $this->assertSame('User Budi Admin telah menyalin Secret Key Antrian BPJS', $logs[1]->description);
        $this->assertSame('userKey', $logs[0]->properties->get('field'));
        $this->assertSame('lihat', $logs[0]->properties->get('action'));
        $this->assertSame('secretKey', $logs[1]->properties->get('field'));
        $this->assertSame('salin', $logs[1]->properties->get('action'));
    }

    public function test_it_forbids_user_without_bpjs_antrian_permission(): void
    {
        $user = $this->makeUser(11, 'User Tanpa Izin', false);

        $this->actingAs($user)
            ->postJson('/bpjs/antrian/pengaturan/log-kredensial', [
                'field' => 'userKey',
                'action' => 'lihat',
            ])
            ->assertForbidden();

        $this->assertSame(0, Activity::query()->count());
    }

    public function test_it_validates_field_and_action(): void
    {
        $user = $this->makeUser(12, 'Tester Validasi', true);

        $this->actingAs($user)
            ->postJson('/bpjs/antrian/pengaturan/log-kredensial', [
                'field' => 'invalidField',
                'action' => 'hapus',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['field', 'action']);

        $this->assertSame(0, Activity::query()->count());
    }

    public function test_it_reveals_credential_only_for_super_admin_and_logs_access(): void
    {
        Schema::dropIfExists('pengaturan_antrians');
        Schema::create('pengaturan_antrians', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('nama')->nullable();
            $table->string('kode')->nullable();
            $table->string('baseUrl')->nullable();
            $table->string('authUrl')->nullable();
            $table->string('userKey')->nullable();
            $table->string('secretKey')->nullable();
            $table->boolean('syncron_antrian')->default(false);
            $table->timestamps();
        });

        PengaturanAntrian::query()->create([
            'nama' => 'RSU Uji',
            'kode' => '12345',
            'baseUrl' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs',
            'authUrl' => '',
            'userKey' => 'SECRET-USER-KEY',
            'secretKey' => 'SECRET-KEY-999',
            'syncron_antrian' => false,
        ]);

        $regularUser = $this->makeUser(13, 'Staf BPJS', true);
        $this->actingAs($regularUser)
            ->postJson('/bpjs/antrian/pengaturan/reveal-kredensial', [
                'field' => 'userKey',
                'action' => 'lihat',
            ])
            ->assertForbidden();

        $superAdmin = new class extends User
        {
            public function getRoleNames(): Collection
            {
                return collect(['Super Admin']);
            }

            public function getAllPermissions(): Collection
            {
                return collect(['bpjs-antrian']);
            }

            public function hasPermissionTo($permission, $guardName = null): bool
            {
                return $permission === 'bpjs-antrian';
            }

            public function checkPermissionTo($permission, $guardName = null): bool
            {
                return $permission === 'bpjs-antrian';
            }

            public function hasAnyRole(...$roles): bool
            {
                $flat = collect($roles)->flatten()->all();

                return in_array('Super Admin', $flat, true);
            }
        };
        $superAdmin->forceFill([
            'id' => 14,
            'name' => 'Super Admin Uji',
            'email' => 'sa14@example.com',
            'username' => 'sa_14',
            'phone' => '081234567891',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($superAdmin)
            ->postJson('/bpjs/antrian/pengaturan/reveal-kredensial', [
                'field' => 'userKey',
                'action' => 'lihat',
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'field' => 'userKey',
                'value' => 'SECRET-USER-KEY',
            ]);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'Akses Kredensial Antrian BPJS',
            'causer_id' => 14,
        ]);
    }
}
