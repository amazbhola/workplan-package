# Database files

Migrations and seeders bundled with the Work Planner package.

Publish to your host application:

```bash
php vendor/workplanner/work-planner/bin/workplanner-install --tag=workplanner-migrations
php vendor/workplanner/work-planner/bin/workplanner-install --tag=workplanner-seeds
```

Or in Laravel:

```bash
php artisan vendor:publish --tag=workplanner-migrations
php artisan vendor:publish --tag=workplanner-seeds
```

Run migrations using your host application's migration runner after publishing.
