<?php

declare(strict_types=1);

namespace WorkPlanner;

use WorkPlanner\Exception\WorkPlannerException;
use WorkPlanner\Support\Publishable;

final class PackageInstaller
{
    /** @var list<string> */
    private array $published = [];

    public function __construct(
        private readonly string $hostBasePath
    ) {}

    /**
     * @return list<Publishable>
     */
    public function publishables(): array
    {
        return WorkPlannerServiceProvider::publishables();
    }

    /** @return list<string> */
    public function tags(): array
    {
        return WorkPlannerServiceProvider::publishTags();
    }

    public function publish(string $tag, bool $force = false): int
    {
        $count = 0;

        foreach ($this->publishablesForTag($tag) as $publishable) {
            $count += $this->publishOne($publishable, $force);
        }

        return $count;
    }

    public function publishAll(bool $force = false): int
    {
        $count = 0;

        foreach ($this->publishables() as $publishable) {
            $count += $this->publishOne($publishable, $force);
        }

        return $count;
    }

    /** @return list<string> */
    public function publishedFiles(): array
    {
        return $this->published;
    }

    /**
     * @return list<Publishable>
     */
    private function publishablesForTag(string $tag): array
    {
        $items = array_filter(
            $this->publishables(),
            static fn (Publishable $item): bool => $item->tag === $tag
        );

        if ($items === []) {
            throw new WorkPlannerException("Unknown publish tag: {$tag}");
        }

        return array_values($items);
    }

    private function publishOne(Publishable $publishable, bool $force): int
    {
        $source = $publishable->source;
        $destination = rtrim($this->hostBasePath, '/\\') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, ltrim($publishable->destination, '/'));

        if (!file_exists($source)) {
            return 0;
        }

        if (is_file($source)) {
            return $this->copyFile($source, $destination, $force) ? 1 : 0;
        }

        if (!is_dir($source)) {
            return 0;
        }

        return $this->copyDirectory($source, $destination, $force);
    }

    private function copyFile(string $source, string $destination, bool $force): bool
    {
        if (file_exists($destination) && !$force) {
            return false;
        }

        $directory = dirname($destination);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new WorkPlannerException("Unable to create directory: {$directory}");
        }

        if (!copy($source, $destination)) {
            throw new WorkPlannerException("Unable to copy {$source} to {$destination}");
        }

        $this->published[] = $destination;

        return true;
    }

    private function copyDirectory(string $source, string $destination, bool $force): int
    {
        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            /** @var \SplFileInfo $item */
            $relative = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($source))), '/');
            $target = $destination . ($relative !== '' ? DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative) : '');

            if ($item->isDir()) {
                if (!is_dir($target) && !mkdir($target, 0775, true) && !is_dir($target)) {
                    throw new WorkPlannerException("Unable to create directory: {$target}");
                }
                continue;
            }

            if ($this->copyFile($item->getPathname(), $target, $force)) {
                $count++;
            }
        }

        return $count;
    }
}
