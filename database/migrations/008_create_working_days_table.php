<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateWorkingDaysTable extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE working_days (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        weekday TINYINT UNSIGNED NOT NULL,
        name VARCHAR(50) NOT NULL,
        is_working TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_working_days_weekday (weekday),
        KEY idx_working_days_is_working (is_working)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS working_days');
  }
}
