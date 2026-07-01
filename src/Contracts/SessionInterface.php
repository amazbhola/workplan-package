<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

interface SessionInterface
{
    public function start(): void;

    public function regenerate(): void;

    public function set(string $key, mixed $value): void;

    public function get(string $key, mixed $default = null): mixed;

    public function has(string $key): bool;

    public function remove(string $key): void;

    /**
     * Get and remove a flash value, or store one when $value is provided.
     */
    public function flash(string $key, mixed $value = null): mixed;

    public function destroy(): void;
}
