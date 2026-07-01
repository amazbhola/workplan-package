<?php

declare(strict_types=1);

use Core\Migration\Migration;

class CreateProjectTables extends Migration
{
  public function up(): void
  {
    $this->execute("
      CREATE TABLE projects (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        uuid CHAR(36) NOT NULL,
        name VARCHAR(255) NOT NULL,
        tender_package_no VARCHAR(100) NULL,
        tender_id VARCHAR(100) NULL,
        department_id INT UNSIGNED NOT NULL,
        firm_id INT UNSIGNED NULL,
        engineer_id INT UNSIGNED NULL,
        work_type_id INT UNSIGNED NOT NULL,
        template_version_id INT UNSIGNED NOT NULL,
        project_type VARCHAR(100) NULL,
        location VARCHAR(255) NULL,
        start_date DATE NOT NULL,
        end_date DATE NULL,
        duration_days INT NULL,
        input_mode ENUM('date_range','duration') NOT NULL DEFAULT 'date_range',
        remarks TEXT NULL,
        status ENUM('draft','planned','in_progress','completed','archived') NOT NULL DEFAULT 'draft',
        critical_path_days INT NULL,
        created_by INT UNSIGNED NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at DATETIME NULL,
        UNIQUE KEY uk_projects_uuid (uuid),
        KEY idx_projects_work_type (work_type_id),
        KEY idx_projects_status (status),
        KEY idx_projects_department_id (department_id),
        KEY idx_projects_firm_id (firm_id),
        KEY idx_projects_engineer_id (engineer_id),
        KEY idx_projects_template_version_id (template_version_id),
        KEY idx_projects_created_by (created_by),
        KEY idx_projects_deleted_at (deleted_at),
        CONSTRAINT fk_projects_department_id
          FOREIGN KEY (department_id) REFERENCES departments(id)
          ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_projects_firm_id
          FOREIGN KEY (firm_id) REFERENCES firms(id)
          ON UPDATE CASCADE ON DELETE SET NULL,
        CONSTRAINT fk_projects_engineer_id
          FOREIGN KEY (engineer_id) REFERENCES engineers(id)
          ON UPDATE CASCADE ON DELETE SET NULL,
        CONSTRAINT fk_projects_work_type_id
          FOREIGN KEY (work_type_id) REFERENCES work_types(id)
          ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_projects_template_version_id
          FOREIGN KEY (template_version_id) REFERENCES activity_template_versions(id)
          ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_projects_created_by
          FOREIGN KEY (created_by) REFERENCES users(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE project_activities (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        project_id INT UNSIGNED NOT NULL,
        template_activity_id INT UNSIGNED NULL,
        name VARCHAR(200) NOT NULL,
        duration_days INT NOT NULL,
        duration_percent DECIMAL(5,2) NOT NULL,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        early_start DATE NULL,
        early_finish DATE NULL,
        late_start DATE NULL,
        late_finish DATE NULL,
        slack_days INT NOT NULL DEFAULT 0,
        is_critical TINYINT(1) NOT NULL DEFAULT 0,
        is_milestone TINYINT(1) NOT NULL DEFAULT 0,
        priority TINYINT NOT NULL DEFAULT 5,
        color VARCHAR(7) NOT NULL DEFAULT '#3498db',
        progress_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
        sort_order INT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_project_activities_project (project_id),
        KEY idx_project_activities_template_activity_id (template_activity_id),
        KEY idx_project_activities_sort_order (sort_order),
        CONSTRAINT fk_project_activities_project_id
          FOREIGN KEY (project_id) REFERENCES projects(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_project_activities_template_activity_id
          FOREIGN KEY (template_activity_id) REFERENCES activity_templates(id)
          ON UPDATE CASCADE ON DELETE SET NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $this->execute("
      CREATE TABLE project_dependencies (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        project_id INT UNSIGNED NOT NULL,
        predecessor_id INT UNSIGNED NOT NULL,
        successor_id INT UNSIGNED NOT NULL,
        dependency_type ENUM('FS','SS','FF','SF') NOT NULL DEFAULT 'FS',
        lag_days INT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_project_dependencies_project (project_id),
        KEY idx_project_dependencies_predecessor (predecessor_id),
        KEY idx_project_dependencies_successor (successor_id),
        CONSTRAINT fk_project_dependencies_project_id
          FOREIGN KEY (project_id) REFERENCES projects(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_project_dependencies_predecessor_id
          FOREIGN KEY (predecessor_id) REFERENCES project_activities(id)
          ON UPDATE CASCADE ON DELETE CASCADE,
        CONSTRAINT fk_project_dependencies_successor_id
          FOREIGN KEY (successor_id) REFERENCES project_activities(id)
          ON UPDATE CASCADE ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
  }

  public function down(): void
  {
    $this->execute('DROP TABLE IF EXISTS project_dependencies');
    $this->execute('DROP TABLE IF EXISTS project_activities');
    $this->execute('DROP TABLE IF EXISTS projects');
  }
}
