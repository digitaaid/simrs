<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiAntrianMiddlewareTest extends TestCase
{
    use DatabaseTransactions;

    public function test_api_antrian_token_does_not_fail_with_session_store_not_set(): void
    {
        $user = User::factory()->create([
            'username' => 'bpjs_test_user',
            'phone' => '081234567899',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->getJson('/api/antrian/token', [
            'x-username' => $user->username,
            'x-password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'response' => ['token'],
                'metadata' => ['code', 'message'],
            ]);
    }

    public function test_api_antrian_statusantrean_returns_json_validation_without_500(): void
    {
        $response = $this->postJson('/api/antrian/statusantrean', []);

        $response->assertStatus(200)
            ->assertJsonPath('metadata.code', 201);
    }
}
