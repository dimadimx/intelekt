<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function testLoginIsThrottledAfterTooManyFailedPasswordAttempts()
    {
        $email = 'throttle@example.com';

        $user = new User();
        $user->forceFill([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('correct-password'),
            'email_verified_at' => now(),
        ])->save();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->postJson('/api/login', [
                'email' => $email,
                'password' => 'wrong-password',
            ])->assertStatus(401);
        }

        $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'wrong-password',
        ])->assertStatus(429)->assertJson(['success' => false]);
    }
}
