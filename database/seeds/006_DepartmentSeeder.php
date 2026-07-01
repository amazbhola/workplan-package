<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class DepartmentSeeder extends Seeder
{
  public function run(): void
  {
    $departments = [
      ['name' => 'Roads & Highways', 'code' => 'RHW'],
      ['name' => 'Buildings & Structures', 'code' => 'BAS'],
      ['name' => 'Water Supply & Drainage', 'code' => 'WSD'],
      ['name' => 'Electrical & Mechanical', 'code' => 'EME'],
    ];

    foreach ($departments as $department) {
      $exists = $this->db->fetchOne('SELECT id FROM departments WHERE code = ?', [$department['code']]);
      if (!$exists) {
        $this->db->insert('departments', array_merge($department, [
          'is_active' => 1,
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
