<?php

declare(strict_types=1);

namespace Repository;

use Model\Appointment;
use mysqli;
use RuntimeException;

final class MySQLAppointmentRepository implements AppointmentRepository
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = DatabaseConnection::get();
    }

    public function save(Appointment $appointment): void
    {
        $this->insert($appointment);
    }

    private function insert(Appointment $appointment): void
    {
        $stmt = $this->connection->prepare(
            'INSERT INTO citas (paciente_id, dentista_id, inicio, fin, motivo)
             VALUES (?, ?, ?, ?, ?)'
        );

        if ($stmt === false) {
            throw new RuntimeException('Error preparing insert: ' . $this->connection->error);
        }

        $patientId = $appointment->getPatientId();
        $dentistId = $appointment->getDentistId();
        $startTime = $appointment->getStartTime()->format('Y-m-d H:i:s');
        $endTime = $appointment->getEndTime()->format('Y-m-d H:i:s');
        $reason = $appointment->getReason();

        $stmt->bind_param('iisss', $patientId, $dentistId, $startTime, $endTime, $reason);

        if (!$stmt->execute()) {
            throw new RuntimeException('Error inserting appointment: ' . $stmt->error);
        }

        $insertedId = $this->connection->insert_id;

        if ($insertedId === 0) {
            throw new RuntimeException('Could not get inserted appointment ID');
        }

        $appointment->assignId($insertedId);
    }
}