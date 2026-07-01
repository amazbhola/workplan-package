<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class RoleSeeder extends Seeder
{
  public function run(): void
  {
    $roles = [
      ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Full system access'],
      ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Administrative access'],
      ['name' => 'Planner', 'slug' => 'planner', 'description' => 'Project planning access'],
      ['name' => 'Viewer', 'slug' => 'viewer', 'description' => 'Read-only access'],
    ];

    foreach ($roles as $role) {
      $exists = $this->db->fetchOne('SELECT id FROM roles WHERE slug = ?', [$role['slug']]);
      if (!$exists) {
        $this->db->insert('roles', array_merge($role, [
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
