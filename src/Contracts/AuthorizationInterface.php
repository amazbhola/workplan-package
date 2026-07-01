<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

interface AuthorizationInterface
{
    public function can(string $permission): bool;

    public function cannot(string $permission): bool;

    public function id(): ?int;

    /** @return array<string, mixed>|null */
    public function user(): ?array;
}
