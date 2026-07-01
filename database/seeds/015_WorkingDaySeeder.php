<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class WorkingDaySeeder extends Seeder
{
  public function run(): void
  {
    $days = [
      ['weekday' => 0, 'name' => 'Sunday', 'is_working' => 0],
      ['weekday' => 1, 'name' => 'Monday', 'is_working' => 1],
      ['weekday' => 2, 'name' => 'Tuesday', 'is_working' => 1],
      ['weekday' => 3, 'name' => 'Wednesday', 'is_working' => 1],
      ['weekday' => 4, 'name' => 'Thursday', 'is_working' => 1],
      ['weekday' => 5, 'name' => 'Friday', 'is_working' => 1],
      ['weekday' => 6, 'name' => 'Saturday', 'is_working' => 0],
    ];

    foreach ($days as $day) {
      $exists = $this->db->fetchOne('SELECT id FROM working_days WHERE weekday = ?', [$day['weekday']]);
      if (!$exists) {
        $this->db->insert('working_days', array_merge($day, [
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
