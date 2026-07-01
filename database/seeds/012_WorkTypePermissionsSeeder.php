<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

/**
 * Adds granular work type permissions for existing installations.
 */
class WorkTypePermissionsSeeder extends Seeder
{
  public function run(): void
  {
    $permissions = [
      ['name' => 'View Work Types', 'slug' => 'work-types.view', 'group_name' => 'work-types'],
      ['name' => 'Create Work Types', 'slug' => 'work-types.create', 'group_name' => 'work-types'],
      ['name' => 'Update Work Types', 'slug' => 'work-types.update', 'group_name' => 'work-types'],
      ['name' => 'Delete Work Types', 'slug' => 'work-types.delete', 'group_name' => 'work-types'],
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
      'super-admin' => ['work-types.view', 'work-types.create', 'work-types.update', 'work-types.delete'],
      'admin' => ['work-types.view', 'work-types.create', 'work-types.update', 'work-types.delete'],
    ];

    foreach ($roleMap as $roleSlug => $slugs) {
      $role = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
      if (!$role) {
        continue;
      }

      $this->attachPermissions((int) $role['id'], $slugs);
    }

    $legacy = $this->db->fetchOne("SELECT id FROM permissions WHERE slug = 'work-types.manage'");
    if ($legacy) {
      $roles = $this->db->fetchAll(
        'SELECT role_id FROM role_permissions WHERE permission_id = ?',
        [$legacy['id']]
      );

      foreach ($roles as $row) {
        $this->attachPermissions((int) $row['role_id'], [
          'work-types.view',
          'work-types.create',
          'work-types.update',
          'work-types.delete',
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
