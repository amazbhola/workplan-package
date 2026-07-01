<?php

declare(strict_types=1);

namespace WorkPlanner\Support;

final class Publishable
{
    public function __construct(
        public readonly string $tag,
        public readonly string $source,
        public readonly string $destination,
        public readonly string $description = ''
    ) {}
}
