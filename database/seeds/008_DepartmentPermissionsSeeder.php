<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

/**
 * Adds granular department permissions for existing installations.
 */
class DepartmentPermissionsSeeder extends Seeder
{
  public function run(): void
  {
    $permissions = [
      ['name' => 'View Departments', 'slug' => 'departments.view', 'group_name' => 'departments'],
      ['name' => 'Create Departments', 'slug' => 'departments.create', 'group_name' => 'departments'],
      ['name' => 'Update Departments', 'slug' => 'departments.update', 'group_name' => 'departments'],
      ['name' => 'Delete Departments', 'slug' => 'departments.delete', 'group_name' => 'departments'],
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
      'super-admin' => ['departments.view', 'departments.create', 'departments.update', 'departments.delete'],
      'admin' => ['departments.view', 'departments.create', 'departments.update', 'departments.delete'],
    ];

    foreach ($roleMap as $roleSlug => $slugs) {
      $role = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
      if (!$role) {
        continue;
      }

      $this->attachPermissions((int) $role['id'], $slugs);
    }

    $legacy = $this->db->fetchOne("SELECT id FROM permissions WHERE slug = 'departments.manage'");
    if ($legacy) {
      $roles = $this->db->fetchAll(
        'SELECT role_id FROM role_permissions WHERE permission_id = ?',
        [$legacy['id']]
      );

      foreach ($roles as $row) {
        $this->attachPermissions((int) $row['role_id'], [
          'departments.view',
          'departments.create',
          'departments.update',
          'departments.delete',
        ]);
      }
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
