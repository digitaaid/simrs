<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltAnjunganAntrianTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() === 'sqlite' && DB::connection()->getDatabaseName() === ':memory:') {
            $this->ensureSqliteTestTables();
        }
    }

    private function ensureSqliteTestTables(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('username')->unique();
                $table->string('email')->unique();
                $table->string('phone');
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
                $table->nullableMorphs('subject', 'subject');
                $table->string('event')->nullable();
                $table->nullableMorphs('causer', 'causer');
                $table->json('attribute_changes')->nullable();
                $table->json('properties')->nullable();
                $table->string('ip_address')->nullable();
                $table->text('user_agent')->nullable();
                $table->string('device')->nullable();
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('antrians')) {
            Schema::create('antrians', function (Blueprint $table): void {
                $table->id();
                $table->string('kodebooking')->unique();
                $table->string('nomorantrean')->nullable();
                $table->string('jenispasien')->nullable();
                $table->string('tanggalperiksa')->nullable();
                $table->string('kodepoli')->nullable();
                $table->string('namapoli')->nullable();
                $table->string('kodedokter')->nullable();
                $table->string('namadokter')->nullable();
                $table->string('jampraktek')->nullable();
                $table->integer('taskid')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('jadwal_dokters')) {
            Schema::create('jadwal_dokters', function (Blueprint $table): void {
                $table->id();
                $table->integer('hari')->nullable();
                $table->string('kodepoli')->nullable();
                $table->string('namapoli')->nullable();
                $table->string('kodesubspesialis')->nullable();
                $table->string('namasubspesialis')->nullable();
                $table->string('kodedokter')->nullable();
                $table->string('namadokter')->nullable();
                $table->string('jampraktek')->nullable();
                $table->boolean('libur')->default(false);
                $table->integer('kapasitas')->nullable();
                $table->integer('kuota_jkn')->nullable();
                $table->integer('kuota_nonjkn')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function createAuthorizedUser(): User
    {
        $permission = Permission::firstOrCreate([
            'name' => 'rajal-pendaftaran',
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create([
            'username' => 'anjungan_rilt_'.uniqid(),
            'phone' => '081234567890',
        ]);
        $user->givePermissionTo($permission);

        return $user;
    }

    public function test_anjungan_main_page_points_to_rilt_subroutes(): void
    {
        $user = $this->createAuthorizedUser();

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/AnjunganAntrian')
                ->where('urls.mandiri', route('rilt.anjunganantrian.mandiri'))
                ->where('urls.bpjs', route('rilt.anjunganantrian.bpjs'))
                ->where('urls.umum', route('rilt.anjunganantrian.umum', ['jenispasien' => 'NON-JKN']))
                ->where('urls.checkin', route('rilt.anjunganantrian.checkin'))
                ->where('urls.test', route('rilt.anjunganantrian.test'))
            );
    }

    public function test_anjungan_rilt_subpages_render_correctly(): void
    {
        $user = $this->createAuthorizedUser();

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.bpjs'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianBpjs'));

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.umum'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianUmum'));

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.create', [
                'pasienbaru' => 1,
                'jenispasien' => 'NON-JKN',
                'tanggalperiksa' => now()->format('Y-m-d'),
            ]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianCreate'));

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.mandiri'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianMandiri'));

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.checkin'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianCheckin'));

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.test'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('portal/AnjunganAntrianTest'));
    }

    public function test_anjungan_rilt_requires_permission(): void
    {
        $user = User::factory()->create([
            'username' => 'no_perm_'.uniqid(),
            'phone' => '081234567891',
        ]);

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.mandiri'))
            ->assertForbidden();
    }

    public function test_checkin_lookup_reports_not_found_for_unknown_booking(): void
    {
        $user = $this->createAuthorizedUser();

        $this->actingAs($user)
            ->get(route('rilt.anjunganantrian.checkin', ['kodebooking' => 'TIDAKADA9999']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/AnjunganAntrianCheckin')
                ->where('notFound', true)
                ->where('antrian', null)
            );
    }

    public function test_jadwal_by_poli_returns_json(): void
    {
        $user = $this->createAuthorizedUser();

        $this->actingAs($user)
            ->getJson(route('rilt.anjunganantrian.mandiri.jadwal', ['kodepoli' => 'NONEXIST']))
            ->assertOk()
            ->assertJsonStructure(['jadwals']);
    }
}
