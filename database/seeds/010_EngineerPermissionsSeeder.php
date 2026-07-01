<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

/**
 * Adds granular engineer permissions for existing installations.
 */
class EngineerPermissionsSeeder extends Seeder
{
  public function run(): void
  {
    $permissions = [
      ['name' => 'View Engineers', 'slug' => 'engineers.view', 'group_name' => 'engineers'],
      ['name' => 'Create Engineers', 'slug' => 'engineers.create', 'group_name' => 'engineers'],
      ['name' => 'Update Engineers', 'slug' => 'engineers.update', 'group_name' => 'engineers'],
      ['name' => 'Delete Engineers', 'slug' => 'engineers.delete', 'group_name' => 'engineers'],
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
      'super-admin' => ['engineers.view', 'engineers.create', 'engineers.update', 'engineers.delete'],
      'admin' => ['engineers.view', 'engineers.create', 'engineers.update', 'engineers.delete'],
    ];

    foreach ($roleMap as $roleSlug => $slugs) {
      $role = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$roleSlug]);
      if (!$role) {
        continue;
      }

      $this->attachPermissions((int) $role['id'], $slugs);
    }

    $legacy = $this->db->fetchOne("SELECT id FROM permissions WHERE slug = 'engineers.manage'");
    if ($legacy) {
      $roles = $this->db->fetchAll(
        'SELECT role_id FROM role_permissions WHERE permission_id = ?',
        [$legacy['id']]
      );

      foreach ($roles as $row) {
        $this->attachPermissions((int) $row['role_id'], [
          'engineers.view',
          'engineers.create',
          'engineers.update',
          'engineers.delete',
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
