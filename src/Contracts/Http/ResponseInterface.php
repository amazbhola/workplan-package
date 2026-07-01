<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts\Http;

interface ResponseInterface
{
    public function json(mixed $data, int $status = 200): void;

    public function redirect(string $url, int $status = 302): void;

    public function notFound(): void;

    public function forbidden(): void;
}
