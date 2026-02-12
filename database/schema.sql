-- Esquema de base de datos para el sistema de citas
-- Este script debe ejecutarse en MySQL 8.0+

CREATE DATABASE IF NOT EXISTS clinica
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clinica;

-- Tabla de pacientes (simplificada para el ejemplo)
CREATE TABLE IF NOT EXISTS pacientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    telefono VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de dentistas (simplificada para el ejemplo)
CREATE TABLE IF NOT EXISTS dentistas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla principal de citas
CREATE TABLE IF NOT EXISTS citas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT UNSIGNED NOT NULL,
    dentista_id INT UNSIGNED NOT NULL,
    inicio DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    motivo VARCHAR(500) NOT NULL,
    estado ENUM('programada', 'confirmada', 'completada', 'cancelada') DEFAULT 'programada',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Claves foráneas
    CONSTRAINT fk_cita_paciente
        FOREIGN KEY (paciente_id) REFERENCES pacientes(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_cita_dentista
        FOREIGN KEY (dentista_id) REFERENCES dentistas(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    -- Restricciones
    CONSTRAINT chk_fin_posterior_inicio CHECK (fin > inicio),

    -- Índices
    INDEX idx_paciente (paciente_id),
    INDEX idx_dentista (dentista_id),
    INDEX idx_inicio (inicio),
    INDEX idx_estado (estado),
    INDEX idx_dentista_inicio (dentista_id, inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de ejemplo
INSERT INTO pacientes (nombre, apellidos, email, telefono) VALUES
    ('Juan', 'García Pérez', 'juan.garcia@email.com', '612345678'),
    ('María', 'López Martínez', 'maria.lopez@email.com', '623456789'),
    ('Pedro', 'Sánchez Rodríguez', 'pedro.sanchez@email.com', '634567890');

INSERT INTO dentistas (nombre, apellidos, especialidad) VALUES
    ('Dr. Carlos', 'Mendoza', 'Odontología General'),
    ('Dra. Ana', 'Ruiz', 'Ortodoncia'),
    ('Dr. Luis', 'Fernández', 'Endodoncia'),
    ('Dra. Carmen', 'Torres', 'Periodoncia'),
    ('Dr. Miguel', 'Jiménez', 'Cirugía Maxilofacial');