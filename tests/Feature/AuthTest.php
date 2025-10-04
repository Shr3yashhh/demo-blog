<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_logs_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('Secret@123'),
            'name' => 'sandesh the don',
        ]);

        $res = $this->postJson('/auth/login', [
            'email'    => 'admin@test.com',
            'password' => 'Secret@123',
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'payload' => [
                    'data' => [
                        'access_token',
                        'token_type',
                        'expires_in',
                        'user' => ['id','name','email','created_at','updated_at'],
                    ],
                ],
            ]);

        $token = data_get($res->json(), 'payload.data.access_token');
        $this->assertIsString($token);
        $this->assertNotSame('', $token);
    }

    public function test_rejects_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('Secret@123'),
        ]);

        $this->postJson('/auth/login', [
            'email'    => 'admin@test.com',
            'password' => 'WrongPass',
        ])->assertStatus(401);
    }

    public function test_validates_email_and_password_fields(): void
    {
        $res = $this->postJson('/auth/login', [
            'email' => '',
            'password' => '',
        ]);

        $res->assertStatus(422)
            ->assertJsonStructure([
                'message' => [
                    'email',
                    'password',
                ],
            ]);

        $res->assertJsonPath('message.email.0', 'The email field is required.');
        $res->assertJsonPath('message.password.0', 'The password field is required.');
    }

}
