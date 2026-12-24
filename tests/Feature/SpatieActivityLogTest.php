<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Dashboard\LogIndex;
use App\Models\ActivityLog;
use App\Models\HasilLaboratorium;
use App\Models\Pasien;
use App\Models\PengaturanSatuSehat;
use App\Models\SatuanKemasan;
use App\Models\Soap;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SpatieActivityLogTest extends TestCase
{
    use DatabaseTransactions;

    public function test_manual_spatie_activity_logs_device_metadata_and_causer(): void
    {
        $user = User::factory()->create(['username' => 'test_'.uniqid(), 'phone' => '081200000000']);

        $this->actingAs($user);
        request()->headers->set('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36');

        $logged = activity('Test Aktivitas')
            ->causedBy($user)
            ->log('Berhasil menguji Spatie activity log');

        $this->assertInstanceOf(ActivityLog::class, $logged);
        $this->assertSame('Test Aktivitas', $logged->log_name);
        $this->assertSame('Berhasil menguji Spatie activity log', $logged->description);
        $this->assertSame($user->id, $logged->causer_id);
        $this->assertSame(User::class, $logged->causer_type);
        $this->assertNotNull($logged->ip_address);
        $this->assertNotNull($logged->user_agent);
        $this->assertNotNull($logged->browser);
        $this->assertNotNull($logged->platform);
    }

    public function test_model_logs_activity_with_dirty_changes_and_excludes_sensitive_erm_attributes(): void
    {
        $user = User::factory()->create(['username' => 'test_'.uniqid(), 'phone' => '081200000000']);
        $this->actingAs($user);

        $satuan = SatuanKemasan::create([
            'nama' => 'Box Uji',
        ]);

        $satuan->update([
            'nama' => 'Box Uji Updated',
        ]);

        $updateLog = ActivityLog::query()
            ->where('subject_type', SatuanKemasan::class)
            ->where('subject_id', $satuan->id)
            ->where('event', 'updated')
            ->latest('id')
            ->first();

        $this->assertNotNull($updateLog);
        $this->assertSame('DB - Satuan & Kemasan Obat', $updateLog->log_name);
        $changes = $updateLog->attribute_changes?->toArray() ?? [];
        $this->assertSame('Box Uji', $changes['old']['nama'] ?? null);
        $this->assertSame('Box Uji Updated', $changes['attributes']['nama'] ?? null);

        $pasien = Pasien::create([
            'norm' => '99999999',
            'nama' => 'Pasien Uji',
            'nik' => '3201010101010001',
            'nohp' => '081234567890',
            'alamat' => 'Jl. Rahasia No. 1',
            'jenis_identitas' => 'KTP',
            'bahasa' => 'Indonesia',
            'user' => $user->id,
            'pic' => $user->name,
        ]);

        $pasienLog = ActivityLog::query()
            ->where('subject_type', Pasien::class)
            ->where('subject_id', $pasien->id)
            ->where('event', 'created')
            ->latest('id')
            ->first();

        $this->assertNotNull($pasienLog);
        $pasienAttrs = $pasienLog->attribute_changes?->toArray()['attributes'] ?? [];
        $this->assertArrayNotHasKey('nik', $pasienAttrs);
        $this->assertArrayNotHasKey('norm', $pasienAttrs);
        $this->assertArrayNotHasKey('nohp', $pasienAttrs);
        $this->assertArrayNotHasKey('alamat', $pasienAttrs);

        $soap = Soap::create([
            'kunjungan_id' => 999999,
            'tanggal' => now(),
            'ppa' => 'Dokter',
            'subject' => 'Demam 2 hari',
            'assesment' => 'Observasi febris',
            'user' => $user->id,
            'pic' => $user->name,
        ]);

        $soap->update([
            'subject' => 'Demam 3 hari, batuk',
            'assesment' => 'ISPA',
        ]);

        $soapUpdateLog = ActivityLog::query()
            ->where('subject_type', Soap::class)
            ->where('subject_id', $soap->id)
            ->where('event', 'updated')
            ->latest('id')
            ->first();

        $this->assertNotNull($soapUpdateLog);
        $soapChanges = $soapUpdateLog->attribute_changes?->toArray() ?? [];
        $this->assertSame('Demam 2 hari', $soapChanges['old']['subject'] ?? null);
        $this->assertSame('Demam 3 hari, batuk', $soapChanges['attributes']['subject'] ?? null);
        $this->assertSame('Observasi febris', $soapChanges['old']['assesment'] ?? null);
        $this->assertSame('ISPA', $soapChanges['attributes']['assesment'] ?? null);
    }

    public function test_log_aktifitas_and_log_index_livewire_components_render(): void
    {
        $user = User::factory()->create([
            'username' => 'test_'.uniqid(),
            'phone' => '081200000000',
            'email_verified_at' => now(),
        ]);
        Permission::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $user->givePermissionTo('admin');
        $this->actingAs($user);

        activity('Login Berhasil')
            ->causedBy($user)
            ->log('Berhasil login untuk uji UI');

        $this->get(route('rilt.log-aktifitas.index'))
            ->assertOk()
            ->assertSee('Login Berhasil');

        Livewire::withoutLazyLoading()
            ->test(LogIndex::class)
            ->assertStatus(200)
            ->assertSee('Login Berhasil');
    }

    public function test_newly_audited_models_log_activity_without_leaking_secrets_or_clinical_results(): void
    {
        $user = User::factory()->create(['username' => 'test_'.uniqid(), 'phone' => '081200000000']);
        $this->actingAs($user);

        $userLog = ActivityLog::query()
            ->where('subject_type', User::class)
            ->where('subject_id', $user->id)
            ->where('event', 'created')
            ->latest('id')
            ->first();

        $this->assertNotNull($userLog);
        $this->assertSame('DB - Pengguna', $userLog->log_name);
        $userAttrs = $userLog->attribute_changes?->toArray()['attributes'] ?? [];
        $this->assertArrayNotHasKey('password', $userAttrs);
        $this->assertArrayNotHasKey('two_factor_secret', $userAttrs);

        $ss = PengaturanSatuSehat::create([
            'nama' => 'RS Uji Audit',
            'kode' => 'ORG-TEST',
            'userKey' => 'client-id-rahasia',
            'secretKey' => 'client-secret-rahasia',
        ]);

        $ssLog = ActivityLog::query()
            ->where('subject_type', PengaturanSatuSehat::class)
            ->where('subject_id', $ss->id)
            ->where('event', 'created')
            ->latest('id')
            ->first();

        $this->assertNotNull($ssLog);
        $ssAttrs = $ssLog->attribute_changes?->toArray()['attributes'] ?? [];
        $this->assertArrayNotHasKey('userKey', $ssAttrs);
        $this->assertArrayNotHasKey('secretKey', $ssAttrs);

        $lab = HasilLaboratorium::create([
            'nama' => 'Pasien Uji Lab',
            'norm' => '99999998',
            'nik' => '3201010101010002',
            'tanggal' => now()->toDateString(),
            'filename' => 'lab-uji.pdf',
            'fileurl' => '/storage/lab-uji.pdf',
            'pemeriksaan' => 'Darah Lengkap Rahasia',
            'hasil' => 'Hb 12.5 Rahasia',
            'user' => (string) $user->id,
            'pic' => $user->name,
        ]);

        $labLog = ActivityLog::query()
            ->where('subject_type', HasilLaboratorium::class)
            ->where('subject_id', $lab->id)
            ->where('event', 'created')
            ->latest('id')
            ->first();

        $this->assertNotNull($labLog);
        $labAttrs = $labLog->attribute_changes?->toArray()['attributes'] ?? [];
        $this->assertArrayNotHasKey('nik', $labAttrs);
        $this->assertArrayNotHasKey('norm', $labAttrs);
        $this->assertArrayNotHasKey('pemeriksaan', $labAttrs);
        $this->assertArrayNotHasKey('hasil', $labAttrs);
    }
}
