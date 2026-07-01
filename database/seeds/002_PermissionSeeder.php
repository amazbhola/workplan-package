<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class PermissionSeeder extends Seeder
{
  public function run(): void
  {
    $permissions = [
      ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'group_name' => 'dashboard'],
      ['name' => 'View Projects', 'slug' => 'projects.view', 'group_name' => 'projects'],
      ['name' => 'Create Projects', 'slug' => 'projects.create', 'group_name' => 'projects'],
      ['name' => 'Update Projects', 'slug' => 'projects.update', 'group_name' => 'projects'],
      ['name' => 'Delete Projects', 'slug' => 'projects.delete', 'group_name' => 'projects'],
      ['name' => 'Export Projects', 'slug' => 'projects.export', 'group_name' => 'projects'],
      ['name' => 'Regenerate Projects', 'slug' => 'projects.regenerate', 'group_name' => 'projects'],
      ['name' => 'View Templates', 'slug' => 'templates.view', 'group_name' => 'templates'],
      ['name' => 'Create Templates', 'slug' => 'templates.create', 'group_name' => 'templates'],
      ['name' => 'Update Templates', 'slug' => 'templates.update', 'group_name' => 'templates'],
      ['name' => 'Delete Templates', 'slug' => 'templates.delete', 'group_name' => 'templates'],
      ['name' => 'View Work Types', 'slug' => 'work-types.view', 'group_name' => 'work-types'],
      ['name' => 'Create Work Types', 'slug' => 'work-types.create', 'group_name' => 'work-types'],
      ['name' => 'Update Work Types', 'slug' => 'work-types.update', 'group_name' => 'work-types'],
      ['name' => 'Delete Work Types', 'slug' => 'work-types.delete', 'group_name' => 'work-types'],
      ['name' => 'View Work Type Categories', 'slug' => 'work-type-categories.view', 'group_name' => 'work-type-categories'],
      ['name' => 'Create Work Type Categories', 'slug' => 'work-type-categories.create', 'group_name' => 'work-type-categories'],
      ['name' => 'Update Work Type Categories', 'slug' => 'work-type-categories.update', 'group_name' => 'work-type-categories'],
      ['name' => 'Delete Work Type Categories', 'slug' => 'work-type-categories.delete', 'group_name' => 'work-type-categories'],
      ['name' => 'View Departments', 'slug' => 'departments.view', 'group_name' => 'departments'],
      ['name' => 'Create Departments', 'slug' => 'departments.create', 'group_name' => 'departments'],
      ['name' => 'Update Departments', 'slug' => 'departments.update', 'group_name' => 'departments'],
      ['name' => 'Delete Departments', 'slug' => 'departments.delete', 'group_name' => 'departments'],
      ['name' => 'View Firms', 'slug' => 'firms.view', 'group_name' => 'firms'],
      ['name' => 'Create Firms', 'slug' => 'firms.create', 'group_name' => 'firms'],
      ['name' => 'Update Firms', 'slug' => 'firms.update', 'group_name' => 'firms'],
      ['name' => 'Delete Firms', 'slug' => 'firms.delete', 'group_name' => 'firms'],
      ['name' => 'View Engineers', 'slug' => 'engineers.view', 'group_name' => 'engineers'],
      ['name' => 'Create Engineers', 'slug' => 'engineers.create', 'group_name' => 'engineers'],
      ['name' => 'Update Engineers', 'slug' => 'engineers.update', 'group_name' => 'engineers'],
      ['name' => 'Delete Engineers', 'slug' => 'engineers.delete', 'group_name' => 'engineers'],
      ['name' => 'View Holidays', 'slug' => 'holidays.view', 'group_name' => 'calendar'],
      ['name' => 'Create Holidays', 'slug' => 'holidays.create', 'group_name' => 'calendar'],
      ['name' => 'Update Holidays', 'slug' => 'holidays.update', 'group_name' => 'calendar'],
      ['name' => 'Delete Holidays', 'slug' => 'holidays.delete', 'group_name' => 'calendar'],
      ['name' => 'View Working Days', 'slug' => 'workingdays.view', 'group_name' => 'calendar'],
      ['name' => 'Create Working Days', 'slug' => 'workingdays.create', 'group_name' => 'calendar'],
      ['name' => 'Update Working Days', 'slug' => 'workingdays.update', 'group_name' => 'calendar'],
      ['name' => 'Delete Working Days', 'slug' => 'workingdays.delete', 'group_name' => 'calendar'],
      ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'group_name' => 'settings'],
      ['name' => 'View Users', 'slug' => 'users.view', 'group_name' => 'users'],
      ['name' => 'Manage Users', 'slug' => 'users.manage', 'group_name' => 'users'],
      ['name' => 'View Reports', 'slug' => 'reports.view', 'group_name' => 'reports'],
    ];

    foreach ($permissions as $permission) {
      $exists = $this->db->fetchOne('SELECT id FROM permissions WHERE slug = ?', [$permission['slug']]);
      if (!$exists) {
        $this->db->insert('permissions', array_merge($permission, [
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
