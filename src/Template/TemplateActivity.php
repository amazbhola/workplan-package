<?php

declare(strict_types=1);

namespace WorkPlanner\Template;

class TemplateActivity
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $durationPercent,
        public readonly string $color,
        public readonly bool $isMilestone,
        public readonly int $priority,
        public readonly int $sortOrder
    ) {}
}
