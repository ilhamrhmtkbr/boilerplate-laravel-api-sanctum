<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Throwable;

/** Memastikan setiap entity di registry benar-benar tersambung ke Laravel. */
final class WiringTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_is_public(): void
    {
        $this->getJson(route('api.v1.health'))->assertOk()->assertJsonPath('success', true);
    }

    public function test_every_declared_entity_is_fully_wired(): void
    {
        $problems = [];

        foreach (config('ddd-modules.modules', []) as $module => $entities) {
            foreach ($entities as $entity => $meta) {
                $application = "App\\Application\\{$module}\\{$entity}";
                $classes = [
                    "App\\Domain\\{$module}\\{$entity}\\Repositories\\{$entity}RepositoryInterface",
                    "{$application}\\Contracts\\{$entity}QueryRepositoryInterface",
                ];

                foreach (['Create', 'Update', 'Delete', 'Get', 'List'] as $verb) {
                    $classes[] = "{$application}\\Actions\\{$verb}{$entity}Action";
                }

                foreach ($classes as $class) {
                    try {
                        $this->app->make($class);
                    } catch (Throwable $e) {
                        $problems[] = "{$module}/{$entity}: {$e->getMessage()}";
                    }
                }

                if (Gate::getPolicyFor("App\\Infrastructure\\{$module}\\{$entity}\\Models\\{$entity}Model") === null) {
                    $problems[] = "{$module}/{$entity}: policy tidak ditemukan";
                }

                if (! Route::has("api.v1.{$meta['module_slug']}.{$meta['slug']}.index")) {
                    $problems[] = "{$module}/{$entity}: route tidak terdaftar";
                }

                if (! Schema::hasTable($meta['table'])) {
                    $problems[] = "{$module}/{$entity}: tabel {$meta['table']} tidak ada";
                }
            }
        }

        $this->assertSame([], $problems);
    }
}
