<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateSupportingTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE holidays (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        date DATE NOT NULL,
        name VARCHAR(150) NOT NULL,
        is_recurring TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_holidays_date (date),
        KEY idx_holidays_is_recurring (is_recurring)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE reports (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        project_id INT UNSIGNED NOT NULL,
        type ENUM('pdf','excel','summary') NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        generated_by INT UNSIGNED NOT NULL,
        generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_reports_project_id (project_id),
        KEY idx_reports_generated_by (generated_by),
        KEY idx_reports_type (type),
        CONSTRAINT fk_reports_project_id
          FOREIGN KEY (project_id) REFERENCES projects(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_reports_generated_by
          FOREIGN KEY (generated_by) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE settings (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `key` VARCHAR(100) NOT NULL,
        value TEXT NOT NULL,
        `group` VARCHAR(50) NOT NULL DEFAULT 'general',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_settings_key (`key`),
        KEY idx_settings_group (`group`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE activity_logs (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NULL,
        action VARCHAR(100) NOT NULL,
        entity_type VARCHAR(50) NOT NULL,
        entity_id INT UNSIGNED NOT NULL,
        old_values JSON NULL,
        new_values JSON NULL,
        ip_address VARCHAR(45) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_activity_logs_user_id (user_id),
        KEY idx_activity_logs_entity (entity_type, entity_id),
        KEY idx_activity_logs_action (action),
        KEY idx_activity_logs_created_at (created_at),
        CONSTRAINT fk_activity_logs_user_id
          FOREIGN KEY (user_id) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE SET NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS activity_logs');
    $this->execute('DROP TABLE IF EXISTS settings');
    $this->execute('DROP TABLE IF EXISTS reports');
    $this->execute('DROP TABLE IF EXISTS holidays');
  }
}
