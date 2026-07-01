<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts\View;

interface ViewFactoryInterface
{
    public function share(string $key, mixed $value): void;

    /** @param array<string, mixed> $data */
    public function render(string $view, array $data = []): void;

    /** @param array<string, mixed> $data */
    public function make(string $view, array $data = []): string;
}
