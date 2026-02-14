<?php

declare(strict_types=1);

// Manual autoload (without composer)
require_once __DIR__ . '/src/Exception/InvalidAppointmentException.php';
require_once __DIR__ . '/src/ValueObject/DateTimeRange.php';
require_once __DIR__ . '/src/Helper/DateTimeHelper.php';
require_once __DIR__ . '/src/Model/Appointment.php';
require_once __DIR__ . '/src/Repository/AppointmentRepository.php';
require_once __DIR__ . '/src/Repository/DatabaseConnection.php';
require_once __DIR__ . '/src/Repository/MySQLAppointmentRepository.php';
require_once __DIR__ . '/src/Service/AppointmentService.php';

echo "=== Test createAppointment with MySQL ===\n\n";

// Create real dependencies
$repository = new Repository\MySQLAppointmentRepository();
$dateTimeHelper = new Helper\DateTimeHelper();
$service = new Service\AppointmentService($repository, $dateTimeHelper);

// Case 1: Normal 30-minute appointment
echo "1. Creating normal appointment (30 min)...\n";
try {
    $id = $service->createAppointment(
        patientId: 1,        // Juan García
        dentistId: 1,        // Dr. Carlos Mendoza
        date: '2026-03-01',
        time: '10:00',
        durationMinutes: 30,
        reason: 'Dental cleaning'
    );
    echo "   OK - Appointment created with ID: $id\n\n";
} catch (\Throwable $e) {
    echo "   ERROR: " . $e->getMessage() . "\n\n";
}

// Case 2: Appointment with custom duration (60 min)
echo "2. Creating 60-minute appointment...\n";
try {
    $id = $service->createAppointment(
        patientId: 2,        // María López
        dentistId: 3,        // Dr. Luis Fernández
        date: '2026-03-02',
        time: '14:30',
        durationMinutes: 60,
        reason: 'Lower molar root canal'
    );
    echo "   OK - Appointment created with ID: $id\n\n";
} catch (\Throwable $e) {
    echo "   ERROR: " . $e->getMessage() . "\n\n";
}

// Case 3: Duration 0 (should use default 30 min)
echo "3. Creating appointment with duration 0 (default 30 min)...\n";
try {
    $id = $service->createAppointment(
        patientId: 3,        // Pedro Sánchez
        dentistId: 2,        // Dra. Ana Ruiz
        date: '2026-03-03',
        time: '09:00',
        durationMinutes: 0,
        reason: 'Orthodontics consultation'
    );
    echo "   OK - Appointment created with ID: $id\n\n";
} catch (\Throwable $e) {
    echo "   ERROR: " . $e->getMessage() . "\n\n";
}

// Case 4: Error - empty reason
echo "4. Creating appointment with empty reason (should fail)...\n";
try {
    $service->createAppointment(1, 1, '2026-03-04', '11:00', 30, '');
    echo "   FAIL - No exception thrown\n\n";
} catch (Exception\InvalidAppointmentException $e) {
    echo "   OK - Expected error: " . $e->getMessage() . "\n\n";
} catch (\Throwable $e) {
    echo "   UNEXPECTED ERROR: " . $e->getMessage() . "\n\n";
}

// Case 5: Error - invalid patient_id
echo "5. Creating appointment with patient_id = 0 (should fail)...\n";
try {
    $service->createAppointment(0, 1, '2026-03-04', '11:00', 30, 'Test');
    echo "   FAIL - No exception thrown\n\n";
} catch (Exception\InvalidAppointmentException $e) {
    echo "   OK - Expected error: " . $e->getMessage() . "\n\n";
} catch (\Throwable $e) {
    echo "   UNEXPECTED ERROR: " . $e->getMessage() . "\n\n";
}

// Verify inserted appointments
echo "=== Verifying appointments in the DB ===\n\n";
$conn = Repository\DatabaseConnection::get();
$result = $conn->query('SELECT c.id, p.nombre AS paciente, d.nombre AS dentista, c.inicio, c.fin, c.motivo, c.estado FROM citas c JOIN pacientes p ON c.paciente_id = p.id JOIN dentistas d ON c.dentista_id = d.id ORDER BY c.id');

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "  ID: {$row['id']} | {$row['paciente']} -> {$row['dentista']}\n";
        echo "  Schedule: {$row['inicio']} - {$row['fin']}\n";
        echo "  Reason: {$row['motivo']} | Status: {$row['estado']}\n";
        echo "  ---\n";
    }
} else {
    echo "  No appointments found in the DB.\n";
}

echo "\nTest finished.\n";
