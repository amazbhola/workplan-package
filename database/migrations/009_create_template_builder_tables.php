<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateTemplateBuilderTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE templates (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        work_type_id INT UNSIGNED NOT NULL,
        name VARCHAR(200) NOT NULL,
        slug VARCHAR(150) NOT NULL,
        description TEXT NULL,
        version INT UNSIGNED NOT NULL DEFAULT 1,
        is_published TINYINT(1) NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_by INT UNSIGNED NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_templates_work_type_slug (work_type_id, slug),
        KEY idx_templates_work_type_id (work_type_id),
        KEY idx_templates_is_published (is_published),
        KEY idx_templates_is_active (is_active),
        KEY idx_templates_deleted_at (deleted_at),
        KEY idx_templates_created_by (created_by),
        CONSTRAINT fk_templates_work_type_id
          FOREIGN KEY (work_type_id) REFERENCES work_types(id)
          ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_templates_created_by
          FOREIGN KEY (created_by) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE SET NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE template_fields (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        template_id INT UNSIGNED NOT NULL,
        name VARCHAR(200) NOT NULL,
        field_key VARCHAR(100) NOT NULL,
        duration_percent DECIMAL(5,2) NOT NULL DEFAULT 0.00,
        priority TINYINT UNSIGNED NOT NULL DEFAULT 5,
        is_milestone TINYINT(1) NOT NULL DEFAULT 0,
        color VARCHAR(7) NOT NULL DEFAULT '#3498db',
        sort_order INT NOT NULL,
        description TEXT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_template_fields_template_key (template_id, field_key),
        UNIQUE KEY uk_template_fields_template_sort (template_id, sort_order),
        KEY idx_template_fields_template_id (template_id),
        KEY idx_template_fields_sort_order (sort_order),
        CONSTRAINT fk_template_fields_template_id
          FOREIGN KEY (template_id) REFERENCES templates(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS template_fields');
    $this->execute('DROP TABLE IF EXISTS templates');
  }
}
