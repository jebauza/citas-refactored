<?php

declare(strict_types=1);

namespace Model;

use DateTimeImmutable;
use Exception\InvalidAppointmentException;
use ValueObject\DateTimeRange;

final class Appointment
{
    private ?int $id;
    private int $patientId;
    private int $dentistId;
    private DateTimeRange $dateTimeRange;
    private string $reason;

    public function __construct(
        int $patientId,
        int $dentistId,
        DateTimeRange $dateTimeRange,
        string $reason
    ) {
        $this->validateIds($patientId, $dentistId);
        $this->validateReason($reason);

        $this->id = null;
        $this->patientId = $patientId;
        $this->dentistId = $dentistId;
        $this->dateTimeRange = $dateTimeRange;
        $this->reason = trim($reason);
    }

    public function assignId(int $id): void
    {
        if ($this->id !== null) {
            throw new InvalidAppointmentException('The appointment already has an ID assigned');
        }

        if ($id <= 0) {
            throw new InvalidAppointmentException('The ID must be greater than zero');
        }

        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatientId(): int
    {
        return $this->patientId;
    }

    public function getDentistId(): int
    {
        return $this->dentistId;
    }

    public function getStartTime(): DateTimeImmutable
    {
        return $this->dateTimeRange->getStartTime();
    }

    public function getEndTime(): DateTimeImmutable
    {
        return $this->dateTimeRange->getEndTime();
    }

    public function getDateTimeRange(): DateTimeRange
    {
        return $this->dateTimeRange;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    private function validateIds(int $patientId, int $dentistId): void
    {
        if ($patientId <= 0) {
            throw new InvalidAppointmentException('The patient ID must be greater than zero');
        }

        if ($dentistId <= 0) {
            throw new InvalidAppointmentException('The dentist ID must be greater than zero');
        }
    }


    private function validateReason(string $reason): void
    {
        $cleanReason = trim($reason);

        if (empty($cleanReason)) {
            throw new InvalidAppointmentException('The reason cannot be empty');
        }

        if (strlen($cleanReason) > 500) {
            throw new InvalidAppointmentException('The reason cannot exceed 500 characters');
        }
    }
}