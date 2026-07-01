<?php

declare(strict_types=1);

namespace WorkPlanner\Engine;

use WorkPlanner\Template\TemplateCollection;
use WorkPlanner\Template\TemplateActivity;

class DurationEngine
{
    public function calculate(TemplateCollection $collection, int $totalDays): array
    {
        $durations = [];
        $totalAssigned = 0;
        $activities = $collection->getActivities();

        foreach ($activities as $activity) {
            $duration = (int) round($totalDays * ($activity->durationPercent / 100));
            $durations[$activity->id] = $duration;
            $totalAssigned += $duration;
        }

        $difference = $totalDays - $totalAssigned;
        if ($difference !== 0 && count($activities) > 0) {
            // Add difference to the first activity
            $first = reset($activities);
            $durations[$first->id] += $difference;
        }

        return $durations;
    }
}
