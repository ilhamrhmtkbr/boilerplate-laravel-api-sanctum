<?php

declare(strict_types=1);

namespace App\Providers\Modules;

use Illuminate\Support\ServiceProvider;

/**
 * Milik Anda: binding, event listener, dan sejenisnya khusus module Project.
 * Binding repository standar sudah otomatis lewat ModuleServiceProvider.
 */
final class ProjectServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void {}
}
