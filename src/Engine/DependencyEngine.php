<?php

declare(strict_types=1);

namespace WorkPlanner\Engine;

use WorkPlanner\Template\TemplateCollection;
use WorkPlanner\Template\TemplateDependency;
use WorkPlanner\DTO\DependencyDTO;

class DependencyEngine
{
    public function mapDependencies(TemplateCollection $collection): array
    {
        $dependencies = [];

        foreach ($collection->getDependencies() as $dep) {
            $dependencies[] = new DependencyDTO(
                predecessorId: $dep->predecessorId,
                successorId: $dep->successorId,
                type: $dep->type,
                lagDays: $dep->lagDays
            );
        }

        if (empty($dependencies)) {
            $activities = $collection->getActivities();
            for ($i = 0; $i < count($activities) - 1; $i++) {
                $dependencies[] = new DependencyDTO(
                    predecessorId: $activities[$i]->id,
                    successorId: $activities[$i + 1]->id,
                    type: TemplateDependency::TYPE_FS
                );
            }
        }

        return $dependencies;
    }
}
