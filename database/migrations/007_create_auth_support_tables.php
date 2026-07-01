<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateAuthSupportTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE remember_tokens (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        token_hash VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uk_remember_tokens_token_hash (token_hash),
        KEY idx_remember_tokens_user_id (user_id),
        KEY idx_remember_tokens_expires_at (expires_at),
        CONSTRAINT fk_remember_tokens_user_id
          FOREIGN KEY (user_id) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE login_attempts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(150) NOT NULL,
        ip_address VARCHAR(45) NOT NULL,
        attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_login_attempts_email_ip (email, ip_address),
        KEY idx_login_attempts_attempted_at (attempted_at)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS login_attempts');
    $this->execute('DROP TABLE IF EXISTS remember_tokens');
  }
}
