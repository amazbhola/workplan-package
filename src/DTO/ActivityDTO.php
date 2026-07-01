<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

class ActivityDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $templateActivityId,
        public readonly string $name,
        public readonly int $durationDays,
        public readonly float $durationPercent,
        public readonly \DateTimeInterface $startDate,
        public readonly \DateTimeInterface $endDate,
        public readonly ?\DateTimeInterface $earlyStart = null,
        public readonly ?\DateTimeInterface $earlyFinish = null,
        public readonly ?\DateTimeInterface $lateStart = null,
        public readonly ?\DateTimeInterface $lateFinish = null,
        public readonly int $slackDays = 0,
        public readonly bool $isCritical = false,
        public readonly bool $isMilestone = false,
        public readonly string $color = '#3498db',
        public readonly int $sortOrder = 0
    ) {}
}
