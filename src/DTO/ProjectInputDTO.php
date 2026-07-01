<?php

declare(strict_types=1);

namespace WorkPlanner\DTO;

use WorkPlanner\Template\TemplateCollection;
use WorkPlanner\Calendar\WorkingCalendar;

/**
 * Project input for {@see WorkPlanner::generate()}.
 */
class ProjectInputDTO
{
    public function __construct(
        public readonly int $workTypeId,
        public readonly TemplateCollection $template,
        public readonly \DateTimeInterface $startDate,
        public readonly WorkingCalendar $calendar,
        public readonly ?\DateTimeInterface $endDate = null,
        public readonly ?int $durationDays = null,
    ) {}
}
