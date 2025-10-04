<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class UserCreateTest extends TestCase
{
    use RefreshDatabase;

    private const REGISTER_ENDPOINT = "/users";

    public function test_registers_user_successfully_with_expected_envelope(): void
    {
        $randomNumber = mt_rand(1, 1000);
        $payload = [
            "name"                  => "shreyash {$randomNumber}",
            "email"                 => "shreyash{$randomNumber}@super.com",
            "password"              => "Admin@123",
            "password_confirmation" => "Admin@123",
        ];

        $res = $this->postJson(self::REGISTER_ENDPOINT, $payload);

        // Accept either 200 OK or 201 Created
        $status = $res->getStatusCode();
        $this->assertTrue(in_array($status, [200, 201]), "Unexpected status {$status}");

        $res->assertJsonPath("status", "success")
            ->assertJsonPath("message", "User created successfully")
            ->assertJsonStructure([
                "status",
                "message",
                "payload" => ["data"],
            ]);
    }

    public function test_register_validates_required_fields(): void
    {
        $res = $this->postJson(self::REGISTER_ENDPOINT, [
            "name"                  => "",
            "email"                 => "",
            "password"              => "",
            "password_confirmation" => "",
        ]);

        $res->assertStatus(422)
            ->assertJsonStructure([
                "message" => ["name", "email", "password"],
            ]);

        // If your backend also returns a specific key for confirmation, uncomment:
        // $res->assertJsonStructure(["message" => ["password_confirmation"]]);
    }

    public function test_register_rejects_duplicate_email(): void
    {
        $randomNumber = mt_rand(1, 1000);
        $email = "shreyash{$randomNumber}@super.com";
        User::factory()->create([
            "email" => $email,
            "name"  => "Existing User",
            "password" => Hash::make("SomePass@123"),
        ]);

        $res = $this->postJson(self::REGISTER_ENDPOINT, [
            "name"                  => "shreyash",
            "email"                 => $email,
            "password"              => "Admin@123",
            "password_confirmation" => "Admin@123",
        ]);

        $res->assertStatus(422)
            ->assertJsonStructure(["message" => ["email"]]);
    }

    public function test_register_rejects_password_confirmation_mismatch(): void
    {
        $randomNumber = mt_rand(1, 1000);
        $res = $this->postJson(self::REGISTER_ENDPOINT, [
            "name"                  => "shreyash",
            "email"                 => "shreyashnew{$randomNumber}@super.com",
            "password"              => "Admin@123",
            "password_confirmation" => "Different@123",
        ]);

        $res->assertStatus(422)
            ->assertJsonStructure([
                "message" => ["password"],
            ]);
    }
}
