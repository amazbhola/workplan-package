<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts\Http;

interface RequestInterface
{
    public function uri(): string;

    public function method(): string;

    /** @return array<string, mixed> */
    public function all(): array;

    public function get(string $key, mixed $default = null): mixed;

    public function has(string $key): bool;

    public function isJson(): bool;
}
