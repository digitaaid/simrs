<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanVclaim;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltBatchThreeVclaimTest extends TestCase
{
    use DatabaseTransactions;

    private function makeVclaimUser(array $permissions = ['bpjs-vclaim']): User
    {
        $user = User::factory()->create([
            'username' => 'vclaim_'.uniqid(),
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

    public function test_bpjs_vclaim_user_can_open_all_vclaim_pages(): void
    {
        $user = $this->makeVclaimUser();

        $pages = [
            '/lpk' => 'bpjs/vclaim/LpkIndex',
            '/bpjs/vclaim/monitoring-data-kunjungan' => 'bpjs/vclaim/MonitoringDataKunjunganIndex',
            '/bpjs/vclaim/monitoring-data-klaim' => 'bpjs/vclaim/MonitoringDataKlaimIndex',
            '/bpjs/vclaim/monitoring-pelayanan-peserta' => 'bpjs/vclaim/MonitoringPelayananPesertaIndex',
            '/bpjs/vclaim/monitoring-klaim-jasa-raharja' => 'bpjs/vclaim/MonitoringKlaimJasaRaharjaIndex',
            '/bpjs/vclaim/peserta-bpjs' => 'bpjs/vclaim/PesertaBpjsIndex',
            '/vclaim/prb' => 'bpjs/vclaim/PrbIndex',
            '/bpjs/vclaim/referensi' => 'bpjs/vclaim/ReferensiIndex',
            '/bpjs/vclaim/surat-kontrol' => 'bpjs/vclaim/SuratKontrolIndex',
            '/bpjs/vclaim/rujukan' => 'bpjs/vclaim/RujukanIndex',
            '/bpjs/vclaim/sep' => 'bpjs/vclaim/SepIndex',
            '/bpjs/vclaim/pengaturan' => 'bpjs/vclaim/PengaturanVclaimIndex',
        ];

        foreach ($pages as $url => $component) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }
    }

    public function test_unauthorized_user_is_forbidden_from_vclaim_pages(): void
    {
        $user = $this->makeVclaimUser([]);

        $this->actingAs($user)->get('/bpjs/vclaim/sep')->assertForbidden();
        $this->actingAs($user)->get('/bpjs/vclaim/pengaturan')->assertForbidden();
    }

    public function test_can_save_pengaturan_vclaim_bpjs(): void
    {
        $user = $this->makeVclaimUser();

        $this->actingAs($user)
            ->post('/bpjs/vclaim/pengaturan', [
                'nama' => 'RSU Uji VClaim',
                'kode' => '67890',
                'baseUrl' => 'https://apijkn.bpjs-kesehatan.go.id/vclaim-rest',
                'authUrl' => '',
                'userKey' => 'ukey',
                'secretKey' => 'skey',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas(PengaturanVclaim::class, [
            'kode' => '67890',
            'nama' => 'RSU Uji VClaim',
        ]);
    }
}
