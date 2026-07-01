<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

/**
 * Adds granular working day permissions for existing installations.
 */
class WorkingDayPermissionsSeeder extends Seeder
{
  public function run(): void
  {
    $permissions = [
      ['name' => 'View Working Days', 'slug' => 'workingdays.view', 'group_name' => 'calendar'],
      ['name' => 'Create Working Days', 'slug' => 'workingdays.create', 'group_name' => 'calendar'],
      ['name' => 'Update Working Days', 'slug' => 'workingdays.update', 'group_name' => 'calendar'],
      ['name' => 'Delete Working Days', 'slug' => 'workingdays.delete', 'group_name' => 'calendar'],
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

    $roleMap = [
      'super-admin' => ['workingdays.view', 'workingdays.create', 'workingdays.update', 'workingdays.delete'],
      'admin' => ['workingdays.view', 'workingdays.create', 'workingdays.update', 'workingdays.delete'],
    ];

    foreach ($roleMap as $roleSlug => $slugs) {
      $role = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
      if (!$role) {
        continue;
      }

      $this->attachPermissions((int) $role['id'], $slugs);
    }
  }

  private function attachPermissions(int $roleId, array $slugs): void
  {
    foreach ($slugs as $slug) {
      $permission = $this->db->fetchOne('SELECT id FROM permissions WHERE slug = ?', [$slug]);
      if (!$permission) {
        continue;
      }

      $linked = $this->db->fetchOne(
        'SELECT role_id FROM role_permissions WHERE role_id = ? AND permission_id = ?',
        [$roleId, $permission['id']]
      );

      if (!$linked) {
        $this->db->insert('role_permissions', [
          'role_id' => $roleId,
          'permission_id' => $permission['id'],
          'created_at' => date('Y-m-d H:i:s'),
        ]);
      }
    }
  }
}
