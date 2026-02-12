<?php

declare(strict_types=1);

namespace DTO;

use Exception\InvalidAppointmentException;

final class CreateAppointmentRequest
{
    private int $patientId;
    private int $dentistId;
    private string $date;
    private string $time;
    private int $duration;
    private string $reason;

    private function __construct(
        int $patientId,
        int $dentistId,
        string $date,
        string $time,
        int $duration,
        string $reason
    ) {
        $this->patientId = $patientId;
        $this->dentistId = $dentistId;
        $this->date = $date;
        $this->time = $time;
        $this->duration = $duration;
        $this->reason = $reason;
    }

    public static function fromArray(array $data): self
    {
        self::validate($data);

        return new self(
            patientId: (int) $data['paciente_id'],
            dentistId: (int) $data['dentista_id'],
            date: trim($data['fecha']),
            time: trim($data['hora']),
            duration: isset($data['duracion']) ? (int) $data['duracion'] : 30,
            reason: trim($data['motivo'])
        );
    }

    private static function validate(array $data): void
    {
        if (empty($data['paciente_id']) || !is_numeric($data['paciente_id']) || (int)$data['paciente_id'] <= 0) {
            throw new InvalidAppointmentException('Patient ID is required and must be a positive integer');
        }

        if (empty($data['dentista_id']) || !is_numeric($data['dentista_id']) || (int)$data['dentista_id'] <= 0) {
            throw new InvalidAppointmentException('Dentist ID is required and must be a positive integer');
        }

        if (empty($data['fecha'])) {
            throw new InvalidAppointmentException('Date is required');
        }

        if (empty($data['hora'])) {
            throw new InvalidAppointmentException('Time is required');
        }

        if (empty($data['motivo']) || trim($data['motivo']) === '') {
            throw new InvalidAppointmentException('Reason is required');
        }

        if (isset($data['duracion']) && (!is_numeric($data['duracion']) || (int)$data['duracion'] <= 0)) {
            throw new InvalidAppointmentException('Duration must be a positive integer');
        }
    }

    public function getPatientId(): int
    {
        return $this->patientId;
    }

    public function getDentistId(): int
    {
        return $this->dentistId;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function getReason(): string
    {
        return $this->reason;
    }
}