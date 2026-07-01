<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class RolePermissionSeeder extends Seeder
{
  public function run(): void
  {
    $map = [
      'super-admin' => [
        'dashboard.view',
        'projects.view', 'projects.create', 'projects.update', 'projects.delete', 'projects.export', 'projects.regenerate',
        'templates.view', 'templates.create', 'templates.update', 'templates.delete',
        'work-types.view', 'work-types.create', 'work-types.update', 'work-types.delete',
        'work-type-categories.view', 'work-type-categories.create', 'work-type-categories.update', 'work-type-categories.delete',
        'departments.view', 'departments.create', 'departments.update', 'departments.delete',
        'firms.view', 'firms.create', 'firms.update', 'firms.delete',
        'engineers.view', 'engineers.create', 'engineers.update', 'engineers.delete',
        'holidays.view', 'holidays.create', 'holidays.update', 'holidays.delete',
        'workingdays.view', 'workingdays.create', 'workingdays.update', 'workingdays.delete',
        'settings.manage',
        'users.view', 'users.manage',
        'reports.view',
      ],
      'admin' => [
        'dashboard.view',
        'projects.view', 'projects.create', 'projects.update', 'projects.delete', 'projects.export', 'projects.regenerate',
        'templates.view', 'templates.create', 'templates.update', 'templates.delete',
        'work-types.view', 'work-types.create', 'work-types.update', 'work-types.delete',
        'work-type-categories.view', 'work-type-categories.create', 'work-type-categories.update', 'work-type-categories.delete',
        'departments.view', 'departments.create', 'departments.update', 'departments.delete',
        'firms.view', 'firms.create', 'firms.update', 'firms.delete',
        'engineers.view', 'engineers.create', 'engineers.update', 'engineers.delete',
        'holidays.view', 'holidays.create', 'holidays.update', 'holidays.delete',
        'workingdays.view', 'workingdays.create', 'workingdays.update', 'workingdays.delete',
        'settings.manage',
        'users.view',
        'reports.view',
      ],
      'planner' => [
        'dashboard.view',
        'projects.view', 'projects.create', 'projects.update', 'projects.export', 'projects.regenerate',
        'templates.view',
        'reports.view',
      ],
      'viewer' => [
        'dashboard.view',
        'projects.view',
        'reports.view',
      ],
    ];

    foreach ($map as $roleSlug => $permissionSlugs) {
      $role = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
      if (!$role) {
        continue;
      }

      foreach ($permissionSlugs as $permissionSlug) {
        $permission = $this->db->fetchOne('SELECT id FROM permissions WHERE slug = ?', [$permissionSlug]);
        if (!$permission) {
          continue;
        }

        $exists = $this->db->fetchOne(
          'SELECT role_id FROM role_permissions WHERE role_id = ? AND permission_id = ?',
          [$role['id'], $permission['id']]
        );

        if (!$exists) {
          $this->db->insert('role_permissions', [
            'role_id' => $role['id'],
            'permission_id' => $permission['id'],
            'created_at' => date('Y-m-d H:i:s'),
          ]);
        }
      }
    }
  }
}
