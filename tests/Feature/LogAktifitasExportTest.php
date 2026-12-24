<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Exports\LogAktifitasExport;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class LogAktifitasExportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            $this->markTestSkipped('Test ini membutuhkan SQLite :memory: karena membangun ulang skema tabel.');
        }

        Schema::dropIfExists('activity_log');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('users');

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
            $table->softDeletes();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
        });

        Schema::create('model_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['permission_id', 'model_id', 'model_type']);
        });

        Schema::create('model_has_roles', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
        });

        Schema::create('role_has_permissions', function (Blueprint $table): void {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('activity_log', function (Blueprint $table): void {
            $table->bigIncrements('id');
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

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function createAdminUser(): User
    {
        $user = User::factory()->create([
            'username' => 'admin_export_'.uniqid(),
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        Permission::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $user->givePermissionTo('admin');

        return $user;
    }

    public function test_guest_cannot_export_log_aktifitas(): void
    {
        $response = $this->get('/log-aktifitas/export');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_export_log_aktifitas_as_excel_and_logs_audit_event(): void
    {
        Excel::fake();
        $this->travelTo(Carbon::parse('2026-12-22 10:15:30'));

        $admin = $this->createAdminUser();

        activity('TestExport')
            ->causedBy($admin)
            ->log('Berhasil pengujian export log aktifitas');

        $response = $this->actingAs($admin)->get('/log-aktifitas/export?search=pengujian+export&status=berhasil');

        $response->assertOk();

        Excel::assertDownloaded(
            'log-aktifitas-20261222-101530.xlsx',
            function (LogAktifitasExport $export): bool {
                $rows = $export->query()->get();

                return $rows->count() === 1
                    && $rows->first()->description === 'Berhasil pengujian export log aktifitas';
            }
        );

        $this->assertTrue(
            ActivityLog::query()
                ->where('log_name', 'Export - Log Aktifitas')
                ->where('causer_id', $admin->id)
                ->exists()
        );
    }

    public function test_admin_can_export_log_aktifitas_as_csv_with_date_filter(): void
    {
        Excel::fake();
        $this->travelTo(Carbon::parse('2026-12-22 10:15:30'));

        $admin = $this->createAdminUser();
        $today = Carbon::today()->format('Y-m-d');

        $oldLog = activity('TestExportOld')->causedBy($admin)->log('Log lama');
        $oldLog->created_at = Carbon::today()->subDays(10);
        $oldLog->save();

        activity('TestExportToday')->causedBy($admin)->log('Log hari ini');

        $response = $this->actingAs($admin)->get("/log-aktifitas/export?format=csv&activity=TestExportToday&mulai={$today}&akhir={$today}");

        $response->assertOk();

        Excel::assertDownloaded(
            'log-aktifitas-20261222-101530.csv',
            function (LogAktifitasExport $export): bool {
                $rows = $export->query()->get();

                return $rows->count() === 1
                    && $rows->first()->log_name === 'TestExportToday';
            }
        );
    }

    public function test_export_rejects_invalid_date_range(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get('/log-aktifitas/export?mulai=2026-12-22&akhir=2026-12-10');

        $response->assertSessionHasErrors('akhir');
    }

    public function test_export_sanitizes_formula_injection_values(): void
    {
        $admin = $this->createAdminUser();
        $log = activity('=CMD()')->causedBy($admin)->log('=SUM(A1:A2)');
        $log->load('causer');

        $export = new LogAktifitasExport(ActivityLog::query()->where('id', $log->id));
        $mapped = $export->map($log);

        $this->assertSame("'=CMD()", $mapped[3]);
        $this->assertSame("'=SUM(A1:A2)", $mapped[5]);
    }
}
