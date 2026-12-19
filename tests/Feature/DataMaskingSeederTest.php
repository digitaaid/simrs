<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Integration;
use App\Models\Pasien;
use App\Models\User;
use App\Services\DataMaskingService;
use Database\Seeders\DataMaskingSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class DataMaskingSeederTest extends TestCase
{
    use DatabaseTransactions;

    public function test_data_masking_service_refuses_to_run_in_production(): void
    {
        $originalEnv = app()->environment();
        app()->detectEnvironment(static fn (): string => 'production');

        try {
            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('production');

            app(DataMaskingService::class)->maskAll();
        } finally {
            app()->detectEnvironment(static fn (): string => $originalEnv);
        }
    }

    public function test_data_masking_seeder_anonymizes_pii_and_credentials_in_non_production(): void
    {
        $user = User::factory()->create([
            'name' => 'Dr. Rahasia Asli',
            'username' => 'rahasia_'.uniqid(),
            'email' => 'rahasia_'.uniqid().'@klinik.id',
            'phone' => '081299998888',
            'two_factor_secret' => 'SECRET2FA',
            'two_factor_recovery_codes' => '["code-1","code-2"]',
            'remember_token' => 'token-rahasia',
        ]);

        $norm = 'RM'.random_int(100000, 999999);
        $pasien = Pasien::create([
            'norm' => $norm,
            'nama' => 'Budi Santoso Asli',
            'nik' => '3275011234567890',
            'nomorkartu' => '0001234567890',
            'nohp' => '081377776666',
            'email' => 'budi.asli@example.com',
            'alamat' => 'Jl. Merdeka Asli No. 99',
            'user' => (string) $user->id,
            'pic' => 'Tester',
        ]);

        $integration = null;
        if (Schema::hasTable('integrations')) {
            $integration = Integration::create([
                'slug' => 'satusehat-test-'.uniqid(),
                'name' => 'SATUSEHAT Test',
                'user_id' => 'real-client-id',
                'user_key' => 'real-user-key',
                'secret_key' => 'real-secret-key',
                'user' => (string) $user->id,
                'pic' => 'Tester',
            ]);
        }

        $this->seed(DataMaskingSeeder::class);

        $pasien->refresh();
        $this->assertSame($norm, $pasien->norm);
        $this->assertSame("Pasien Demo {$pasien->id}", $pasien->nama);
        $this->assertSame(sprintf('3201%012d', $pasien->id), $pasien->nik);
        $this->assertSame(sprintf('0001%09d', $pasien->id), $pasien->nomorkartu);
        $this->assertSame(sprintf('0812%08d', $pasien->id), $pasien->nohp);
        $this->assertSame("pasien{$pasien->id}@masked.simrs.local", $pasien->email);
        $this->assertSame("Jl. Simulasi Non-Produksi No. {$pasien->id}", $pasien->alamat);

        $user->refresh();
        $this->assertSame("Pengguna Non-Prod {$user->id}", $user->name);
        $this->assertSame("user{$user->id}@masked.simrs.local", $user->email);
        $this->assertSame(sprintf('0811%08d', $user->id), $user->phone);
        $this->assertNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_recovery_codes);
        $this->assertNull($user->remember_token);

        if ($integration !== null) {
            $integration->refresh();
            $this->assertSame("MASKED_USER_{$integration->id}", $integration->user_id);
            $this->assertSame("MASKED_USER_KEY_{$integration->id}", $integration->user_key);
            $this->assertSame("MASKED_SECRET_KEY_{$integration->id}", $integration->secret_key);
        }

        $log = ActivityLog::query()
            ->where('log_name', 'security')
            ->where('description', 'Menjalankan data masking non-produksi')
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $logJson = json_encode($log->properties);
        $this->assertStringNotContainsString('3275011234567890', (string) $logJson);
        $this->assertStringNotContainsString('Budi Santoso Asli', (string) $logJson);
        $this->assertStringNotContainsString('real-secret-key', (string) $logJson);
    }
}
