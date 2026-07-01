<?php

declare(strict_types=1);

namespace WorkPlanner\Support;

use WorkPlanner\Exception\WorkPlannerException;

final class ServiceContainer
{
    /** @var array<class-string, object> */
    private static array $instances = [];

    public static function set(string $id, object $instance): void
    {
        self::$instances[$id] = $instance;
    }

    public static function has(string $id): bool
    {
        return isset(self::$instances[$id]);
    }

    public static function get(string $id): object
    {
        if (!isset(self::$instances[$id])) {
            throw new WorkPlannerException("Service not registered: {$id}");
        }

        return self::$instances[$id];
    }

    /** @return array<class-string, object> */
    public static function all(): array
    {
        return self::$instances;
    }

    public static function reset(): void
    {
        self::$instances = [];
    }
}
