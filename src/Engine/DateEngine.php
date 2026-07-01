<?php

declare(strict_types=1);

namespace WorkPlanner\Engine;

use WorkPlanner\Calendar\WorkingCalendar;
use WorkPlanner\Template\TemplateDependency;
use WorkPlanner\DTO\DependencyDTO;

class DateEngine
{
    public function __construct(
        private WorkingCalendar $calendar
    ) {}

    public function calculateDates(
        array $activities,
        array $dependencies,
        \DateTimeInterface $projectStart
    ): array {
        $dates = [];
        $visited = [];

        foreach ($activities as $activity) {
            if (!isset($visited[$activity->id])) {
                $this->calculateActivityDates($activity, $activities, $dependencies, $projectStart, $dates, $visited);
            }
        }

        return $dates;
    }

    private function calculateActivityDates(
        $activity,
        array $activities,
        array $dependencies,
        \DateTimeInterface $projectStart,
        array &$dates,
        array &$visited
    ): void {
        if (isset($visited[$activity->id])) {
            return;
        }

        $visited[$activity->id] = true;
        $start = (clone $projectStart);

        $preds = array_filter($dependencies, fn(DependencyDTO $d) => $d->successorId === $activity->id);

        foreach ($preds as $pred) {
            $predActivity = $this->findActivityById($activities, $pred->predecessorId);
            if ($predActivity) {
                $this->calculateActivityDates($predActivity, $activities, $dependencies, $projectStart, $dates, $visited);
                $predDates = $dates[$predActivity->id];

                if ($pred->type === TemplateDependency::TYPE_FS) {
                    $candidate = $this->calendar->addWorkingDays($predDates['end'], $pred->lagDays + 1);
                    if ($candidate > $start) {
                        $start = $candidate;
                    }
                } elseif ($pred->type === TemplateDependency::TYPE_SS) {
                    $candidate = $this->calendar->addWorkingDays($predDates['start'], $pred->lagDays);
                    if ($candidate > $start) {
                        $start = $candidate;
                    }
                }
            }
        }

        $end = $this->calendar->addWorkingDays($start, $activity->durationDays - 1);
        $dates[$activity->id] = [
            'start' => $start,
            'end' => $end
        ];
    }

    private function findActivityById(array $activities, int $id): mixed
    {
        foreach ($activities as $activity) {
            if ($activity->id === $id) {
                return $activity;
            }
        }

        return null;
    }
}
