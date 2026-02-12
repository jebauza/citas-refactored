<?php

declare(strict_types=1);

namespace Helper;

use DateTimeImmutable;
use Exception\InvalidAppointmentException;

final class DateTimeHelper
{
    public function parseDateTime(string $date, string $time): DateTimeImmutable
    {
        $dateTime = trim($date) . ' ' . trim($time);

        $timestamp = strtotime($dateTime);

        if ($timestamp === false) {
            throw new InvalidAppointmentException('Invalid date/time format');
        }

        return DateTimeImmutable::createFromFormat('U', (string) $timestamp);
    }
}