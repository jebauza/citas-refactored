<?php

declare(strict_types=1);

namespace Service;

use Helper\DateTimeHelper;
use Model\Appointment;
use ValueObject\DateTimeRange;
use Repository\AppointmentRepository;

final class AppointmentService
{
    private const DEFAULT_DURATION = 30;

    private AppointmentRepository $repository;
    private DateTimeHelper $dateTimeHelper;

    public function __construct(AppointmentRepository $repository, DateTimeHelper $dateTimeHelper)
    {
        $this->repository = $repository;
        $this->dateTimeHelper = $dateTimeHelper;
    }

    public function createAppointment(
        int $patientId,
        int $dentistId,
        string $date,
        string $time,
        int $durationMinutes,
        string $reason
    ): int {
        $startTime = $this->dateTimeHelper->parseDateTime($date, $time);
        $duration = $durationMinutes > 0 ? $durationMinutes : self::DEFAULT_DURATION;

        $dateTimeRange = DateTimeRange::fromStartAndDuration($startTime, $duration);

        $appointment = new Appointment(
            patientId: $patientId,
            dentistId: $dentistId,
            dateTimeRange: $dateTimeRange,
            reason: $reason
        );

        $this->repository->save($appointment);

        return $appointment->getId();
    }
}