<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

class GanttBarDTO
{
    public function __construct(
        public readonly int $activityId,
        public readonly string $label,
        public readonly int $left,
        public readonly int $width,
        public readonly string $color,
        public readonly float $progressPercent = 0,
        public readonly bool $isCritical = false,
        public readonly bool $isMilestone = false
    ) {}
}
