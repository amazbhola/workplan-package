<?php

declare(strict_types=1);

namespace WorkPlanner\Template;

class TemplateCollection implements \IteratorAggregate, \Countable
{
    /** @var TemplateActivity[] */
    private array $activities = [];

    /** @var TemplateDependency[] */
    private array $dependencies = [];

    public function __construct(
        public readonly int $workTypeId,
        public readonly int $versionId
    ) {}

    public function addActivity(TemplateActivity $activity): self
    {
        $this->activities[$activity->id] = $activity;
        return $this;
    }

    public function addDependency(TemplateDependency $dependency): self
    {
        $this->dependencies[] = $dependency;
        return $this;
    }

    public function getActivities(): array
    {
        usort($this->activities, fn(TemplateActivity $a, TemplateActivity $b) => $a->sortOrder <=> $b->sortOrder);
        return $this->activities;
    }

    public function getDependencies(): array
    {
        return $this->dependencies;
    }

    public function getActivity(int $id): ?TemplateActivity
    {
        return $this->activities[$id] ?? null;
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->getActivities());
    }

    public function count(): int
    {
        return count($this->activities);
    }
}
