<?php
declare(strict_types=1);

namespace Acme\Scheduler;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

final class TimeRange
{
    public function __construct(
        public readonly DateTimeImmutable $start,
        public readonly DateTimeImmutable $end,
    ) {
        if ($end <= $start) {
            throw new InvalidArgumentException('End must be after start');
        }
    }

    public static function fromDateTimes(DateTimeInterface $start, DateTimeInterface $end): self
    {
        $s = $start instanceof DateTimeImmutable ? $start : DateTimeImmutable::createFromInterface($start);
        $e = $end instanceof DateTimeImmutable ? $end : DateTimeImmutable::createFromInterface($end);
        return new self($s, $e);
    }

    public function durationSeconds(): int
    {
        return $this->end->getTimestamp() - $this->start->getTimestamp();
    }

    public function overlaps(self $other): bool
    {
        return $this->start < $other->end && $other->start < $this->end;
    }

    public function contiguous(self $other): bool
    {
        return $this->end == $other->start || $other->end == $this->start;
    }

    public function mergeWith(self $other): self
    {
        if (!$this->overlaps($other) && !$this->contiguous($other)) {
            throw new InvalidArgumentException('Ranges are neither overlapping nor contiguous');
        }

        $start = $this->start < $other->start ? $this->start : $other->start;
        $end = $this->end > $other->end ? $this->end : $other->end;

        return new self($start, $end);
    }

    public function intersection(self $other): ?self
    {
        $start = $this->start > $other->start ? $this->start : $other->start;
        $end = $this->end < $other->end ? $this->end : $other->end;

        if ($end <= $start) {
            return null;
        }

        return new self($start, $end);
    }

    public function toArray(string $format = DateTimeInterface::ATOM): array
    {
        return [
            'start' => $this->start->format($format),
            'end' => $this->end->format($format),
        ];
    }
}
