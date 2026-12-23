<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanAntrian;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltBatchTwoBpjsTest extends TestCase
{
    use DatabaseTransactions;

    private function makeBpjsUser(array $permissions = ['bpjs-antrian']): User
    {
        $user = User::factory()->create([
            'username' => 'bpjs_'.uniqid(),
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

    public function test_bpjs_antrian_user_can_open_aplicares_and_antrian_pages(): void
    {
        $user = $this->makeBpjsUser();

        Cache::put('bpjs_aplicares_ref_kelas', ['list' => [], 'totalitems' => 0], 60);
        Cache::put('bpjs_antrian_ref_poli', [], 60);
        Cache::put('bpjs_antrian_ref_dokter', [], 60);
        Cache::put('bpjs_antrian_ref_poli_fp', [], 60);

        $pages = [
            '/rilt/bpjs/aplicare/refkelas' => 'bpjs/aplicares/ReferensiKelasIndex',
            '/rilt/bpjs/aplicare/ketersediaankamar' => 'bpjs/aplicares/KetersediaanKamarIndex',
            '/bpjs/antrian/refpoliklinik' => 'bpjs/antrian/RefPoliklinikIndex',
            '/bpjs/antrian/refdokter' => 'bpjs/antrian/RefDokterIndex',
            '/bpjs/antrian/refjadwaldokter' => 'bpjs/antrian/RefJadwalDokterIndex',
            '/bpjs/antrian/refpoliklinik-fingerprint' => 'bpjs/antrian/RefPoliklinikFingerprintIndex',
            '/bpjs/antrian/refpeserta-fingerprint' => 'bpjs/antrian/RefPesertaFingerprintIndex',
            '/bpjs/antrian/listtaskid' => 'bpjs/antrian/ListTaskidIndex',
            '/bpjs/antrian/dashboardtanggal' => 'bpjs/antrian/DashboardTanggalIndex',
            '/bpjs/antrian/dashboardbulan' => 'bpjs/antrian/DashboardBulanIndex',
            '/bpjs/antrian/antreantanggal' => 'bpjs/antrian/AntreanTanggalIndex',
            '/bpjs/antrian/antreankodebooking' => 'bpjs/antrian/AntreanKodebookingIndex',
            '/bpjs/antrian/antreankodebooking/BOOK01' => 'bpjs/antrian/AntreanKodebookingIndex',
            '/bpjs/antrian/antreanbelumlayani' => 'bpjs/antrian/AntreanBelumLayaniIndex',
            '/bpjs/antrian/antreandokter' => 'bpjs/antrian/AntreanDokterIndex',
            '/bpjs/antrian/pengaturan' => 'bpjs/antrian/PengaturanAntrianIndex',
        ];

        foreach ($pages as $url => $component) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }
    }

    public function test_unauthorized_user_is_forbidden_from_bpjs_aplicares_and_antrian(): void
    {
        $user = $this->makeBpjsUser([]);

        $this->actingAs($user)->get('/rilt/bpjs/aplicare/refkelas')->assertForbidden();
        $this->actingAs($user)->get('/bpjs/antrian/pengaturan')->assertForbidden();
    }

    public function test_can_save_pengaturan_antrian_bpjs(): void
    {
        $user = $this->makeBpjsUser();

        $this->actingAs($user)
            ->post('/bpjs/antrian/pengaturan', [
                'nama' => 'RSU Uji',
                'kode' => '12345',
                'baseUrl' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs',
                'authUrl' => '',
                'userKey' => 'ukey',
                'secretKey' => 'skey',
                'syncron_antrian' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas(PengaturanAntrian::class, [
            'kode' => '12345',
            'nama' => 'RSU Uji',
        ]);

        // Saat kredensial sudah ada, submit kosong tidak boleh menimpa nilai lama.
        $this->actingAs($user)
            ->post('/bpjs/antrian/pengaturan', [
                'nama' => 'RSU Uji Update',
                'kode' => '12345',
                'baseUrl' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs',
                'authUrl' => '',
                'userKey' => '',
                'secretKey' => '',
                'syncron_antrian' => true,
            ])
            ->assertRedirect();

        $saved = PengaturanAntrian::query()->where('kode', '12345')->firstOrFail();
        $this->assertSame('RSU Uji Update', $saved->nama);
        $this->assertSame('ukey', $saved->userKey);
        $this->assertSame('skey', $saved->secretKey);
    }

    public function test_pengaturan_antrian_masks_credentials_on_initial_render(): void
    {
        $user = $this->makeBpjsUser();
        PengaturanAntrian::query()->delete();
        PengaturanAntrian::query()->create([
            'nama' => 'RSU Rahasia',
            'kode' => '99999',
            'baseUrl' => 'https://apijkn.bpjs-kesehatan.go.id/antreanrs',
            'authUrl' => '',
            'userKey' => 'SUPER-SECRET-USER-KEY',
            'secretKey' => 'SUPER-SECRET-KEY-VALUE',
            'syncron_antrian' => true,
        ]);

        $this->actingAs($user)
            ->get('/bpjs/antrian/pengaturan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('bpjs/antrian/PengaturanAntrianIndex')
                ->where('pengaturan.userKey', '')
                ->where('pengaturan.secretKey', '')
                ->where('credentials.hasUserKey', true)
                ->where('credentials.hasSecretKey', true)
                ->where('credentials.canReveal', false)
            );

        $this->actingAs($user)
            ->postJson('/bpjs/antrian/pengaturan/reveal-kredensial', [
                'field' => 'userKey',
                'action' => 'lihat',
            ])
            ->assertForbidden();
    }
}
