<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateAuthTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE roles (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        slug VARCHAR(50) NOT NULL,
        description VARCHAR(255) NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_roles_name (name),
        UNIQUE KEY uk_roles_slug (slug),
        KEY idx_roles_deleted_at (deleted_at)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE permissions (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        group_name VARCHAR(50) NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uk_permissions_name (name),
        UNIQUE KEY uk_permissions_slug (slug),
        KEY idx_permissions_group_name (group_name)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE role_permissions (
        role_id INT UNSIGNED NOT NULL,
        permission_id INT UNSIGNED NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (role_id, permission_id),
        KEY idx_role_permissions_permission_id (permission_id),
        CONSTRAINT fk_role_permissions_role_id
          FOREIGN KEY (role_id) REFERENCES roles(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_role_permissions_permission_id
          FOREIGN KEY (permission_id) REFERENCES permissions(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(150) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role_id INT UNSIGNED NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        last_login_at DATETIME NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_users_email (email),
        KEY idx_users_role_id (role_id),
        KEY idx_users_is_active (is_active),
        KEY idx_users_deleted_at (deleted_at),
        CONSTRAINT fk_users_role_id
          FOREIGN KEY (role_id) REFERENCES roles(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS users');
    $this->execute('DROP TABLE IF EXISTS role_permissions');
    $this->execute('DROP TABLE IF EXISTS permissions');
    $this->execute('DROP TABLE IF EXISTS roles');
  }
}
