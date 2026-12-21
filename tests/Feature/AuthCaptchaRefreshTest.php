<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthCaptchaRefreshTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_with_invalid_captcha_clears_session_and_triggers_auto_refresh_script(): void
    {
        $response = $this->withSession([
            'captcha' => [
                'sensitive' => false,
                'key' => 'stale-key',
                'encrypt' => false,
            ],
        ])->from(route('login'))->post(route('login'), [
            'email' => 'user@example.com',
            'password' => 'secret-password',
            'captcha' => 'wrong',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('captcha');
        $response->assertSessionMissing('captcha');

        $page = $this->followRedirects($response);
        $page->assertOk();
        $page->assertSee('refreshCaptcha();', false);
        $page->assertSee('$(\'input[name="captcha"]\').val(\'\').trigger(\'focus\');', false);
    }

    public function test_register_with_invalid_captcha_clears_session_and_does_not_flash_captcha_input(): void
    {
        $response = $this->withSession([
            'captcha' => [
                'sensitive' => false,
                'key' => 'stale-key',
                'encrypt' => false,
            ],
        ])->from(route('register'))->post(route('register'), [
            'name' => 'Pengguna Uji',
            'username' => 'pengguna_uji',
            'phone' => '081234567890',
            'email' => 'pengguna_uji@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'captcha' => 'wrong',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('captcha');
        $response->assertSessionMissing('captcha');
        $this->assertNull(session('_old_input.captcha'));

        $page = $this->followRedirects($response);
        $page->assertOk();
        $page->assertSee('refreshCaptcha();', false);
    }

    public function test_refresh_captcha_endpoint_returns_no_cache_new_captcha_image(): void
    {
        $first = $this->getJson('/refresh-captcha');
        $first->assertOk();
        $first->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
        $first->assertJsonStructure(['captcha']);

        $second = $this->getJson('/refresh-captcha');
        $second->assertOk();
        $second->assertJsonStructure(['captcha']);

        $this->assertStringContainsString('<img src="', (string) $first->json('captcha'));
        $this->assertNotSame($first->json('captcha'), $second->json('captcha'));
    }
}
