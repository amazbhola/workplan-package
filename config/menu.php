<?php

declare(strict_types=1);

/**
 * Package menu manifest (published to config/workplanner-menu.php).
 * Host layouts may iterate this list and apply permission checks.
 */
return [
    ['label' => 'Dashboard', 'href' => '/dashboard', 'permission' => 'dashboard.view'],
    ['label' => 'Projects', 'href' => '/projects', 'permission' => 'projects.view'],
    ['label' => 'Calendar', 'href' => '/calendar', 'permission' => 'projects.view'],
    ['label' => 'Reports', 'href' => '/reports', 'permission' => 'reports.view'],
    ['label' => 'Settings', 'href' => '/settings', 'permission' => 'settings.manage'],
    ['label' => 'Users', 'href' => '/users', 'permission' => 'users.view'],
];
