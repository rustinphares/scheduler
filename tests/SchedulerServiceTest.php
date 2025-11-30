<?php
declare(strict_types=1);

namespace Acme\Scheduler\Tests;

use PHPUnit\Framework\TestCase;
use Acme\Scheduler\SchedulerService;
use Acme\Scheduler\PersonAvailability;
use Acme\Scheduler\TimeRange;
use DateTimeImmutable;
use DateInterval;

final class SchedulerServiceTest extends TestCase
{
    public function testFindGroupAvailability(): void
    {
        $tz = new \DateTimeZone('UTC');
        $day = '2025-02-01';

        $pa1 = new PersonAvailability([
            new TimeRange(new DateTimeImmutable("$day 09:00", $tz), new DateTimeImmutable("$day 12:00", $tz)),
        ]);

        $pa2 = new PersonAvailability([
            new TimeRange(new DateTimeImmutable("$day 10:00", $tz), new DateTimeImmutable("$day 11:00", $tz)),
        ]);

        $group = [$pa1, $pa2];

        $result = SchedulerService::findGroupAvailability($group);

        $this->assertCount(1, $result);
        $this->assertSame('10:00', $result[0]->start->format('H:i'));
        $this->assertSame('11:00', $result[0]->end->format('H:i'));
    }

    public function testFindGroupAvailabilityWithMinimumDuration(): void
    {
        $tz = new \DateTimeZone('UTC');
        $day = '2025-02-01';

        $pa1 = new PersonAvailability([
            new TimeRange(new DateTimeImmutable("$day 09:00", $tz), new DateTimeImmutable("$day 09:15", $tz)),
        ]);

        $pa2 = new PersonAvailability([
            new TimeRange(new DateTimeImmutable("$day 09:10", $tz), new DateTimeImmutable("$day 09:20", $tz)),
        ]);

        $group = [$pa1, $pa2];

        $result = SchedulerService::findGroupAvailability($group, new DateInterval('PT10M'));

        // Overlap is 09:10 - 09:15 => 5 min < 10 min, so should filter out
        $this->assertCount(0, $result);
    }
}
