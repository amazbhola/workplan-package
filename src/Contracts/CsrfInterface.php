<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

interface CsrfInterface
{
    public function getToken(): string;

    public function validateToken(?string $token = null): bool;

    public function field(): string;
}
