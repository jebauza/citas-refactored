<?php

declare(strict_types=1);

namespace Repository;

use Model\Appointment;

interface AppointmentRepository
{
    public function save(Appointment $appointment): void;
}