## DISCLAIMER

This repository is for educational purposes only.

# Acme Scheduler

A modern PHP library for calculating individual and group availability using immutable time ranges.

## Features

- Immutable `TimeRange` objects
- Normalize overlapping and contiguous availability
- Intersect multiple people's schedules
- Filter by minimum meeting duration
- Fully testable and deterministic
- PHP 8.1+ with strict types

## Installation

```bash
composer require acme/scheduler
```

## Usage Example

```php
use Acme\Scheduler\PersonAvailability;
use Acme\Scheduler\TimeRange;
use Acme\Scheduler\SchedulerService;

$pa1 = new PersonAvailability([
    new TimeRange(new DateTimeImmutable('2025-02-01 09:00'), new DateTimeImmutable('2025-02-01 10:00')),
    new TimeRange(new DateTimeImmutable('2025-02-01 12:00'), new DateTimeImmutable('2025-02-01 13:00')),
]);

$pa2 = new PersonAvailability([
    new TimeRange(new DateTimeImmutable('2025-02-01 10:00'), new DateTimeImmutable('2025-02-01 11:00')),
]);

$result = SchedulerService::findGroupAvailability([$pa1, $pa2]);

foreach ($result as $slot) {
    echo $slot->start->format('H:i') . ' - ' . $slot->end->format('H:i') . PHP_EOL;
}
```

## License

MIT