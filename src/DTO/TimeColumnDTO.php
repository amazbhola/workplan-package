<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

class TimeColumnDTO
{
    public const VIEW_DAY = 'day';
    public const VIEW_WEEK = 'week';
    public const VIEW_MONTH = 'month';
    public const VIEW_QUARTER = 'quarter';

    public function __construct(
        public readonly string $viewMode,
        public readonly \DateTimeInterface $startDate,
        public readonly \DateTimeInterface $endDate,
        public readonly string $label,
        public readonly int $width = 0
    ) {}
}
