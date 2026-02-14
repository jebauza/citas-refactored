# Dental Clinic Appointment Scheduling API

A PHP 8.2 appointment management system for a dental clinic, built with SOLID principles and a clean architecture (Repository Pattern, Service Layer, Value Objects, DTOs).

## Prerequisites

- Docker and Docker Compose

## Getting Started

### 1. Build and start the containers

```bash
docker compose up -d --build
```

This spins up two containers:

| Container    | Image          | Port             |
| ------------ | -------------- | ---------------- |
| `clinic_app` | php:8.2-apache | `localhost:8080` |
| `clinic_db`  | mariadb:11     | `localhost:3307` |

### 2. Import the database schema

```bash
docker compose exec db mariadb -uroot -proot clinica < database/schema.sql
```

This creates the tables (`pacientes`, `dentistas`, `citas`) and inserts sample data:

- **3 patients:** Juan Garcia, Maria Lopez, Pedro Sanchez
- **5 dentists:** Dr. Carlos Mendoza, Dra. Ana Ruiz, Dr. Luis Fernandez, Dra. Carmen Torres, Dr. Miguel Jimenez

### 3. Run the test script

```bash
docker compose exec app php test_create_appointment.php
```

The script runs 5 test cases:

| #   | Description                                                | Expected Result                          |
| --- | ---------------------------------------------------------- | ---------------------------------------- |
| 1   | Create a 30-minute appointment (patient 1, dentist 1)      | OK - returns appointment ID              |
| 2   | Create a 60-minute appointment (patient 2, dentist 3)      | OK - returns appointment ID              |
| 3   | Create an appointment with duration 0 (defaults to 30 min) | OK - returns appointment ID              |
| 4   | Create an appointment with an empty reason                 | Fails with `InvalidAppointmentException` |
| 5   | Create an appointment with patient_id = 0                  | Fails with `InvalidAppointmentException` |

After the test cases, the script queries the database and prints all stored appointments with patient name, dentist name, time range, reason, and status.

### 4. Connect to the database (optional)

```bash
docker compose exec db mariadb -uroot -proot clinica
```

Useful queries:

```sql
-- List all appointments
SELECT c.id, p.nombre AS patient, d.nombre AS dentist,
       c.inicio AS start_time, c.fin AS end_time, c.motivo AS reason, c.estado AS status
FROM citas c
JOIN pacientes p ON c.paciente_id = p.id
JOIN dentistas d ON c.dentista_id = d.id
ORDER BY c.id;

-- Clear appointments (to re-run the test script cleanly)
DELETE FROM citas;
```

### 5. Stop the containers

```bash
docker compose down
```

Add `-v` to also remove the database volume:

```bash
docker compose down -v
```

## Project Structure

```
├── database/
│   └── schema.sql                  # Tables and sample data
├── src/
│   ├── DTO/
│   │   └── CreateAppointmentRequest.php
│   ├── Exception/
│   │   └── InvalidAppointmentException.php
│   ├── Helper/
│   │   └── DateTimeHelper.php
│   ├── Model/
│   │   └── Appointment.php
│   ├── Repository/
│   │   ├── AppointmentRepository.php       # Interface
│   │   ├── MySQLAppointmentRepository.php  # Implementation
│   │   └── DatabaseConnection.php          # Singleton connection
│   ├── Service/
│   │   └── AppointmentService.php          # Business logic
│   └── ValueObject/
│       └── DateTimeRange.php
├── legacy/
│   └── AppointmentPricing.php      # Legacy code (do not edit)
├── public/                         # Web root
├── test_create_appointment.php     # Integration test script
├── docker-compose.yml
├── Dockerfile
└── composer.json
```

## Database Schema

**pacientes** (patients): `id`, `nombre`, `apellidos`, `email`, `telefono`

**dentistas** (dentists): `id`, `nombre`, `apellidos`, `especialidad`

**citas** (appointments): `id`, `paciente_id`, `dentista_id`, `inicio` (start), `fin` (end), `motivo` (reason), `estado` (status: `programada` | `confirmada` | `completada` | `cancelada`)

## Environment Variables

Configured in `docker-compose.yml` for the app container:

| Variable      | Value     |
| ------------- | --------- |
| `DB_HOST`     | `db`      |
| `DB_USERNAME` | `root`    |
| `DB_PASSWORD` | `root`    |
| `DB_DATABASE` | `clinica` |
