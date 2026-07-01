<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateMasterDataTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE departments (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        code VARCHAR(20) NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_departments_name (name),
        UNIQUE KEY uk_departments_code (code),
        KEY idx_departments_is_active (is_active),
        KEY idx_departments_deleted_at (deleted_at)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE firms (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        contact_person VARCHAR(150) NULL,
        phone VARCHAR(30) NULL,
        email VARCHAR(150) NULL,
        address TEXT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        KEY idx_firms_name (name),
        KEY idx_firms_is_active (is_active),
        KEY idx_firms_deleted_at (deleted_at)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE engineers (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        designation VARCHAR(100) NULL,
        department_id INT UNSIGNED NOT NULL,
        phone VARCHAR(30) NULL,
        email VARCHAR(150) NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        KEY idx_engineers_department_id (department_id),
        KEY idx_engineers_is_active (is_active),
        KEY idx_engineers_deleted_at (deleted_at),
        CONSTRAINT fk_engineers_department_id
          FOREIGN KEY (department_id) REFERENCES departments(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE work_type_categories (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_work_type_categories_slug (slug),
        KEY idx_work_type_categories_sort_order (sort_order)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS engineers');
    $this->execute('DROP TABLE IF EXISTS firms');
    $this->execute('DROP TABLE IF EXISTS departments');
    $this->execute('DROP TABLE IF EXISTS work_type_categories');
  }
}
