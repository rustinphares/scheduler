<?php
declare(strict_types=1);

namespace Acme\Scheduler;

use InvalidArgumentException;

final class PersonAvailability
{
    public function __construct(public readonly array $ranges = [])
    {
        foreach ($ranges as $r) {
            if (!$r instanceof TimeRange) {
                throw new InvalidArgumentException('Ranges must be TimeRange instances');
            }
        }
    }

    public function normalize(): self
    {
        return new self(SchedulerService::normalizeRanges($this->ranges));
    }
}
