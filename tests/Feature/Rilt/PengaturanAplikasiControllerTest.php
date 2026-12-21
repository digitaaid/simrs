<?php

declare(strict_types=1);

namespace Tests\Feature\Rilt;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PengaturanAplikasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() === 'sqlite' && config('database.connections.sqlite.database') === ':memory:') {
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
                $table->string('phone')->nullable();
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

        if (! Schema::hasTable('pengaturans')) {
            Schema::create('pengaturans', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('nama_panjang')->nullable();
                $table->string('badan_hukum')->nullable();
                $table->string('kode_faskes')->nullable();
                $table->string('no_izin_sarana')->nullable();
                $table->string('tagline')->nullable();
                $table->text('alamat')->nullable();
                $table->string('alamat_baris_2')->nullable();
                $table->string('kota')->nullable();
                $table->string('telepon')->nullable();
                $table->string('whatsapp')->nullable();
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->string('kop_baris_kontak')->nullable();
                $table->boolean('landing_page_aktif')->default(true);
                $table->string('anjungan_color')->nullable();
                $table->string('logo_icon')->nullable();
                $table->string('logo_kop')->nullable();
                $table->string('logo_karcis')->nullable();
                $table->string('auth_img')->nullable();
                $table->string('anjungan_qr')->nullable();
                $table->string('anjungan_img_info')->nullable();
                $table->timestamps();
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
                $table->uuid('batch_uuid')->nullable();
                $table->timestamps();
            });
        }
    }

    public function test_admin_can_upload_branding_images_via_rilt_pengaturan_aplikasi(): void
    {
        Storage::fake(Pengaturan::IMAGE_DISK);

        Permission::findOrCreate('admin', 'web');
        $user = User::factory()->create([
            'username' => 'admin_pengaturan_'.uniqid(),
            'phone' => '081234567890',
        ]);
        $user->givePermissionTo('admin');

        $response = $this->actingAs($user)
            ->from('/rilt/pengaturan-aplikasi')
            ->post('/rilt/pengaturan-aplikasi', [
                'nama' => 'Klinik Kita Sehat',
                'email' => 'info@klinikkitasehat.com',
                'landing_page_aktif' => true,
                'logo_icon' => UploadedFile::fake()->image('logo_icon.png', 128, 128),
                'logo_kop' => UploadedFile::fake()->image('logo_kop.png', 256, 128),
                'logo_karcis' => UploadedFile::fake()->image('logo_karcis.png', 128, 128),
                'auth_img' => UploadedFile::fake()->image('auth_img.jpg', 800, 600),
            ]);

        $response->assertRedirect('/rilt/pengaturan-aplikasi');
        $response->assertSessionHas('success');
        $response->assertSessionHasNoErrors();

        $pengaturan = Pengaturan::first();
        $this->assertNotNull($pengaturan);

        foreach (['logo_icon', 'logo_kop', 'logo_karcis', 'auth_img'] as $field) {
            $filename = $pengaturan->{$field};
            $this->assertNotEmpty($filename, "Field {$field} should be saved.");
            Storage::disk(Pengaturan::IMAGE_DISK)->assertExists(Pengaturan::IMAGE_DIRECTORY.'/'.$filename);
        }
    }
}
