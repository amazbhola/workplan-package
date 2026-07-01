<?php

declare(strict_types=1);

namespace WorkPlanner\Calendar;

class WorkingCalendar
{
    private array $holidays = [];

    public function __construct(
        private array $workingDays = [1, 2, 3, 4, 5], // Monday to Friday
    ) {}

    public function addHoliday(\DateTimeInterface $date): self
    {
        $key = $date->format('Y-m-d');
        $this->holidays[$key] = true;
        return $this;
    }

    public function isWorkingDay(\DateTimeInterface $date): bool
    {
        $dayOfWeek = (int)$date->format('N'); // 1 = Monday, 7 = Sunday
        $key = $date->format('Y-m-d');

        if (isset($this->holidays[$key])) {
            return false;
        }

        return in_array($dayOfWeek, $this->workingDays, true);
    }

    public function addWorkingDays(\DateTimeInterface $startDate, int $days): \DateTimeInterface
    {
        $date = \DateTime::createFromInterface($startDate);
        $count = 0;

        if ($days > 0) {
            while ($count < $days) {
                $date = $date->modify('+1 day');
                if ($this->isWorkingDay($date)) {
                    $count++;
                }
            }
        } elseif ($days < 0) {
            while ($count > $days) {
                $date = $date->modify('-1 day');
                if ($this->isWorkingDay($date)) {
                    $count--;
                }
            }
        }

        return $date;
    }

    public function workingDaysBetween(\DateTimeInterface $start, \DateTimeInterface $end): int
    {
        $count = 0;
        $cursor = \DateTime::createFromInterface($start);
        $end = \DateTime::createFromInterface($end);

        if ($cursor > $end) {
            [$cursor, $end] = [$end, $cursor];
        }

        while ($cursor <= $end) {
            if ($this->isWorkingDay($cursor)) {
                $count++;
            }
            $cursor = $cursor->modify('+1 day');
        }

        return $count;
    }
}
