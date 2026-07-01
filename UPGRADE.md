# Upgrade Guide

## 1.0.0

### `ProjectInputDTO` constructor parameter order

PHP 8.3+ deprecates optional parameters declared before required parameters. Version 1.0.0 reorders constructor arguments for compatibility.

**Before (0.x positional — deprecated):**

```php
new ProjectInputDTO(
    $workTypeId,
    $template,
    $startDate,
    $endDate,
    $durationDays,
    $calendar
);
```

**After (1.0.0 — use named arguments or new order):**

```php
new ProjectInputDTO(
    workTypeId: $workTypeId,
    template: $template,
    startDate: $startDate,
    calendar: $calendar,
    endDate: $endDate,
    durationDays: $durationDays,
);
```

Positional callers must place `$calendar` before optional date/duration arguments.

### Package name

Composer package name is now `workplanner/work-planner` (formerly `workplanner/planner` in local development).

```bash
composer require workplanner/work-planner
```

### Host integration

HTTP controllers require host closures that wire your application's services into package contracts. See [README.md](README.md#host-integration).
