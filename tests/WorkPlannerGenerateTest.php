<?php

declare(strict_types=1);

/**
 * WorkPlanner::generate() unit tests (package only).
 * Usage: composer test  OR  php tests/WorkPlannerGenerateTest.php
 */

$autoloads = [
    dirname(__DIR__) . '/vendor/autoload.php',
    dirname(__DIR__, 3) . '/vendor/autoload.php',
];

foreach ($autoloads as $autoload) {
    if (is_file($autoload)) {
        require $autoload;
        break;
    }
}

use WorkPlanner\Calendar\WorkingCalendar;
use WorkPlanner\DTO\ActivityDTO;
use WorkPlanner\DTO\DependencyDTO;
use WorkPlanner\DTO\PlanningResultDTO;
use WorkPlanner\DTO\ProjectInputDTO;
use WorkPlanner\Exception\WorkPlannerException;
use WorkPlanner\Template\TemplateActivity;
use WorkPlanner\Template\TemplateCollection;
use WorkPlanner\Template\TemplateDependency;
use WorkPlanner\WorkPlanner;

$passed = 0;
$failed = 0;

function assert_true(bool $condition, string $label): void
{
  global $passed, $failed;
  if ($condition) {
    echo "[PASS] {$label}\n";
    $passed++;
  } else {
    echo "[FAIL] {$label}\n";
    $failed++;
  }
}

function assert_throws(callable $callback, string $label): void
{
  try {
    $callback();
    assert_true(false, $label . ' (expected exception)');
  } catch (WorkPlannerException) {
    assert_true(true, $label);
  }
}

function buildRoadTemplate(): TemplateCollection
{
  $collection = new TemplateCollection(workTypeId: 1, versionId: 100);

  $collection->addActivity(new TemplateActivity(1, 'Mobilization', 10.0, '#3498db', false, 5, 1));
  $collection->addActivity(new TemplateActivity(2, 'Earthwork', 30.0, '#2ecc71', false, 4, 2));
  $collection->addActivity(new TemplateActivity(3, 'Pavement', 50.0, '#e74c3c', false, 3, 3));
  $collection->addActivity(new TemplateActivity(4, 'Handover', 10.0, '#9b59b6', true, 1, 4));

  $collection->addDependency(new TemplateDependency(1, 2));
  $collection->addDependency(new TemplateDependency(2, 3));
  $collection->addDependency(new TemplateDependency(3, 4));

  return $collection;
}

function projectInput(
  TemplateCollection $template,
  ?int $durationDays = 20,
  ?\DateTimeInterface $endDate = null
): ProjectInputDTO {
  return new ProjectInputDTO(
    workTypeId: 1,
    template: $template,
    startDate: new DateTimeImmutable('2026-07-01'),
    calendar: new WorkingCalendar([1, 2, 3, 4, 5]),
    endDate: $endDate,
    durationDays: $durationDays,
  );
}

$planner = new WorkPlanner();
$template = buildRoadTemplate();
$result = $planner->generate(projectInput($template));

assert_true($result instanceof PlanningResultDTO, 'returns PlanningResultDTO');
assert_true(count($result->activities) === 4, 'loads four activities');
assert_true($result->activities[0] instanceof ActivityDTO, 'activities are ActivityDTO');

$durationSum = array_sum(array_map(fn (ActivityDTO $a) => $a->durationDays, $result->activities));
assert_true($durationSum === $result->totalDays, 'durations sum to totalDays');

$orders = array_map(fn (ActivityDTO $a) => $a->sortOrder, $result->activities);
assert_true($orders === [1, 2, 3, 4], 'activities preserve template sort order');

assert_true(count($result->dependencies) === 3, 'maps template dependencies');
assert_true($result->dependencies[0] instanceof DependencyDTO, 'dependencies are DependencyDTO');
assert_true(
  $result->dependencies[0]->predecessorId === 1
  && $result->dependencies[0]->successorId === 2
  && $result->dependencies[0]->type === DependencyDTO::TYPE_FS,
  'dependency chain is finish-to-start'
);

assert_true($result->activities[0]->startDate <= $result->activities[1]->startDate, 'dates respect dependency order');
assert_true($result->workingDays >= $result->totalDays, 'workingDays spans schedule');
assert_true($result->criticalPathDays > 0, 'CPM computes critical path days');
assert_true($result->gantt->bars !== [], 'gantt chart has bars');

$milestone = array_values(array_filter($result->activities, fn (ActivityDTO $a) => $a->isMilestone));
assert_true(count($milestone) === 1 && $milestone[0]->name === 'Handover', 'milestone flag preserved');

$purpleBar = array_values(array_filter(
  $result->gantt->bars,
  fn ($bar) => $bar->color === '#9b59b6'
));
assert_true(count($purpleBar) === 1, 'gantt bar colors match template');

assert_true(count($result->gantt->columns) > 0, 'timeline columns generated via GanttEngine');

// endDate input mode
$endDateResult = $planner->generate(projectInput(
  $template,
  durationDays: null,
  endDate: new DateTimeImmutable('2026-08-15')
));
assert_true($endDateResult->totalDays > 0, 'resolves totalDays from endDate');

// validation failures
$empty = new TemplateCollection(1, 1);
assert_throws(fn () => $planner->generate(projectInput($empty)), 'rejects empty template');

$badPercent = new TemplateCollection(1, 2);
$badPercent->addActivity(new TemplateActivity(1, 'Only', 50.0, '#000000', false, 1, 1));
assert_throws(fn () => $planner->generate(projectInput($badPercent)), 'rejects invalid duration percent sum');

$wrongType = new TemplateCollection(2, 3);
$wrongType->addActivity(new TemplateActivity(1, 'A', 100.0, '#000000', false, 1, 1));
assert_throws(fn () => $planner->generate(projectInput($wrongType)), 'rejects work type mismatch');

assert_throws(
  fn () => $planner->generate(new ProjectInputDTO(
    workTypeId: 1,
    template: $template,
    startDate: new DateTimeImmutable('2026-07-01'),
    calendar: new WorkingCalendar(),
    endDate: null,
    durationDays: null,
  )),
  'requires durationDays or endDate'
);

// package boundary — WorkPlanner must not reference App namespace
$source = file_get_contents(dirname(__DIR__) . '/src/WorkPlanner.php');
assert_true(!preg_match('/\bApp\\\\/', $source), 'WorkPlanner has no App namespace imports');
assert_true(!preg_match('/\buse Core\\\\/', $source), 'WorkPlanner has no Core namespace imports');

echo "\n{$passed} passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
