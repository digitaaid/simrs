<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Support\UiMode;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UiModeSwitchTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(): User
    {
        return User::factory()->create([
            'username' => 'tester_'.uniqid(),
            'phone' => '08123456789',
        ]);
    }

    public function test_guest_cannot_switch_ui_mode(): void
    {
        $response = $this->post(route('ui-mode.switch'), [
            'mode' => UiMode::MODE_RILT,
            'from' => 'home',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_switch_from_home_to_rilt(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('ui-mode.switch'), [
            'mode' => UiMode::MODE_RILT,
            'from' => 'home',
        ]);

        $response->assertRedirect('/rilt');
        $response->assertSessionHas(UiMode::SESSION_KEY, UiMode::MODE_RILT);
    }

    public function test_authenticated_user_can_switch_from_livewire_module_to_rilt_equivalent(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('ui-mode.switch'), [
            'mode' => UiMode::MODE_RILT,
            'from' => 'rajal/pendaftaran',
        ]);

        $response->assertRedirect('/rilt/rajal/pendaftaran');
        $response->assertSessionHas(UiMode::SESSION_KEY, UiMode::MODE_RILT);
    }

    public function test_authenticated_user_can_switch_from_rilt_module_back_to_livewire(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('ui-mode.switch'), [
            'mode' => UiMode::MODE_LIVEWIRE,
            'from' => '/rilt/rajal/pendaftaran',
        ]);

        $response->assertRedirect('/rajal/pendaftaran');
        $response->assertSessionHas(UiMode::SESSION_KEY, UiMode::MODE_LIVEWIRE);
    }

    public function test_authenticated_user_switching_from_rilt_base_to_livewire_redirects_to_home(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('ui-mode.switch'), [
            'mode' => UiMode::MODE_LIVEWIRE,
            'from' => '/rilt',
        ]);

        $response->assertRedirect('/home');
        $response->assertSessionHas(UiMode::SESSION_KEY, UiMode::MODE_LIVEWIRE);
    }

    public function test_unmigrated_rilt_route_renders_coming_soon_page(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->get('/rilt/modul-belum-migrasi/contoh');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('RiltComingSoon')
            ->where('modulePath', 'modul-belum-migrasi/contoh')
            ->where('livewireUrl', '/modul-belum-migrasi/contoh')
        );
    }

    public function test_inertia_switch_to_livewire_returns_inertia_location_for_full_redirect(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)
            ->withHeader('X-Inertia', 'true')
            ->post(route('ui-mode.switch'), [
                'mode' => UiMode::MODE_LIVEWIRE,
                'from' => '/rilt',
            ]);

        $response->assertStatus(409);
        $response->assertHeader('X-Inertia-Location', '/home');
    }
}
