<?php
declare(strict_types=1);

namespace Acme\Scheduler\Tests;

use PHPUnit\Framework\TestCase;
use Acme\Scheduler\PersonAvailability;
use Acme\Scheduler\TimeRange;
use DateTimeImmutable;
use InvalidArgumentException;

final class PersonAvailabilityTest extends TestCase
{
    public function testConstructorAcceptsTimeRanges(): void
    {
        $ranges = [
            new TimeRange(new DateTimeImmutable('09:00'), new DateTimeImmutable('10:00'))
        ];

        $pa = new PersonAvailability($ranges);
        $this->assertCount(1, $pa->ranges);
    }

    public function testConstructorRejectsInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PersonAvailability(['invalid']);
    }

    public function testNormalizeMergesRanges(): void
    {
        $r1 = new TimeRange(new DateTimeImmutable('09:00'), new DateTimeImmutable('10:00'));
        $r2 = new TimeRange(new DateTimeImmutable('09:30'), new DateTimeImmutable('11:00'));

        $pa = new PersonAvailability([$r1, $r2]);
        $normalized = $pa->normalize();

        $this->assertCount(1, $normalized->ranges);
        $this->assertSame('09:00', $normalized->ranges[0]->start->format('H:i'));
        $this->assertSame('11:00', $normalized->ranges[0]->end->format('H:i'));
    }
}
