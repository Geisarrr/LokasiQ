<?php

namespace App\Services\Shared;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class WorkingHoursCalculator
{
    /**
     * Add operational working hours (Mon-Fri 09:00-17:00 WIB, skipping weekends & holidays)
     * and return the resulting UTC timestamp.
     */
    public function addWorkingHours(CarbonInterface $start, int $workingHours): CarbonImmutable
    {
        $timezone = (string) config('lokasiq.timezone', 'Asia/Jakarta');
        $sla = config('lokasiq.sla', []);

        /** @var array<int, int> $workingDays */
        $workingDays = $sla['working_days'] ?? [1, 2, 3, 4, 5];
        $workdayStart = (string) ($sla['workday_start'] ?? '09:00');
        $workdayEnd = (string) ($sla['workday_end'] ?? '17:00');
        /** @var array<int, string> $holidays */
        $holidays = $sla['holidays'] ?? [];

        [$startHour, $startMinute] = array_map('intval', explode(':', $workdayStart));
        [$endHour, $endMinute] = array_map('intval', explode(':', $workdayEnd));

        $cursor = CarbonImmutable::instance($start)->setTimezone($timezone);
        $remainingSeconds = max(0, $workingHours * 3600);

        $cursor = $this->advanceToWorkingMoment($cursor, $workingDays, $holidays, $startHour, $startMinute, $endHour, $endMinute);

        while ($remainingSeconds > 0) {
            $dayEnd = $cursor->setTime($endHour, $endMinute, 0);
            $availableSeconds = (int) $cursor->diffInSeconds($dayEnd, false);

            if ($availableSeconds <= 0) {
                $cursor = $this->advanceToWorkingMoment(
                    $cursor->addDay()->setTime($startHour, $startMinute, 0),
                    $workingDays,
                    $holidays,
                    $startHour,
                    $startMinute,
                    $endHour,
                    $endMinute,
                );

                continue;
            }

            if ($remainingSeconds <= $availableSeconds) {
                $cursor = $cursor->addSeconds($remainingSeconds);
                $remainingSeconds = 0;
            } else {
                $remainingSeconds -= $availableSeconds;
                $cursor = $this->advanceToWorkingMoment(
                    $cursor->addDay()->setTime($startHour, $startMinute, 0),
                    $workingDays,
                    $holidays,
                    $startHour,
                    $startMinute,
                    $endHour,
                    $endMinute,
                );
            }
        }

        return $cursor->utc();
    }

    /**
     * @param  array<int, int>  $workingDays
     * @param  array<int, string>  $holidays
     */
    private function advanceToWorkingMoment(
        CarbonImmutable $cursor,
        array $workingDays,
        array $holidays,
        int $startHour,
        int $startMinute,
        int $endHour,
        int $endMinute,
    ): CarbonImmutable {
        while (true) {
            $isWorkingDay = in_array($cursor->dayOfWeekIso, $workingDays, true)
                && ! in_array($cursor->format('Y-m-d'), $holidays, true);

            if (! $isWorkingDay) {
                $cursor = $cursor->addDay()->setTime($startHour, $startMinute, 0);

                continue;
            }

            $dayStart = $cursor->setTime($startHour, $startMinute, 0);
            $dayEnd = $cursor->setTime($endHour, $endMinute, 0);

            if ($cursor->lt($dayStart)) {
                return $dayStart;
            }

            if ($cursor->gte($dayEnd)) {
                $cursor = $cursor->addDay()->setTime($startHour, $startMinute, 0);

                continue;
            }

            return $cursor;
        }
    }
}
