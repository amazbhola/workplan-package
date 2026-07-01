<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateWorkTypesTable extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE work_types (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        category_id INT UNSIGNED NOT NULL,
        name VARCHAR(150) NOT NULL,
        slug VARCHAR(150) NOT NULL,
        description TEXT NULL,
        default_duration_days INT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        current_version INT NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_work_types_slug (slug),
        KEY idx_work_types_category_id (category_id),
        KEY idx_work_types_is_active (is_active),
        KEY idx_work_types_deleted_at (deleted_at),
        CONSTRAINT fk_work_types_category_id
          FOREIGN KEY (category_id) REFERENCES work_type_categories(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS work_types');
  }
}
