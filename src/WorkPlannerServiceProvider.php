<?php

declare(strict_types=1);

namespace WorkPlanner;

use WorkPlanner\Support\HostBridgeRegistry;
use WorkPlanner\Support\Publishable;
use WorkPlanner\Support\ServiceContainer;

final class WorkPlannerServiceProvider
{
    public const TAG_CONFIG = 'workplanner-config';

    public const TAG_VIEWS = 'workplanner-views';

    public const TAG_ASSETS = 'workplanner-assets';

    public const TAG_MIGRATIONS = 'workplanner-migrations';

    public const TAG_SEEDS = 'workplanner-seeds';

    public const TAG_MENU = 'workplanner-menu';

    public const TAG_PERMISSIONS = 'workplanner-permissions';

    private static bool $registered = false;

    private static bool $booted = false;

    /** @var null|callable(HostBridgeRegistry): void */
    private static $hostBridgeCallback = null;

    /** @var null|callable(string): void */
    private static $viewPathCallback = null;

    public static function packagePath(): string
    {
        return dirname(__DIR__);
    }

    public static function version(): string
    {
        return '1.0.0';
    }

    /**
     * @return array<string, mixed>
     */
    public static function config(?string $key = null, mixed $default = null): mixed
    {
        static $config = null;

        if ($config === null) {
            $path = self::packagePath() . '/config/workplanner.php';
            $config = is_file($path) ? require $path : [];
        }

        if ($key === null) {
            return $config;
        }

        return $config[$key] ?? $default;
    }

    /** @return list<string> */
    public static function publishTags(): array
    {
        return [
            self::TAG_CONFIG,
            self::TAG_VIEWS,
            self::TAG_ASSETS,
            self::TAG_MIGRATIONS,
            self::TAG_SEEDS,
            self::TAG_MENU,
            self::TAG_PERMISSIONS,
        ];
    }

    /**
     * @return list<Publishable>
     */
    public static function publishables(): array
    {
        $root = self::packagePath();

        return [
            new Publishable(
                self::TAG_CONFIG,
                $root . '/config/workplanner.php',
                'config/workplanner.php',
                'Package default configuration'
            ),
            new Publishable(
                self::TAG_VIEWS,
                $root . '/resources/views',
                'resources/views/vendor/workplanner',
                'Package Blade-like PHP views'
            ),
            new Publishable(
                self::TAG_ASSETS,
                $root . '/resources/assets',
                'public/vendor/workplanner',
                'Published frontend assets (CSS and JavaScript)'
            ),
            new Publishable(
                self::TAG_MIGRATIONS,
                $root . '/database/migrations',
                'database/migrations/vendor/workplanner',
                'Package database migrations'
            ),
            new Publishable(
                self::TAG_SEEDS,
                $root . '/database/seeds',
                'database/seeds/vendor/workplanner',
                'Package database seeders'
            ),
            new Publishable(
                self::TAG_MENU,
                $root . '/config/menu.php',
                'config/workplanner-menu.php',
                'Sidebar menu manifest'
            ),
            new Publishable(
                self::TAG_PERMISSIONS,
                $root . '/config/permissions.php',
                'config/workplanner-permissions.php',
                'Permission manifest'
            ),
        ];
    }

    /**
     * @param callable(HostBridgeRegistry): void $callback
     */
    public static function registerHostBridge(callable $callback): void
    {
        self::$hostBridgeCallback = $callback;
    }

    /**
     * @param callable(string): void $callback Receives absolute package views path
     */
    public static function onRegisterViewPath(callable $callback): void
    {
        self::$viewPathCallback = $callback;
    }

    public static function register(): void
    {
        if (self::$registered) {
            return;
        }

        if (self::$hostBridgeCallback !== null) {
            (self::$hostBridgeCallback)(new HostBridgeRegistry());
        }

        self::$registered = true;
    }

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        self::register();

        $viewsPath = self::packagePath() . '/resources/views';
        if (self::$viewPathCallback !== null && is_dir($viewsPath)) {
            (self::$viewPathCallback)($viewsPath);
        }

        self::$booted = true;
    }

    public static function isRegistered(): bool
    {
        return self::$registered;
    }

    public static function isBooted(): bool
    {
        return self::$booted;
    }

    public static function reset(): void
    {
        self::$registered = false;
        self::$booted = false;
        self::$hostBridgeCallback = null;
        self::$viewPathCallback = null;
        ServiceContainer::reset();
    }
}
