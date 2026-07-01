<?php

declare(strict_types=1);

use Core\Migration\Migration;

/**
 * Progress tracking fields for project activities.
 */
class AddProjectActivityProgressFields extends Migration
{
  public function up(): void
  {
    $this->execute("
      ALTER TABLE project_activities
        ADD COLUMN status ENUM('not_started','in_progress','completed') NOT NULL DEFAULT 'not_started' AFTER progress_percent,
        ADD COLUMN actual_start_date DATE NULL AFTER status,
        ADD COLUMN actual_end_date DATE NULL AFTER actual_start_date,
        ADD COLUMN remarks TEXT NULL AFTER actual_end_date,
        ADD KEY idx_project_activities_status (status)
    ");
  }

  public function down(): void
  {
    $this->execute('
      ALTER TABLE project_activities
        DROP KEY idx_project_activities_status,
        DROP COLUMN remarks,
        DROP COLUMN actual_end_date,
        DROP COLUMN actual_start_date,
        DROP COLUMN status
    ');
  }
}
