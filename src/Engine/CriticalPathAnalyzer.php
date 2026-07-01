<?php

declare(strict_types=1);

namespace WorkPlanner\Engine;

class CriticalPathAnalyzer
{
    public function calculate(array $activities, array $dependencies, array $activityDates): array
    {
        $es = [];
        $ef = [];
        $ls = [];
        $lf = [];
        $slack = [];
        $critical = [];
        $criticalDays = 0;

        $activityMap = [];
        foreach ($activities as $activity) {
            $activityMap[$activity->id] = $activity;
        }

        // Forward pass (ES, EF)
        foreach ($activities as $activity) {
            $this->forwardPass($activity, $activities, $dependencies, $activityDates, $es, $ef, $activityMap);
        }

        // Backward pass (LS, LF)
        $projectEnd = $ef[end($activities)->id];
        foreach (array_reverse($activities) as $activity) {
            $this->backwardPass($activity, $activities, $dependencies, $activityDates, $es, $ef, $ls, $lf, $projectEnd, $activityMap);
        }

        // Slack and critical
        foreach ($activities as $activity) {
            $s = $this->dateDiffDays($es[$activity->id], $ls[$activity->id]);
            $slack[$activity->id] = $s;
            $critical[$activity->id] = $s === 0;
            if ($critical[$activity->id]) {
                $criticalDays += $activity->durationDays;
            }
        }

        return [
            'early_start' => $es,
            'early_finish' => $ef,
            'late_start' => $ls,
            'late_finish' => $lf,
            'slack' => $slack,
            'critical' => $critical,
            'critical_path_days' => $criticalDays
        ];
    }

    private function forwardPass($activity, array $activities, array $dependencies, array $activityDates, array &$es, array &$ef, array $activityMap): void
    {
        if (isset($es[$activity->id])) {
            return;
        }

        $maxEf = $activityDates[$activity->id]['start'];
        $preds = array_filter($dependencies, fn($d) => $d->successorId === $activity->id);

        foreach ($preds as $pred) {
            $predActivity = $activityMap[$pred->predecessorId];
            $this->forwardPass($predActivity, $activities, $dependencies, $activityDates, $es, $ef, $activityMap);
            if ($ef[$pred->predecessorId] > $maxEf) {
                $maxEf = $ef[$pred->predecessorId];
            }
        }

        $es[$activity->id] = $activityDates[$activity->id]['start'];
        $ef[$activity->id] = $activityDates[$activity->id]['end'];
    }

    private function backwardPass($activity, array $activities, array $dependencies, array $activityDates, array $es, array $ef, array &$ls, array &$lf, \DateTimeInterface $projectEnd, array $activityMap): void
    {
        if (isset($ls[$activity->id])) {
            return;
        }

        $minLs = $projectEnd;

        $succs = array_filter($dependencies, fn($d) => $d->predecessorId === $activity->id);
        foreach ($succs as $succ) {
            $succActivity = $activityMap[$succ->successorId];
            $this->backwardPass($succActivity, $activities, $dependencies, $activityDates, $es, $ef, $ls, $lf, $projectEnd, $activityMap);
            if ($ls[$succ->successorId] < $minLs) {
                $minLs = $ls[$succ->successorId];
            }
        }

        $lf[$activity->id] = $activityDates[$activity->id]['end'];
        $ls[$activity->id] = $activityDates[$activity->id]['start'];
    }

    private function dateDiffDays(\DateTimeInterface $a, \DateTimeInterface $b): int
    {
        $diff = $a->diff($b);
        return (int)$diff->days;
    }
}
