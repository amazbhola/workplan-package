<?php

declare(strict_types=1);

/**
 * Package permission manifest (published to config/workplanner-permissions.php).
 * Host seeders remain authoritative until package seeds are published.
 */
return [
    'groups' => [
        'dashboard' => ['dashboard.view'],
        'projects' => [
            'projects.view',
            'projects.create',
            'projects.update',
            'projects.delete',
            'projects.export',
            'projects.regenerate',
        ],
        'settings' => ['settings.manage'],
        'users' => ['users.view', 'users.manage'],
        'reports' => ['reports.view'],
    ],
];
