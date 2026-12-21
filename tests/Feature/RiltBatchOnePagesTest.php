<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanEklaim;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RiltBatchOnePagesTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUserWithPermissions(array $permissions): User
    {
        $user = User::factory()->create([
            'username' => 'user_'.uniqid(),
            'phone' => '08123456789',
            'email_verified_at' => now(),
        ]);

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $user->givePermissionTo($permissions);

        return $user;
    }

    public function test_admin_can_open_remaining_rilt_admin_pages(): void
    {
        $admin = $this->makeUserWithPermissions(['admin']);

        $this->actingAs($admin)
            ->get('/rilt/log-viewer')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('admin/LogViewerIndex'));

        $this->actingAs($admin)
            ->get('/rilt/backup-sistem')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('admin/BackupManager'));

        $this->actingAs($admin)
            ->get('/rilt/pengetesan-aplikasi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('admin/PengetesanAplikasi'));

        $this->actingAs($admin)
            ->get('/rilt/pengetesan-database')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('admin/PengetesanDatabase'));
    }

    public function test_inacbg_user_can_open_terminologi_and_inacbg_pages(): void
    {
        $user = $this->makeUserWithPermissions(['inacbg']);

        $this->actingAs($user)
            ->get('/terminologi')
            ->assertRedirect('/terminologi/snomed');

        foreach ([
            '/terminologi/snomed' => 'snomed',
            '/terminologi/kfa' => 'kfa',
            '/terminologi/loinc' => 'loinc',
            '/terminologi/kptl' => 'kptl',
            '/terminologi/icd-10' => 'icd10',
            '/terminologi/icd-9' => 'icd9',
        ] as $url => $expectedType) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('terminologi/TerminologiIndex')
                    ->where('initialType', $expectedType)
                );
        }

        $this->actingAs($user)
            ->get('/rilt/inacbg/token')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('inacbg/TokenIndex'));
    }

    public function test_unauthorized_user_is_forbidden_from_terminologi_and_inacbg(): void
    {
        $user = $this->makeUserWithPermissions([]);

        $this->actingAs($user)->get('/terminologi/snomed')->assertForbidden();
        $this->actingAs($user)->get('/terminologi/icd-10')->assertForbidden();
        $this->actingAs($user)->get('/terminologi/icd-9')->assertForbidden();
        $this->actingAs($user)->get('/rilt/inacbg/token')->assertForbidden();
    }

    public function test_can_save_inacbg_settings(): void
    {
        $user = $this->makeUserWithPermissions(['inacbg']);

        $this->actingAs($user)
            ->post('/rilt/inacbg/token', [
                'nama' => 'RSU Uji',
                'kode' => '3209014',
                'baseUrl' => 'http://192.168.2.210/E-Klaim/ws.php',
                'authUrl' => '',
                'userKey' => '123456',
                'secretKey' => str_repeat('a', 64),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas(PengaturanEklaim::class, [
            'kode' => '3209014',
            'nama' => 'RSU Uji',
        ]);
    }
}
