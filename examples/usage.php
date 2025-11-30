<?php
declare(strict_types=1);

namespace Acme\Scheduler\Examples;

require_once __DIR__ . '/../vendor/autoload.php';

use Acme\Scheduler\PersonAvailability;
use Acme\Scheduler\TimeRange;
use Acme\Scheduler\SchedulerService;
use DateTimeZone;

/**
 * Example usage
 */

$day = '2025-02-01';
$tz = new DateTimeZone('UTC');

$pa1 = new PersonAvailability([
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 09:00:00", $tz), new \DateTimeImmutable("$day 10:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 12:00:00", $tz), new \DateTimeImmutable("$day 13:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 00:00:00", $tz), new \DateTimeImmutable("$day 08:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 18:00:00", $tz), new \DateTimeImmutable("$day 23:59:59", $tz)),
]);

$pa2 = new PersonAvailability([
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 09:00:00", $tz), new \DateTimeImmutable("$day 10:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 12:00:00", $tz), new \DateTimeImmutable("$day 13:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 10:00:00", $tz), new \DateTimeImmutable("$day 10:30:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 13:00:00", $tz), new \DateTimeImmutable("$day 13:30:00", $tz)),
]);

$pa3 = new PersonAvailability([
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 09:00:00", $tz), new \DateTimeImmutable("$day 10:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 12:00:00", $tz), new \DateTimeImmutable("$day 12:30:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 13:00:00", $tz), new \DateTimeImmutable("$day 14:00:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 18:00:00", $tz), new \DateTimeImmutable("$day 23:59:59", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 00:00:00", $tz), new \DateTimeImmutable("$day 05:30:00", $tz)),
    TimeRange::fromDateTimes(new \DateTimeImmutable("$day 08:00:00", $tz), new \DateTimeImmutable("$day 10:59:00", $tz)),
]);

$group = [$pa1, $pa2, $pa3];

$minDuration = new \DateInterval('PT30M');

$result = SchedulerService::findGroupAvailability($group, $minDuration);

echo "Common availability (min 30 minutes):\n";
foreach ($result as $slot) {
    echo $slot->start->format('H:i') . ' - ' . $slot->end->format('H:i') . PHP_EOL;
}

$raw = array_map(fn($r) => $r->toArray('H:i'), $result);
print_r($raw);
