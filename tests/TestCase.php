<?php

declare(strict_types=1);

namespace VmEngine\WireUtil\Tests;

use Illuminate\Support\Facades\Route;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\Concerns\WithLaravelMigrations;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    use WithLaravelMigrations;

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));

        // defineDatabaseMigrations() isn't called under Pest; register the path on the migrator.
        $app->afterResolving('migrator', fn ($migrator) => $migrator->path(__DIR__.'/migrations'));
    }

    protected function defineRoutes($router): void
    {
        Route::get('/notes', fn (): string => 'notes')->name('notes.index');
    }
}
