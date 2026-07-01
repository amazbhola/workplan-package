# Contributing

Thank you for contributing to Work Planner.

## Development setup

```bash
git clone https://github.com/workplanner/work-planner.git
cd work-planner
composer install
composer test
```

For development inside the reference host application (monorepo), clone the full application repository and use the path repository defined in the root `composer.json`.

## Coding standards

- PHP 8.3+ with `declare(strict_types=1);` in every file
- PSR-4 namespace `WorkPlanner\` mapped to `src/`
- Package code must **not** import `App\` or `Core\` namespaces
- Business logic belongs in package engines/services; host-specific persistence stays behind contracts and closures
- Prefer named constructor arguments for DTOs with optional parameters

## Pull requests

1. Fork the repository and create a feature branch from `main`
2. Add or update tests for behavioral changes
3. Run `composer test` and `composer validate --strict` in the package directory
4. Update `CHANGELOG.md` under `[Unreleased]` for user-visible changes
5. Open a pull request with a clear description and test plan

## Reporting issues

Include PHP version, package version, steps to reproduce, expected behavior, and actual behavior. For planning engine bugs, attach a minimal template definition when possible.

## Security

Report security vulnerabilities privately to team@workplanner.example rather than opening a public issue.
