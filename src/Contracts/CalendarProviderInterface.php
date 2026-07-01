<?php

declare(strict_types=1);

namespace WorkPlanner\Contracts;

use WorkPlanner\Calendar\WorkingCalendar;

interface CalendarProviderInterface
{
    public function getCalendar(): WorkingCalendar;
}
