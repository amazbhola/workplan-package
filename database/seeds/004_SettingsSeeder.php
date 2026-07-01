<?php

declare(strict_types=1);

use Core\Seeder\Seeder;

class SettingsSeeder extends Seeder
{
  public function run(): void
  {
    $settings = [
      ['key' => 'company_name', 'value' => 'Work Planner Construction', 'group' => 'general'],
      ['key' => 'company_address', 'value' => '', 'group' => 'general'],
      ['key' => 'ui.theme', 'value' => 'system', 'group' => 'ui'],
      ['key' => 'calendar.working_days', 'value' => json_encode([1, 2, 3, 4, 5]), 'group' => 'calendar'],
      ['key' => 'calendar.default_duration_days', 'value' => '180', 'group' => 'calendar'],
      ['key' => 'export.company_logo', 'value' => '', 'group' => 'export'],
    ];

    foreach ($settings as $setting) {
      $exists = $this->db->fetchOne('SELECT id FROM settings WHERE `key` = ?', [$setting['key']]);
      if (!$exists) {
        $this->db->insert('settings', array_merge($setting, [
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s'),
        ]));
      }
    }
  }
}
