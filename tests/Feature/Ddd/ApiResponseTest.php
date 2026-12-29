<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\Concerns\ActsAsUser;
use Tests\TestCase;

final class ApiResponseTest extends TestCase
{
    use ActsAsUser, RefreshDatabase;

    private const INDONESIA = ['Accept-Language' => 'id-ID,id;q=0.9'];

    public function test_server_errors_are_uniform_hidden_and_still_reported(): void
    {
        Exceptions::fake();
        config()->set('app.debug', true);
        Route::get($this->apiPath('_error-test'), fn () => throw new RuntimeException('rahasia: SQLSTATE'));

        $this->getJson($this->apiPath('_error-test'), ['Accept-Language' => 'en'])
            ->assertStatus(500)
            ->assertExactJson(['success' => false, 'message' => 'Server error.']);

        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_messages_follow_the_accept_language_header(): void
    {
        $url = route('api.v1.auth.me');

        $this->getJson($url, ['Accept-Language' => 'en'])->assertJsonPath('message', 'Unauthenticated.');
        $this->getJson($url, self::INDONESIA)->assertJsonPath('message', 'Anda belum login.');
    }

    public function test_validation_and_not_found_messages_are_translated(): void
    {
        $this->postJson(route('api.v1.auth.login'), [], self::INDONESIA)
            ->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'email wajib diisi.');

        $this->getJson($this->apiPath('tidak-ada'), self::INDONESIA)
            ->assertNotFound()
            ->assertJsonPath('message', 'Data tidak ditemukan.');
    }

    public function test_success_messages_are_translated(): void
    {
        $modules = array_values(config('ddd-modules.modules', []));

        if ($modules === []) {
            $this->markTestSkipped('Belum ada module yang dideklarasikan.');
        }

        $meta = array_values($modules[0])[0];
        $this->actingAsUser(['*']);

        $this->postJson(route("api.v1.{$meta['module_slug']}.{$meta['slug']}.store"), ['name' => 'X'], self::INDONESIA)
            ->assertCreated()
            ->assertJsonPath('message', fn (string $message) => str_ends_with($message, 'berhasil dibuat.'));
    }

    private function apiPath(string $path): string
    {
        return '/'.trim((string) config('ddd.route_prefix'), '/').'/'.$path;
    }
}
