<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortalDisplayAntrianTest extends TestCase
{
    private function makeUser(int $id): User
    {
        $user = new class extends User
        {
            public function getRoleNames(): Collection
            {
                return collect();
            }

            public function getAllPermissions(): Collection
            {
                return collect();
            }
        };

        $user->forceFill([
            'id' => $id,
            'name' => 'Display Tester',
            'email' => "display{$id}@example.com",
            'username' => "display_tester_{$id}",
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        return $user;
    }

    public function test_rilt_display_antrian_renders_expected_inertia_props(): void
    {
        $this->withoutMiddleware(Authorize::class)
            ->actingAs($this->makeUser(1))
            ->get(route('rilt.displayantrian'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/DisplayAntrian')
                ->has('clinicTitle')
                ->has('logoUrl')
                ->has('infoImageUrl')
                ->has('videoUrl')
                ->has('mjknImageUrl')
                ->has('rekamanBaseUrl')
                ->has('theme.primary')
                ->has('theme.accent')
                ->where('displayUrl', route('displaynomor'))
                ->where('updateUrl', route('updatenomorantrean')));
    }

    public function test_rilt_display_antrian_farmasi_renders_expected_inertia_props(): void
    {
        $this->withoutMiddleware(Authorize::class)
            ->actingAs($this->makeUser(2))
            ->get(route('rilt.displayantrianfarmasi'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('portal/DisplayAntrianFarmasi')
                ->has('clinicTitle')
                ->has('logoUrl')
                ->has('infoImageUrl')
                ->has('videoUrl')
                ->has('mjknImageUrl')
                ->has('rekamanBaseUrl')
                ->has('theme.primary')
                ->has('theme.accent')
                ->where('displayUrl', route('displaynomorfarmasi'))
                ->where('updateUrl', route('updatenomorantrean')));
    }
}
