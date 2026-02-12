<?php

declare(strict_types=1);

namespace ValueObject;

use DateTimeImmutable;

/**
 * Value Object representing a time range with start and end times
 */
final class DateTimeRange
{
    private DateTimeImmutable $startTime;
    private DateTimeImmutable $endTime;

    private function __construct(DateTimeImmutable $startTime, DateTimeImmutable $endTime)
    {
        $this->startTime = $startTime;
        $this->endTime = $endTime;
    }

    /**
     * Creates a DateTimeRange from a start time and duration in minutes
     *
     * @param DateTimeImmutable $startTime The start time
     * @param int $durationMinutes Duration in minutes
     * @return self
     */
    public static function fromStartAndDuration(DateTimeImmutable $startTime, int $durationMinutes): self
    {
        $endTime = $startTime->modify("+{$durationMinutes} minutes");

        return new self($startTime, $endTime);
    }

    public function getStartTime(): DateTimeImmutable
    {
        return $this->startTime;
    }

    public function getEndTime(): DateTimeImmutable
    {
        return $this->endTime;
    }

    /**
     * Returns the duration in minutes
     */
    public function getDurationInMinutes(): int
    {
        $diff = $this->endTime->getTimestamp() - $this->startTime->getTimestamp();
        return (int) ($diff / 60);
    }
}