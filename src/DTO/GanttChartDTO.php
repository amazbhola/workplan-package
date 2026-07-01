<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

class GanttChartDTO
{
    public function __construct(
        public readonly \DateTimeInterface $projectStart,
        public readonly \DateTimeInterface $projectEnd,
        public readonly \DateTimeInterface $today,
        public readonly array $columns,
        public readonly array $bars
    ) {}
}
