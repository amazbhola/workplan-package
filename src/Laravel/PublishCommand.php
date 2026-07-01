<?php

declare(strict_types=1);

namespace WorkPlanner\Laravel;

use Illuminate\Console\Command;
use WorkPlanner\PackageInstaller;
use WorkPlanner\WorkPlannerServiceProvider as CoreProvider;

final class PublishCommand extends Command
{
    protected $signature = 'workplanner:publish
                            {--tag= : Publish a specific tag}
                            {--force : Overwrite existing files}';

    protected $description = 'Publish Work Planner configuration, views, assets, and database files';

    public function handle(): int
    {
        $installer = new PackageInstaller(base_path());
        $tag = $this->option('tag');
        $force = (bool) $this->option('force');

        if (is_string($tag) && $tag !== '') {
            $count = $installer->publish($tag, $force);
            $this->info("Published {$count} file(s) for tag {$tag}.");

            return self::SUCCESS;
        }

        $this->line('Available tags:');
        foreach (CoreProvider::publishTags() as $publishTag) {
            $this->line("  - {$publishTag}");
        }

        $count = $installer->publishAll($force);
        $this->info("Published {$count} file(s) across all tags.");

        return self::SUCCESS;
    }
}
