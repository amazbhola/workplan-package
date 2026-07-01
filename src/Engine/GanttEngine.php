<?php

declare(strict_types=1);

namespace WorkPlanner\Engine;

use WorkPlanner\DTO\GanttChartDTO;
use WorkPlanner\DTO\GanttBarDTO;
use WorkPlanner\DTO\TimeColumnDTO;

class GanttEngine
{
    public function generate(
        array $activities,
        \DateTimeInterface $projectStart,
        \DateTimeInterface $projectEnd,
        string $viewMode = TimeColumnDTO::VIEW_WEEK
    ): GanttChartDTO {
        $columns = $this->generateColumns($projectStart, $projectEnd, $viewMode);
        $bars = $this->generateBars($activities, $columns, $projectStart);

        return new GanttChartDTO(
            projectStart: $projectStart,
            projectEnd: $projectEnd,
            today: new \DateTime(),
            columns: $columns,
            bars: $bars
        );
    }

    private function generateColumns(\DateTimeInterface $start, \DateTimeInterface $end, string $viewMode): array
    {
        $columns = [];
        $current = \DateTime::createFromInterface($start);
        $end = \DateTime::createFromInterface($end);
        $widths = [
            TimeColumnDTO::VIEW_DAY => 24,
            TimeColumnDTO::VIEW_WEEK => 40,
            TimeColumnDTO::VIEW_MONTH => 80,
            TimeColumnDTO::VIEW_QUARTER => 120
        ];
        $width = $widths[$viewMode] ?? 40;

        while ($current <= $end) {
            $columnStart = (clone $current);

            if ($viewMode === TimeColumnDTO::VIEW_DAY) {
                $label = $current->format('M d');
                $current = $current->modify('+1 day');
            } elseif ($viewMode === TimeColumnDTO::VIEW_WEEK) {
                $label = $current->format('M d');
                $current = $current->modify('+1 week');
            } elseif ($viewMode === TimeColumnDTO::VIEW_MONTH) {
                $label = $current->format('M Y');
                $current = $current->modify('+1 month');
            } else {
                $q = ceil((int) $current->format('n') / 3);
                $label = sprintf('Q%d %d', $q, (int) $current->format('Y'));
                $current = $current->modify('+3 months');
            }

            $columnEnd = (clone $current)->modify('-1 day');

            $columns[] = new TimeColumnDTO(
                viewMode: $viewMode,
                startDate: $columnStart,
                endDate: $columnEnd,
                label: $label,
                width: $width
            );
        }

        return $columns;
    }

    private function generateBars(array $activities, array $columns, \DateTimeInterface $projectStart): array
    {
        $totalWidth = array_sum(array_map(fn($c) => $c->width, $columns));
        $projectDuration = $projectStart->diff(end($columns)->endDate)->days + 1;
        $pxPerDay = $projectDuration > 0 ? $totalWidth / $projectDuration : 0;
        $bars = [];

        foreach ($activities as $activity) {
            $leftDays = $projectStart->diff($activity->startDate)->days;
            $left = (int) round($leftDays * $pxPerDay);
            $durationDays = $activity->startDate->diff($activity->endDate)->days + 1;
            $width = max(1, (int) round($durationDays * $pxPerDay));

            $bars[] = new GanttBarDTO(
                activityId: $activity->id,
                label: $activity->name,
                left: $left,
                width: $width,
                color: $activity->color,
                progressPercent: $activity->progressPercent ?? 0,
                isCritical: $activity->isCritical,
                isMilestone: $activity->isMilestone
            );
        }

        return $bars;
    }
}
