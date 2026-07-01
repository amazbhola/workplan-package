# WorkPlanner::generate() — Implementation Report

**Date:** July 1, 2026  
**Status:** Complete  
**Scope:** Package-only planning orchestrator (`WorkPlanner::generate()`)

---

## Summary

`WorkPlanner::generate()` is the single public entry point for the planning package. It wires existing engines in sequence and returns `PlanningResultDTO`. No Projects module, `PlanningService`, controllers, database, or `App\` code was added or modified.

**Application boundary:** `app/` was **not modified**.

---

## Created Files (package only)

| File | Purpose |
|------|---------|
| `package/workplanner/src/WorkPlanner.php` | Orchestrator facade |
| `package/workplanner/tests/WorkPlannerGenerateTest.php` | Unit tests (22 assertions) |
| `package/workplanner/bin/test-generate` | CLI test runner |

---

## Engine fixes (prerequisite)

`DateTimeImmutable` inputs caused infinite loops in existing engines (`modify()` return value was discarded). Minimal fixes inside the package:

| File | Fix |
|------|-----|
| `Calendar/WorkingCalendar.php` | Reassign `$date = $date->modify(...)` in `addWorkingDays` / `workingDaysBetween` |
| `Engine/GanttEngine.php` | Reassign `$current = $current->modify(...)` in `generateColumns` |

`bin/test-calendar-provider` still passes after the calendar fix.

---

## Pipeline

| Step | Component | Output |
|------|-----------|--------|
| 1 | `TemplateValidator` | Validates % sum, activities, no cycles |
| 2 | `loadActivities()` | `TemplateActivity[]` from `ProjectInputDTO->template` |
| 3 | `DurationEngine` | Per-activity `durationDays` (sum = `totalDays`) |
| 4 | `DependencyEngine` | `DependencyDTO[]` |
| 5 | `DateEngine` | Start/end dates per activity |
| 6 | `CriticalPathAnalyzer` | ES/EF/LS/LF, slack, critical flags |
| 7 | Timeline bounds | `projectEnd` = max activity end; `workingDays` via calendar |
| 8 | `GanttEngine` | `GanttChartDTO` (columns = timeline buckets, bars) |
| 9 | Assemble | `PlanningResultDTO` with `ActivityDTO[]` |

`ScheduleGenerator` / `TimelineDTO` do not exist in the package. Timeline step uses project date bounds + `GanttEngine` `TimeColumnDTO` columns (existing classes).

---

## API

```php
use WorkPlanner\WorkPlanner;
use WorkPlanner\DTO\ProjectInputDTO;

$planner = new WorkPlanner();
$result = $planner->generate(new ProjectInputDTO(
    workTypeId: 1,
    template: $templateCollection,
    startDate: new DateTimeImmutable('2026-07-01'),
    endDate: null,
    durationDays: 20,
    calendar: $workingCalendar
));
```

### Input rules

| Field | Rule |
|-------|------|
| `template` | Pre-loaded `TemplateCollection` (loader is caller's responsibility) |
| `workTypeId` | Must match `template->workTypeId` |
| `durationDays` | Used when `> 0` |
| `endDate` | Used when `durationDays` not set; working days between start/end |
| `calendar` | Required `WorkingCalendar` |

Throws `WorkPlannerException` on validation or missing duration input.

### Output (`PlanningResultDTO`)

| Property | Content |
|----------|---------|
| `activities` | `ActivityDTO[]` with dates, CPM fields, milestone, color |
| `dependencies` | `DependencyDTO[]` |
| `gantt` | `GanttChartDTO` |
| `totalDays` | Planned working-day budget |
| `workingDays` | Calendar working days from start to project end |
| `criticalPathDays` | Sum of critical activity durations |

---

## Dependencies injected (defaults)

```php
new WorkPlanner(
    templateValidator: new TemplateValidator(),
    durationEngine: new DurationEngine(),
    dependencyEngine: new DependencyEngine(),
    criticalPathAnalyzer: new CriticalPathAnalyzer(),
    ganttEngine: new GanttEngine(),
);
```

`DateEngine` is constructed per call with `$input->calendar` (requires calendar instance).

---

## Boundary compliance

| Rule | Status |
|------|--------|
| No `App\` imports | ✅ |
| No database | ✅ |
| No repositories | ✅ |
| No duplicate engine logic | ✅ |
| Returns package DTOs only | ✅ |
| No Projects / PlanningService | ✅ |

---

## Tests

```bash
php package/workplanner/bin/test-generate
# or
php package/workplanner/tests/WorkPlannerGenerateTest.php
```

**22/22 passed** — covers:

- Full pipeline result shape
- Duration sum = `totalDays`
- Sort order preserved
- FS dependencies
- Date ordering
- CPM / critical path days
- Milestones and Gantt colors
- Timeline columns via GanttEngine
- `endDate` duration resolution
- Validation failures (empty template, bad %, work type mismatch, missing duration)
- No App/Core imports in `WorkPlanner.php`

---

## Future wiring (out of scope)

```php
// Host app (later):
$template = (new DatabaseTemplateLoader())->load($workTypeId);
$calendar = (new DatabaseCalendarProvider())->getCalendar();
$result = (new WorkPlanner())->generate(new ProjectInputDTO(...));
```

---

## Related

- `docs/DATABASE_TEMPLATE_LOADER_REPORT.md` — template → `TemplateCollection`
- `docs/CALENDAR_PROVIDER_INTEGRATION_REPORT.md` — calendar → `WorkingCalendar`
- `docs/SOFTWARE_DESIGN_DOCUMENT.md` §7 — planning engine design
