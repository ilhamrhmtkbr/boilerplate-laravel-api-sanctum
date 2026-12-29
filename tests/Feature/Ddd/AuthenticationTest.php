<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use App\Infrastructure\Auth\AuthUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\InteractsWithAuth;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    use InteractsWithAuth, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Hasil test tidak bergantung pada isi .env.
        config()->set('ddd.recaptcha.enabled', false);
        config()->set('ddd.google.client_id', null);
        config()->set('ddd.google.auto_register', false);
        config()->set('sanctum.stateful', ['localhost']);
        $this->withHeader('Origin', 'http://localhost'); // bertindak sebagai SPA tepercaya
    }

    public function test_login_starts_a_session(): void
    {
        $user = $this->createUser();

        $this->postJson(route('api.v1.auth.login'), ['email' => $user->email, 'password' => 'password123'])
            ->assertOk()
            ->assertJsonMissingPath('data.token');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_wrong_password_and_unknown_email_are_rejected(): void
    {
        $user = $this->createUser();

        $this->postJson(route('api.v1.auth.login'), ['email' => $user->email, 'password' => 'salah-salah'])
            ->assertUnauthorized();
        $this->postJson(route('api.v1.auth.login'), ['email' => 'tidak-ada@example.test', 'password' => 'password123'])
            ->assertUnauthorized();
    }

    public function test_me_returns_the_logged_in_user(): void
    {
        $user = $this->actingAsUser(['finance.accounts.view']);

        $this->getJson(route('api.v1.auth.me'))
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.permissions', ['finance.accounts.view']);
    }

    public function test_guests_are_rejected(): void
    {
        $this->getJson(route('api.v1.auth.me'))->assertUnauthorized();
        $this->get(route('api.v1.auth.me'))->assertUnauthorized(); // tanpa Accept JSON
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAsUser([]);

        $this->postJson(route('api.v1.auth.logout'))->assertOk();
        $this->assertGuest('web');

        $this->app['auth']->forgetGuards(); // guard sanctum menyimpan user antar request test
        $this->getJson(route('api.v1.auth.me'))->assertUnauthorized();
    }

    public function test_malformed_credentials_are_rejected_without_crashing(): void
    {
        $this->postJson(route('api.v1.auth.login'), ['email' => ['a'], 'password' => ['b']])->assertUnprocessable();
    }

    public function test_login_is_rate_limited(): void
    {
        $payload = ['email' => 'korban@example.test', 'password' => 'salah-salah'];

        foreach (range(1, 5) as $attempt) {
            $this->postJson(route('api.v1.auth.login'), $payload)->assertUnauthorized();
        }

        $this->postJson(route('api.v1.auth.login'), $payload)->assertTooManyRequests();
    }

    public function test_login_from_an_untrusted_origin_is_rejected(): void
    {
        $user = $this->createUser();

        $this->postJson(
            route('api.v1.auth.login'),
            ['email' => $user->email, 'password' => 'password123'],
            ['Origin' => 'https://situs-lain.example'],
        )->assertForbidden();

        $this->assertGuest('web');
    }

    public function test_recaptcha_is_enforced_when_enabled(): void
    {
        config()->set('ddd.recaptcha.enabled', true);
        config()->set('ddd.recaptcha.secret_key', 'secret');
        Http::fake(['www.google.com/*' => Http::sequence()
            ->push(['success' => false])
            ->push(['success' => true, 'action' => 'login', 'score' => 0.9])]);

        $user = $this->createUser();
        $credentials = ['email' => $user->email, 'password' => 'password123'];

        $this->postJson(route('api.v1.auth.login'), $credentials)->assertUnprocessable();
        $this->postJson(route('api.v1.auth.login'), $credentials + ['recaptcha_token' => 'buruk'])->assertUnprocessable();
        $this->postJson(route('api.v1.auth.login'), $credentials + ['recaptcha_token' => 'baik'])->assertOk();
    }

    public function test_google_login_is_off_until_configured(): void
    {
        $this->postJson(route('api.v1.auth.login.google'), ['id_token' => 'x'])->assertStatus(503);
    }

    public function test_google_login_links_a_registered_gmail_user(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $user = $this->createUser(attributes: ['email' => 'budi@gmail.com']);
        $this->fakeGoogle(['email' => 'budi@gmail.com']);

        $this->postJson(route('api.v1.auth.login.google'), ['id_token' => 'x'])->assertOk();

        $this->assertSame('google-123', $user->refresh()->google_sub);
        $this->assertSame('https://example.test/budi.png', $user->avatar);
    }

    public function test_google_login_does_not_link_an_unverified_account(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $user = $this->createUser(attributes: ['email' => 'budi@gmail.com', 'email_verified_at' => null]);
        $this->fakeGoogle(['email' => 'budi@gmail.com']);

        $this->postJson(route('api.v1.auth.login.google'), ['id_token' => 'x'])->assertForbidden();

        $this->assertNull($user->refresh()->google_sub);
    }

    public function test_google_token_for_another_application_is_rejected(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $this->fakeGoogle(['aud' => 'aplikasi-lain']);

        $this->postJson(route('api.v1.auth.login.google'), ['id_token' => 'x'])->assertUnprocessable();
    }

    public function test_google_login_does_not_register_strangers(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $this->fakeGoogle(['email' => 'asing@gmail.com']);

        $this->postJson(route('api.v1.auth.login.google'), ['id_token' => 'x'])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'asing@gmail.com']);
    }

    public function test_make_admin_command_grants_full_access(): void
    {
        $this->artisan('app:make-admin', ['email' => 'bos@example.test', '--password' => 'rahasia-123'])
            ->assertSuccessful();

        $user = AuthUser::query()->where('email', 'bos@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('admin', 'web'));

        $this->postJson(route('api.v1.auth.login'), ['email' => $user->email, 'password' => 'rahasia-123'])
            ->assertOk();
        $this->getJson(route('api.v1.auth.me'))->assertJsonPath('data.roles', ['admin']);
    }

    /** @param array<string, string> $claims */
    private function fakeGoogle(array $claims): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response($claims + [
            'aud' => 'client-id',
            'iss' => 'https://accounts.google.com',
            'sub' => 'google-123',
            'email' => 'budi@gmail.com',
            'email_verified' => 'true',
            'name' => 'Budi',
            'picture' => 'https://example.test/budi.png',
            'exp' => (string) (time() + 3600),
        ])]);
    }
}
