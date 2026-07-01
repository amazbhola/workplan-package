<?php

declare(strict_types=1);

use Core\Migration\Migration;

/**
 * Point projects at builder templates and relax department for MVP create form.
 */
class ProjectsBuilderTemplateFk extends Migration
{
  public function up(): void
  {
    $this->execute('ALTER TABLE projects DROP FOREIGN KEY fk_projects_template_version_id');

    $this->execute('
      ALTER TABLE projects
        CHANGE COLUMN template_version_id template_id INT UNSIGNED NOT NULL,
        MODIFY COLUMN department_id INT UNSIGNED NULL
    ');

    $this->execute('
      ALTER TABLE projects
        ADD CONSTRAINT fk_projects_template_id
          FOREIGN KEY (template_id) REFERENCES templates(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
    ');

    $this->execute('
      ALTER TABLE projects
        DROP INDEX idx_projects_template_version_id,
        ADD KEY idx_projects_template_id (template_id)
    ');
  }

  public function down(): void
  {
    $this->execute('ALTER TABLE projects DROP FOREIGN KEY fk_projects_template_id');

    $this->execute('
      ALTER TABLE projects
        DROP INDEX idx_projects_template_id,
        CHANGE COLUMN template_id template_version_id INT UNSIGNED NOT NULL,
        MODIFY COLUMN department_id INT UNSIGNED NOT NULL
    ');

    $this->execute('
      ALTER TABLE projects
        ADD KEY idx_projects_template_version_id (template_version_id),
        ADD CONSTRAINT fk_projects_template_version_id
          FOREIGN KEY (template_version_id) REFERENCES activity_template_versions(id)
          ON UPDATE CASCADE ON DELETE RESTRICT
    ');
  }
}
