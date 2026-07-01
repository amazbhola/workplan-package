<?php

declare(strict_types=1);

use Core\Migration\Migration;

class AddTemplateFieldTypes extends Migration
{
  public function up(): void
  {
    $this->execute("
      ALTER TABLE template_fields
        ADD COLUMN field_type VARCHAR(20) NOT NULL DEFAULT 'text' AFTER field_key,
        ADD COLUMN field_options JSON NULL AFTER field_type,
        ADD COLUMN is_required TINYINT(1) NOT NULL DEFAULT 0 AFTER field_options,
        ADD KEY idx_template_fields_field_type (field_type)
    ");
  }

  public function down(): void
  {
    $this->execute('
      ALTER TABLE template_fields
        DROP KEY idx_template_fields_field_type,
        DROP COLUMN is_required,
        DROP COLUMN field_options,
        DROP COLUMN field_type
    ');
  }
}
