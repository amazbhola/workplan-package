<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class WorkTypeCategorySeeder extends Seeder
{
  public function run(): void
  {
    $categories = [
      ['name' => 'Road', 'slug' => 'road', 'sort_order' => 1],
      ['name' => 'Building', 'slug' => 'building', 'sort_order' => 2],
      ['name' => 'Water', 'slug' => 'water', 'sort_order' => 3],
      ['name' => 'Bridge', 'slug' => 'bridge', 'sort_order' => 4],
    ];

    foreach ($categories as $category) {
      $exists = $this->db->fetchOne('SELECT id FROM work_type_categories WHERE slug = ?', [$category['slug']]);
      if (!$exists) {
        $this->db->insert('work_type_categories', array_merge($category, [
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
