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
            '/rilt/bpjs/antrian/refpoliklinik' => 'bpjs/antrian/RefPoliklinikIndex',
            '/rilt/bpjs/antrian/refdokter' => 'bpjs/antrian/RefDokterIndex',
            '/rilt/bpjs/antrian/refjadwaldokter' => 'bpjs/antrian/RefJadwalDokterIndex',
            '/rilt/bpjs/antrian/refpoliklinik-fingerprint' => 'bpjs/antrian/RefPoliklinikFingerprintIndex',
            '/rilt/bpjs/antrian/refpeserta-fingerprint' => 'bpjs/antrian/RefPesertaFingerprintIndex',
            '/rilt/bpjs/antrian/listtaskid' => 'bpjs/antrian/ListTaskidIndex',
            '/rilt/bpjs/antrian/dashboardtanggal' => 'bpjs/antrian/DashboardTanggalIndex',
            '/rilt/bpjs/antrian/dashboardbulan' => 'bpjs/antrian/DashboardBulanIndex',
            '/rilt/bpjs/antrian/antreantanggal' => 'bpjs/antrian/AntreanTanggalIndex',
            '/rilt/bpjs/antrian/antreankodebooking/*' => 'bpjs/antrian/AntreanKodebookingIndex',
            '/rilt/bpjs/antrian/antreanbelumlayani' => 'bpjs/antrian/AntreanBelumLayaniIndex',
            '/rilt/bpjs/antrian/antreandokter' => 'bpjs/antrian/AntreanDokterIndex',
            '/rilt/bpjs/antrian/pengaturan' => 'bpjs/antrian/PengaturanAntrianIndex',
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
        $this->actingAs($user)->get('/rilt/bpjs/antrian/pengaturan')->assertForbidden();
    }

    public function test_can_save_pengaturan_antrian_bpjs(): void
    {
        $user = $this->makeBpjsUser();

        $this->actingAs($user)
            ->post('/rilt/bpjs/antrian/pengaturan', [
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
    }
}
