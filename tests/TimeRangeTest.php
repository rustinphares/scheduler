<?php
declare(strict_types=1);

namespace Acme\Scheduler\Tests;

use PHPUnit\Framework\TestCase;
use Acme\Scheduler\TimeRange;
use DateTimeImmutable;
use InvalidArgumentException;

final class TimeRangeTest extends TestCase
{
    public function testDurationSeconds(): void
    {
        $start = new DateTimeImmutable('2025-02-01 09:00');
        $end   = new DateTimeImmutable('2025-02-01 10:00');

        $range = new TimeRange($start, $end);

        $this->assertSame(3600, $range->durationSeconds());
    }

    public function testInvalidRangeThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TimeRange(
            new DateTimeImmutable('2025-02-01 10:00'),
            new DateTimeImmutable('2025-02-01 09:00')
        );
    }

    public function testMergeAndOverlap(): void
    {
        $r1 = new TimeRange(new DateTimeImmutable('09:00'), new DateTimeImmutable('10:00'));
        $r2 = new TimeRange(new DateTimeImmutable('09:30'), new DateTimeImmutable('10:30'));

        $this->assertTrue($r1->overlaps($r2));
        $merged = $r1->mergeWith($r2);
        $this->assertSame('09:00', $merged->start->format('H:i'));
        $this->assertSame('10:30', $merged->end->format('H:i'));
    }
}
