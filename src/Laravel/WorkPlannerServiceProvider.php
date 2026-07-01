<?php

declare(strict_types=1);

namespace WorkPlanner\Laravel;

use Illuminate\Support\ServiceProvider;
use WorkPlanner\PackageInstaller;
use WorkPlanner\WorkPlanner;
use WorkPlanner\WorkPlannerServiceProvider as CoreProvider;

/**
 * Laravel integration provider — auto-discovered via composer.json extra.laravel.
 *
 * Host applications must still register {@see CoreProvider::registerHostBridge()}
 * callbacks to wire framework adapters into package contracts.
 */
final class WorkPlannerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            CoreProvider::packagePath() . '/config/workplanner.php',
            'workplanner'
        );

        $this->app->singleton(WorkPlanner::class, static fn (): WorkPlanner => new WorkPlanner());
    }

    public function boot(): void
    {
        if (!$this->app->runningInConsole()) {
            return;
        }

        foreach (CoreProvider::publishables() as $publishable) {
            $this->publishes(
                [$publishable->source => base_path($publishable->destination)],
                $publishable->tag
            );
        }

        $this->commands([
            PublishCommand::class,
        ]);
    }
}
