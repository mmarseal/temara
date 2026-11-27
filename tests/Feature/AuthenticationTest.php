<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_user_with_hashed_password_and_authenticates_them(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Pratama',
            'email' => 'ayu@example.test',
            'password' => 'amansekali123',
        ]);

        $user = User::where('email', 'ayu@example.test')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('amansekali123', $user->password));
        $this->assertNotSame('amansekali123', $user->password);
    }

    public function test_registration_validation_errors_use_default_error_bag(): void
    {
        $response = $this->from('/daftar')->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
        ]);

        $response->assertRedirect('/daftar');
        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_login_succeeds_and_redirects_to_intended_destination(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => Hash::make('amansekali123'),
        ]);

        $response = $this->get('/dashboard');
        $response->assertRedirect('/masuk');

        $response = $this->post(route('login.store'), [
            'email' => 'login@example.test',
            'password' => 'amansekali123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials_in_login_error_bag(): void
    {
        User::factory()->create([
            'email' => 'login@example.test',
            'password' => Hash::make('amansekali123'),
        ]);

        $response = $this->from('/masuk')->post(route('login.store'), [
            'email' => 'login@example.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrorsIn('login', ['email']);
        $this->assertGuest();
    }

    public function test_repeated_failed_attempts_trigger_login_rate_limit(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/masuk')->post(route('login.store'), [
                'email' => '  MISSING@example.test ',
                'password' => 'wrong-password',
            ])->assertRedirect('/masuk');
        }

        $response = $this->from('/masuk')->post(route('login.store'), [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrorsIn('login', ['email']);
        $this->assertStringContainsString('Terlalu banyak', session('errors')->getBag('login')->first('email'));
    }

    public function test_successful_login_clears_failed_attempt_limiter(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => Hash::make('amansekali123'),
        ]);

        $key = 'login:'.hash('sha256', 'login@example.test|127.0.0.1');
        RateLimiter::hit($key, 60);
        RateLimiter::hit($key, 60);

        $this->post(route('login.store'), [
            'email' => ' LOGIN@example.test ',
            'password' => 'amansekali123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame(0, RateLimiter::attempts($key));
    }

    public function test_logout_ends_authenticated_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_private_pages_and_authenticated_user_can_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/masuk');
        $this->get('/profil-lansia')->assertRedirect('/masuk');

        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk();
    }
}
