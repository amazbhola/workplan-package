<?php

declare(strict_types=1);

use Core\Migration\Migration;

/**
 * Point project_activities.template_activity_id at builder template_fields.
 */
class ProjectActivitiesTemplateFieldFk extends Migration
{
  public function up(): void
  {
    $this->execute('ALTER TABLE project_activities DROP FOREIGN KEY fk_project_activities_template_activity_id');

    $this->execute('
      ALTER TABLE project_activities
        ADD CONSTRAINT fk_project_activities_template_field_id
          FOREIGN KEY (template_activity_id) REFERENCES template_fields(id)
          ON UPDATE CASCADE ON DELETE SET NULL
    ');
  }

  public function down(): void
  {
    $this->execute('ALTER TABLE project_activities DROP FOREIGN KEY fk_project_activities_template_field_id');

    $this->execute('
      ALTER TABLE project_activities
        ADD CONSTRAINT fk_project_activities_template_activity_id
          FOREIGN KEY (template_activity_id) REFERENCES activity_templates(id)
          ON UPDATE CASCADE ON DELETE SET NULL
    ');
  }
}
