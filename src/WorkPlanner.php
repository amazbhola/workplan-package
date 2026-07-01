<?php

declare(strict_types=1);

namespace WorkPlanner;

use WorkPlanner\DTO\ActivityDTO;
use WorkPlanner\DTO\PlanningResultDTO;
use WorkPlanner\DTO\ProjectInputDTO;
use WorkPlanner\Engine\CriticalPathAnalyzer;
use WorkPlanner\Engine\DateEngine;
use WorkPlanner\Engine\DependencyEngine;
use WorkPlanner\Engine\DurationEngine;
use WorkPlanner\Engine\GanttEngine;
use WorkPlanner\Exception\WorkPlannerException;
use WorkPlanner\Template\TemplateActivity;
use WorkPlanner\Template\TemplateCollection;
use WorkPlanner\Template\TemplateValidator;

/**
 * Public planning API — orchestrates package engines into a single generate() call.
 */
class WorkPlanner
{
  public function __construct(
    private readonly TemplateValidator $templateValidator = new TemplateValidator(),
    private readonly DurationEngine $durationEngine = new DurationEngine(),
    private readonly DependencyEngine $dependencyEngine = new DependencyEngine(),
    private readonly CriticalPathAnalyzer $criticalPathAnalyzer = new CriticalPathAnalyzer(),
    private readonly GanttEngine $ganttEngine = new GanttEngine()
  ) {}

  public function generate(ProjectInputDTO $input): PlanningResultDTO
  {
    $collection = $input->template;

    if ($collection->workTypeId !== $input->workTypeId) {
      throw new WorkPlannerException('Template work type does not match project input.');
    }

    $this->templateValidator->validate($collection);

    $templateActivities = $this->loadActivities($collection);
    $totalDays = $this->resolveTotalDays($input);

    $durations = $this->durationEngine->calculate($collection, $totalDays);
    $scheduled = $this->attachDurations($templateActivities, $durations);

    $dependencies = $this->dependencyEngine->mapDependencies($collection);

    $dateEngine = new DateEngine($input->calendar);
    $activityDates = $dateEngine->calculateDates($scheduled, $dependencies, $input->startDate);
    $this->applyDates($scheduled, $activityDates);

    $cpm = $this->criticalPathAnalyzer->calculate($scheduled, $dependencies, $activityDates);
    $this->applyCriticalFlags($scheduled, $cpm['critical']);

    $projectEnd = $this->resolveProjectEnd($scheduled);
    $workingDays = $input->calendar->workingDaysBetween($input->startDate, $projectEnd);

    $gantt = $this->ganttEngine->generate($scheduled, $input->startDate, $projectEnd);

    $activities = $this->buildActivityDtos($templateActivities, $scheduled, $cpm);

    return new PlanningResultDTO(
      activities: $activities,
      dependencies: $dependencies,
      gantt: $gantt,
      totalDays: $totalDays,
      workingDays: $workingDays,
      criticalPathDays: $cpm['critical_path_days']
    );
  }

  /**
   * @return list<TemplateActivity>
   */
  private function loadActivities(TemplateCollection $collection): array
  {
    $activities = $collection->getActivities();
    if ($activities === []) {
      throw new WorkPlannerException('Template must have at least one activity');
    }

    return $activities;
  }

  private function resolveTotalDays(ProjectInputDTO $input): int
  {
    if ($input->durationDays !== null && $input->durationDays > 0) {
      return $input->durationDays;
    }

    if ($input->endDate !== null) {
      $days = $input->calendar->workingDaysBetween($input->startDate, $input->endDate);
      if ($days < 1) {
        throw new WorkPlannerException('Project must span at least one working day.');
      }

      return $days;
    }

    throw new WorkPlannerException('Either durationDays or endDate must be provided.');
  }

  /**
   * @param list<TemplateActivity> $templateActivities
   * @param array<int, int> $durations
   * @return list<object>
   */
  private function attachDurations(array $templateActivities, array $durations): array
  {
    $scheduled = [];

    foreach ($templateActivities as $activity) {
      $scheduled[] = (object) [
        'id' => $activity->id,
        'name' => $activity->name,
        'durationDays' => $durations[$activity->id] ?? 0,
        'durationPercent' => $activity->durationPercent,
        'color' => $activity->color,
        'isMilestone' => $activity->isMilestone,
        'sortOrder' => $activity->sortOrder,
        'priority' => $activity->priority,
        'startDate' => null,
        'endDate' => null,
        'isCritical' => false,
        'progressPercent' => 0,
      ];
    }

    return $scheduled;
  }

  /**
   * @param list<object> $scheduled
   * @param array<int, array{start: \DateTimeInterface, end: \DateTimeInterface}> $activityDates
   */
  private function applyDates(array $scheduled, array $activityDates): void
  {
    foreach ($scheduled as $activity) {
      $dates = $activityDates[$activity->id] ?? null;
      if ($dates === null) {
        throw new WorkPlannerException("Missing schedule dates for activity {$activity->id}.");
      }

      $activity->startDate = $dates['start'];
      $activity->endDate = $dates['end'];
    }
  }

  /**
   * @param list<object> $scheduled
   * @param array<int, bool> $critical
   */
  private function applyCriticalFlags(array $scheduled, array $critical): void
  {
    foreach ($scheduled as $activity) {
      $activity->isCritical = !empty($critical[$activity->id]);
    }
  }

  /**
   * @param list<object> $scheduled
   */
  private function resolveProjectEnd(array $scheduled): \DateTimeInterface
  {
    $end = null;

    foreach ($scheduled as $activity) {
      if ($activity->endDate === null) {
        continue;
      }

      if ($end === null || $activity->endDate > $end) {
        $end = $activity->endDate;
      }
    }

    if ($end === null) {
      throw new WorkPlannerException('Unable to determine project end date.');
    }

    return $end;
  }

  /**
   * @param list<TemplateActivity> $templateActivities
   * @param list<object> $scheduled
   * @param array<string, array<int, mixed>> $cpm
   * @return list<ActivityDTO>
   */
  private function buildActivityDtos(array $templateActivities, array $scheduled, array $cpm): array
  {
    $templateById = [];
    foreach ($templateActivities as $templateActivity) {
      $templateById[$templateActivity->id] = $templateActivity;
    }

    $dtos = [];

    foreach ($scheduled as $activity) {
      $id = $activity->id;
      $template = $templateById[$id] ?? null;

      $dtos[] = new ActivityDTO(
        id: $id,
        templateActivityId: $id,
        name: $activity->name,
        durationDays: $activity->durationDays,
        durationPercent: $template?->durationPercent ?? $activity->durationPercent,
        startDate: $activity->startDate,
        endDate: $activity->endDate,
        earlyStart: $cpm['early_start'][$id] ?? null,
        earlyFinish: $cpm['early_finish'][$id] ?? null,
        lateStart: $cpm['late_start'][$id] ?? null,
        lateFinish: $cpm['late_finish'][$id] ?? null,
        slackDays: $cpm['slack'][$id] ?? 0,
        isCritical: !empty($cpm['critical'][$id]),
        isMilestone: $activity->isMilestone,
        color: $activity->color,
        sortOrder: $template?->sortOrder ?? $activity->sortOrder
      );
    }

    return $dtos;
  }
}
