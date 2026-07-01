<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

interface ValidationExceptionInterface extends \Throwable
{
    /**
     * @return array<string, list<string>>
     */
    public function getErrors(): array;
}
