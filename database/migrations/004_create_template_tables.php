<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateTemplateTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE activity_template_versions (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        work_type_id INT UNSIGNED NOT NULL,
        version INT NOT NULL,
        is_published TINYINT(1) NOT NULL DEFAULT 0,
        created_by INT UNSIGNED NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_template_versions_work_type_version (work_type_id, version),
        KEY idx_template_versions_work_type_id (work_type_id),
        KEY idx_template_versions_is_published (is_published),
        KEY idx_template_versions_created_by (created_by),
        CONSTRAINT fk_template_versions_work_type_id
          FOREIGN KEY (work_type_id) REFERENCES work_types(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_template_versions_created_by
          FOREIGN KEY (created_by) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE SET NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE activity_templates (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        version_id INT UNSIGNED NOT NULL,
        name VARCHAR(200) NOT NULL,
        duration_percent DECIMAL(5,2) NOT NULL,
        priority TINYINT NOT NULL DEFAULT 5,
        is_milestone TINYINT(1) NOT NULL DEFAULT 0,
        color VARCHAR(7) NOT NULL DEFAULT '#3498db',
        sort_order INT NOT NULL,
        description TEXT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_activity_templates_version (version_id),
        KEY idx_activity_templates_sort_order (sort_order),
        CONSTRAINT fk_activity_templates_version_id
          FOREIGN KEY (version_id) REFERENCES activity_template_versions(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE template_dependencies (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        version_id INT UNSIGNED NOT NULL,
        predecessor_template_id INT UNSIGNED NOT NULL,
        successor_template_id INT UNSIGNED NOT NULL,
        dependency_type ENUM('FS','SS','FF','SF') NOT NULL DEFAULT 'FS',
        lag_days INT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_template_deps_version (version_id),
        KEY idx_template_deps_predecessor (predecessor_template_id),
        KEY idx_template_deps_successor (successor_template_id),
        CONSTRAINT fk_template_deps_version_id
          FOREIGN KEY (version_id) REFERENCES activity_template_versions(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_template_deps_predecessor_id
          FOREIGN KEY (predecessor_template_id) REFERENCES activity_templates(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_template_deps_successor_id
          FOREIGN KEY (successor_template_id) REFERENCES activity_templates(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS template_dependencies');
    $this->execute('DROP TABLE IF EXISTS activity_templates');
    $this->execute('DROP TABLE IF EXISTS activity_template_versions');
  }
}
