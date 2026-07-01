<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

class PlanningResultDTO
{
    public function __construct(
        public readonly array $activities,
        public readonly array $dependencies,
        public readonly GanttChartDTO $gantt,
        public readonly int $totalDays,
        public readonly int $workingDays,
        public readonly int $criticalPathDays
    ) {}
}
