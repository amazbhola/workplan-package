# Changelog

All notable changes to `workplanner/work-planner` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-07-01

### Added

- Packagist-ready `composer.json` (`workplanner/work-planner`)
- Planning engine public API: `WorkPlanner::generate()`
- Gantt, CPM, dependency, duration, and date engines
- Framework-agnostic contracts for HTTP, session, authorization, views, and database
- Package HTTP controllers (dashboard, projects, templates, calendar, reports, exports, settings, users)
- `WorkPlannerServiceProvider` with host bridge registration and publish tags
- `PackageInstaller` for publishing config, views, assets, migrations, and seeds
- Laravel auto-discovery provider (`WorkPlanner\Laravel\WorkPlannerServiceProvider`)
- `workplanner:publish` Artisan command (Laravel)
- Bundled database migrations and seeders
- UI component views, CSS, and JavaScript assets
- Unit test script for `WorkPlanner::generate()`

### Changed

- **`ProjectInputDTO` constructor parameter order** — required `$calendar` now precedes optional `$endDate` and `$durationDays` (fixes PHP 8.3 deprecation). See [UPGRADE.md](UPGRADE.md).

[1.0.0]: https://github.com/workplanner/work-planner/releases/tag/v1.0.0
