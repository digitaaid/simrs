<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltPendaftaranRajalTest extends TestCase
{
    use DatabaseTransactions;

    protected function makeAuthorizedUser(): User
    {
        Permission::findOrCreate('rajal-pendaftaran', 'web');

        /** @var User $user */
        $user = User::factory()->create([
            'username' => 'test_rilt_'.uniqid(),
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);
        $user->givePermissionTo('rajal-pendaftaran');

        return $user;
    }

    public function test_unauthorized_user_cannot_access_rilt_pendaftaran_rajal(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'username' => 'test_unauth_'.uniqid(),
            'phone' => '081234567891',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('rilt.pendaftaran.rajal.index'))
            ->assertForbidden();
    }

    public function test_authorized_user_can_view_rilt_pendaftaran_rajal_index(): void
    {
        $user = $this->makeAuthorizedUser();

        $response = $this->actingAs($user)
            ->get(route('rilt.pendaftaran.rajal.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('rajal/PendaftaranRajalIndex')
            ->has('filters')
            ->has('stats')
            ->has('jadwals')
            ->has('antrians')
        );
    }

    public function test_authorized_user_can_view_proses_and_update_taskid(): void
    {
        $user = $this->makeAuthorizedUser();

        $antrian = Antrian::create([
            'kodebooking' => 'TESTRILT'.uniqid(),
            'nomorantrean' => 'A-001',
            'angkaantrean' => 1,
            'tanggalperiksa' => now()->format('Y-m-d'),
            'kodepoli' => 'INT',
            'namapoli' => 'Poli Penyakit Dalam',
            'kodedokter' => '12345',
            'namadokter' => 'dr. Test RILT',
            'jampraktek' => '08:00-12:00',
            'jenispasien' => 'NON-JKN',
            'nomorkartu' => '0000000000000',
            'norm' => '000001',
            'method' => 'Offline',
            'nik' => '3200000000000001',
            'nohp' => '081234567890',
            'nama' => 'Pasien Test RILT',
            'taskid' => 0,
            'status' => 0,
            'bridgingantrian' => 0,
            'pasienbaru' => 0,
            'estimasidilayani' => now()->timestamp * 1000,
            'sisakuotajkn' => 10,
            'kuotajkn' => 10,
            'sisakuotanonjkn' => 10,
            'kuotanonjkn' => 10,
            'jeniskunjungan' => 2,
            'jadwal_id' => 1,
        ]);

        $this->actingAs($user)
            ->get(route('rilt.pendaftaran.rajal.proses', $antrian->kodebooking))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('rajal/PendaftaranRajalProses')
                ->where('antrian.kodebooking', $antrian->kodebooking)
            );

        $this->actingAs($user)
            ->post(route('rilt.pendaftaran.rajal.proses.checkin', $antrian->kodebooking))
            ->assertRedirect();

        $this->assertSame(1, (int) $antrian->fresh()->taskid);

        $this->actingAs($user)
            ->post(route('rilt.pendaftaran.rajal.proses.panggil', $antrian->kodebooking))
            ->assertRedirect();

        $this->assertSame(2, (int) $antrian->fresh()->taskid);

        $this->actingAs($user)
            ->post(route('rilt.pendaftaran.rajal.proses.batal', $antrian->kodebooking), [
                'alasan_batal' => 'Test batal RILT',
            ])
            ->assertRedirect();

        $this->assertSame(99, (int) $antrian->fresh()->taskid);
    }
}
