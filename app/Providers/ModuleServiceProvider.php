<?php

declare(strict_types=1);

namespace App\Providers;

use App\Infrastructure\Auth\AuthUser;
use App\Presentation\Http\Middleware\AuthenticateApi;
use App\Presentation\Http\Middleware\SetApiLocale;
use App\Presentation\Http\Support\ApiExceptionRenderer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

/**
 * Menyambungkan seluruh module ke Laravel berdasarkan config/ddd-modules.php,
 * yang diturunkan generator dari deklarasi MODULES.
 *
 * Tidak ada nama module/entity di file ini: binding repository, policy, route
 * dan provider module semuanya mengikuti registry tersebut.
 */
final class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Guard sesi khusus, sehingga guard "web" bawaan tidak berubah.
        config([
            'auth.guards.ddd' => ['driver' => 'session', 'provider' => 'ddd_users'],
            'auth.providers.ddd_users' => ['driver' => 'eloquent', 'model' => AuthUser::class],
            'sanctum.guard' => ['ddd'], // Sanctum membaca sesi dari guard ini
        ]);

        foreach ($this->entities() as [$module, $entity]) {
            $domain = "App\\Domain\\{$module}\\{$entity}";
            $application = "App\\Application\\{$module}\\{$entity}";
            $persistence = "App\\Infrastructure\\{$module}\\{$entity}\\Persistence";

            // bindIf: binding yang sudah Anda daftarkan sendiri tidak ditimpa.
            $this->app->bindIf(
                "{$domain}\\Repositories\\{$entity}RepositoryInterface",
                "{$persistence}\\Eloquent{$entity}Repository",
            );
            $this->app->bindIf(
                "{$application}\\Contracts\\{$entity}QueryRepositoryInterface",
                "{$persistence}\\{$entity}QueryRepository",
            );
        }

        // Provider milik tiap module (opsional), untuk binding khusus Anda.
        foreach (array_keys(config('ddd-modules.modules', [])) as $module) {
            $provider = "App\\Providers\\Modules\\{$module}ServiceProvider";

            if (class_exists($provider)) {
                $this->app->register($provider);
            }
        }
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('ddd.auth', AuthenticateApi::class);
        $router->aliasMiddleware('ddd.locale', SetApiLocale::class);

        RateLimiter::for('ddd-login', function (Request $request): array {
            $email = $request->input('email'); // belum divalidasi, bisa berupa array

            $limits = [Limit::perMinute(30)->by('ddd-login-ip|'.$request->ip())];

            // Login Google tidak mengirim email: hanya batas per IP (kantor satu NAT).
            if (is_string($email)) {
                $limits[] = Limit::perMinute(5)->by('ddd-login|'.mb_strtolower($email).'|'.$request->ip());
            }

            return $limits;
        });

        foreach ($this->entities() as [$module, $entity]) {
            Gate::policy(
                "App\\Infrastructure\\{$module}\\{$entity}\\Models\\{$entity}Model",
                "App\\Presentation\\Policies\\{$module}\\{$entity}Policy",
            );
        }

        // Role 'admin' boleh semuanya, termasuk module yang ditambahkan nanti.
        Gate::before(fn ($user): ?bool => $user instanceof AuthUser && $user->hasRole('admin', 'web') ? true : null);

        ApiExceptionRenderer::register($this->app);

        if (! $this->app->routesAreCached()) {
            $this->mapRoutes();
        }
    }

    private function mapRoutes(): void
    {
        // Stateful: request dari domain SPA mendapat cookie, sesi, dan cek CSRF.
        Route::middleware(['ddd.locale', EnsureFrontendRequestsAreStateful::class, 'api'])
            ->prefix((string) config('ddd.route_prefix', 'api/v1'))
            ->name('api.v1.')
            ->group(function (): void {
                require base_path('routes/ddd/health.php');
                require base_path('routes/ddd/auth.php');

                Route::middleware('ddd.auth:sanctum')->group(function (): void {
                    foreach ($this->entities() as [, , $meta]) {
                        Route::prefix($meta['module_slug'])
                            ->name($meta['module_slug'].'.')
                            ->group(fn () => $this->loadEntityRoutes($meta['module_slug'], $meta['slug']));
                    }
                });
            });
    }

    /** routes/modules/<module>/<resource>.php plus <resource>.<fitur>.php. */
    private function loadEntityRoutes(string $module, string $resource): void
    {
        $base = base_path("routes/modules/{$module}/{$resource}");
        $files = [$base.'.php'];

        foreach (config('ddd-modules.features', []) as $feature) {
            $files[] = "{$base}.{$feature}.php";
        }

        foreach ($files as $file) {
            if (is_file($file)) {
                require $file;
            }
        }
    }

    /** @return iterable<array{0: string, 1: string, 2: array{table: string, module_slug: string, slug: string}}> */
    private function entities(): iterable
    {
        foreach (config('ddd-modules.modules', []) as $module => $entities) {
            foreach ($entities as $entity => $meta) {
                yield [$module, $entity, $meta];
            }
        }
    }
}
