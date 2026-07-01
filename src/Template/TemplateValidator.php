<?php

declare(strict_types=1);

namespace WorkPlanner\Template;

use WorkPlanner\Exception\WorkPlannerException;

class TemplateValidator
{
    public function validate(TemplateCollection $collection): void
    {
        $activities = $collection->getActivities();
        if (empty($activities)) {
            throw new WorkPlannerException('Template must have at least one activity');
        }

        $totalPercent = array_reduce(
            $activities,
            fn(float $sum, TemplateActivity $a) => $sum + $a->durationPercent,
            0.0
        );

        if (abs($totalPercent - 100) > 0.01) {
            throw new WorkPlannerException(sprintf('Activity duration percentages must sum to 100, got %0.2f', $totalPercent));
        }

        $this->validateNoCircularDependencies($collection);
    }

    private function validateNoCircularDependencies(TemplateCollection $collection): void
    {
        $visited = [];
        $path = [];

        foreach ($collection->getActivities() as $activity) {
            if (!$this->dfs($activity->id, $visited, $path, $collection)) {
                throw new WorkPlannerException('Circular dependency detected in template');
            }
        }
    }

    private function dfs(int $id, array &$visited, array &$path, TemplateCollection $collection): bool
    {
        if (isset($path[$id])) {
            return false;
        }

        if (isset($visited[$id])) {
            return true;
        }

        $visited[$id] = true;
        $path[$id] = true;

        foreach ($collection->getDependencies() as $dep) {
            if ($dep->predecessorId === $id && !$this->dfs($dep->successorId, $visited, $path, $collection)) {
                return false;
            }
        }

        unset($path[$id]);
        return true;
    }
}
