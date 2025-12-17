-- =====================================================
-- Script Base de Datos - Clínica Veterinaria PetCare
-- =====================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS proyecto;
USE proyecto;

-- =====================================================
-- TABLA: users (base de datos existente)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_email (email)
);

-- =====================================================
-- TABLA: mascotas (Pacientes)
-- =====================================================
CREATE TABLE IF NOT EXISTS mascotas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    especie VARCHAR(255) NOT NULL,
    raza VARCHAR(255) NOT NULL,
    edad DECIMAL(5, 2) NOT NULL,
    peso DECIMAL(8, 2) NULL,
    foto VARCHAR(255) NULL,
    notas LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
);

-- =====================================================
-- TABLA: veterinarios
-- =====================================================
CREATE TABLE IF NOT EXISTS veterinarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telefono VARCHAR(255) NULL,
    especialidad VARCHAR(255) NULL,
    foto VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_email (email)
);

-- =====================================================
-- TABLA: servicios
-- =====================================================
CREATE TABLE IF NOT EXISTS servicios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion LONGTEXT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    duracion INT NOT NULL COMMENT 'Duración en minutos',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- =====================================================
-- TABLA: citas
-- =====================================================
CREATE TABLE IF NOT EXISTS citas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    mascota_id BIGINT UNSIGNED NOT NULL,
    veterinario_id BIGINT UNSIGNED NULL,
    servicio_id BIGINT UNSIGNED NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    motivo LONGTEXT NOT NULL,
    notas LONGTEXT NULL,
    estado ENUM('pendiente', 'confirmada', 'completada', 'cancelada') DEFAULT 'pendiente',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (mascota_id) REFERENCES mascotas(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinario_id) REFERENCES veterinarios(id) ON DELETE SET NULL,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_mascota_id (mascota_id),
    INDEX idx_fecha (fecha)
);

-- =====================================================
-- TABLA: historial_medico
-- =====================================================
CREATE TABLE IF NOT EXISTS historial_medico (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mascota_id BIGINT UNSIGNED NOT NULL,
    veterinario_id BIGINT UNSIGNED NULL,
    cita_id BIGINT UNSIGNED NULL,
    tipo ENUM('consulta', 'vacunacion', 'cirugia', 'analisis', 'medicamento', 'internacion') NOT NULL,
    fecha DATE NOT NULL,
    descripcion LONGTEXT NOT NULL,
    resultado LONGTEXT NULL,
    medicamento VARCHAR(255) NULL,
    dosis VARCHAR(255) NULL,
    notas LONGTEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (mascota_id) REFERENCES mascotas(id) ON DELETE CASCADE,
    FOREIGN KEY (veterinario_id) REFERENCES veterinarios(id) ON DELETE SET NULL,
    FOREIGN KEY (cita_id) REFERENCES citas(id) ON DELETE SET NULL,
    INDEX idx_mascota_id (mascota_id),
    INDEX idx_fecha (fecha)
);

-- =====================================================
-- TABLA: horarios_veterinarios
-- =====================================================
CREATE TABLE IF NOT EXISTS horarios_veterinarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    veterinario_id BIGINT UNSIGNED NOT NULL,
    dia_semana VARCHAR(255) NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (veterinario_id) REFERENCES veterinarios(id) ON DELETE CASCADE,
    INDEX idx_veterinario_id (veterinario_id)
);

-- =====================================================
-- TABLA: configuracion_clinica
-- =====================================================
CREATE TABLE IF NOT EXISTS configuracion_clinica (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    direccion LONGTEXT NOT NULL,
    telefono VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    latitud DECIMAL(10, 8) NULL,
    longitud DECIMAL(10, 8) NULL,
    horario_apertura TIME NOT NULL,
    horario_cierre TIME NOT NULL,
    telefono_emergencia VARCHAR(255) NOT NULL,
    firebase_config JSON NULL,
    mapbox_token VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- =====================================================
-- TABLA: personal_access_tokens (Sanctum)
-- =====================================================
CREATE TABLE IF NOT EXISTS personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    abilities LONGTEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_tokenable (tokenable_type, tokenable_id)
);

-- =====================================================
-- TABLA: cache
-- =====================================================
CREATE TABLE IF NOT EXISTS cache (
    `key` VARCHAR(255) NOT NULL PRIMARY KEY,
    value LONGTEXT NOT NULL,
    expiration INT NOT NULL,
    INDEX idx_expiration (expiration)
);

-- =====================================================
-- TABLA: jobs
-- =====================================================
CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    exceptions LONGTEXT NULL,
    failed_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    INDEX idx_queue (queue)
);

-- =====================================================
-- TABLA: migrations
-- =====================================================
CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INT NOT NULL
);

-- =====================================================
-- INSERTAR DATOS: Veterinarios
-- =====================================================
INSERT INTO veterinarios (nombre, email, telefono, especialidad, created_at, updated_at) VALUES
('Dr. Juan García', 'juan.garcia@petcare.com', '+593 99 000 0001', 'Medicina General', NOW(), NOW()),
('Dra. María López', 'maria.lopez@petcare.com', '+593 99 000 0002', 'Cirugía Veterinaria', NOW(), NOW()),
('Dr. Carlos Rodríguez', 'carlos.rodriguez@petcare.com', '+593 99 000 0003', 'Medicina Interna', NOW(), NOW()),
('Dra. Ana Martínez', 'ana.martinez@petcare.com', '+593 99 000 0004', 'Odontología Veterinaria', NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Usuarios (Administrador y Cliente)
-- =====================================================
INSERT INTO users (name, email, password, created_at, updated_at) VALUES
('Administrador', 'admin@petcare.com', '$2y$12$ZH8dTWTmvnXVXvfVxjVKLOK0gV8pV9qR5r3X7q1z2w9C8m4E6', NOW(), NOW()),
('Usuario Cliente', 'usuario@petcare.com', '$2y$12$YX9sUXWnwYYWwgGWygWKHOK1hW9qW0rS6s4Y8r2a3x0D9n5F7', NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Servicios
-- =====================================================
INSERT INTO servicios (nombre, descripcion, precio, duracion, created_at, updated_at) VALUES
('Consulta General', 'Examen físico completo y diagnóstico inicial', 50.00, 30, NOW(), NOW()),
('Vacunación', 'Aplicación de vacunas según protocolo', 35.00, 20, NOW(), NOW()),
('Cirugía', 'Procedimientos quirúrgicos especializados', 200.00, 120, NOW(), NOW()),
('Limpieza Dental', 'Limpieza y cuidado dental profesional', 75.00, 60, NOW(), NOW()),
('Grooming', 'Baño, corte y cuidado estético', 60.00, 90, NOW(), NOW()),
('Análisis Clínico', 'Pruebas de laboratorio y análisis', 40.00, 30, NOW(), NOW()),
('Emergencia', 'Atención de urgencia 24/7', 150.00, 45, NOW(), NOW()),
('Internación', 'Hospitalización y cuidados intensivos', 100.00, 1440, NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Configuración Clínica
-- =====================================================
INSERT INTO configuracion_clinica 
(nombre, direccion, telefono, email, latitud, longitud, horario_apertura, horario_cierre, telefono_emergencia, mapbox_token, created_at, updated_at) 
VALUES 
(
    'PetCare - Clínica Veterinaria',
    'Calle Principal 123, Sangolqui, Pichincha',
    '+593 2 XXXX XXXX',
    'info@petcare.com',
    -0.3523,
    -78.4834,
    '08:00:00',
    '19:00:00',
    '+593 99 999 9999',
    'pk.eyJ1IjoiZXJpY2tzdGV2ZW4xNyIsImEiOiJjbWl6M25jcjgwbTJ4M2tweTJ5dXEzc29iIn0.gCKA1vCnL0A1rY2qSL3uqQ',
    NOW(),
    NOW()
);

-- =====================================================
-- INSERTAR DATOS: Horarios de Veterinarios (Ejemplo)
-- =====================================================
INSERT INTO horarios_veterinarios (veterinario_id, dia_semana, hora_inicio, hora_fin, created_at, updated_at) VALUES
(1, 'lunes', '08:00:00', '17:00:00', NOW(), NOW()),
(1, 'martes', '08:00:00', '17:00:00', NOW(), NOW()),
(1, 'miércoles', '08:00:00', '17:00:00', NOW(), NOW()),
(1, 'jueves', '08:00:00', '17:00:00', NOW(), NOW()),
(1, 'viernes', '08:00:00', '17:00:00', NOW(), NOW()),

(2, 'lunes', '09:00:00', '19:00:00', NOW(), NOW()),
(2, 'martes', '09:00:00', '19:00:00', NOW(), NOW()),
(2, 'miércoles', '09:00:00', '19:00:00', NOW(), NOW()),
(2, 'jueves', '09:00:00', '19:00:00', NOW(), NOW()),
(2, 'viernes', '09:00:00', '19:00:00', NOW(), NOW()),

(3, 'lunes', '08:00:00', '17:00:00', NOW(), NOW()),
(3, 'martes', '08:00:00', '17:00:00', NOW(), NOW()),
(3, 'miércoles', '08:00:00', '17:00:00', NOW(), NOW()),
(3, 'jueves', '08:00:00', '17:00:00', NOW(), NOW()),
(3, 'viernes', '08:00:00', '17:00:00', NOW(), NOW()),

(4, 'lunes', '10:00:00', '18:00:00', NOW(), NOW()),
(4, 'martes', '10:00:00', '18:00:00', NOW(), NOW()),
(4, 'miércoles', '10:00:00', '18:00:00', NOW(), NOW()),
(4, 'jueves', '10:00:00', '18:00:00', NOW(), NOW()),
(4, 'viernes', '10:00:00', '18:00:00', NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Mascotas
-- =====================================================
INSERT INTO mascotas (user_id, nombre, especie, raza, edad, peso, notas, created_at, updated_at) VALUES
(2, 'Max', 'Perro', 'Labrador Retriever', 5.50, 32.5, 'Perro activo y cariñoso', NOW(), NOW()),
(2, 'Luna', 'Gato', 'Persa', 3.20, 4.8, 'Gato tranquilo, necesita cepillado frecuente', NOW(), NOW()),
(2, 'Rocky', 'Perro', 'Pastor Alemán', 7.10, 38.0, 'Perro entrenado y bien comportado', NOW(), NOW()),
(2, 'Mimi', 'Gato', 'Siamés', 2.50, 3.5, 'Gato juguetón y sociable', NOW(), NOW()),
(2, 'Buddy', 'Perro', 'Golden Retriever', 4.80, 30.0, 'Excelente temperamento familiar', NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Citas
-- =====================================================
INSERT INTO citas (user_id, mascota_id, veterinario_id, servicio_id, fecha, hora, motivo, estado, created_at, updated_at) VALUES
(2, 1, 1, 1, '2025-12-17', '09:00:00', 'Chequeo general y vacunación', 'confirmada', NOW(), NOW()),
(2, 2, 2, 1, '2025-12-18', '10:30:00', 'Revisión dental y limpieza', 'confirmada', NOW(), NOW()),
(2, 3, 1, 6, '2025-12-19', '14:00:00', 'Análisis clínico de rutina', 'pendiente', NOW(), NOW()),
(2, 4, 3, 4, '2025-12-20', '11:00:00', 'Limpieza dental preventiva', 'pendiente', NOW(), NOW()),
(2, 5, 2, 2, '2025-12-21', '15:30:00', 'Vacunación anual', 'pendiente', NOW(), NOW()),
(2, 1, 1, 1, '2025-12-22', '09:30:00', 'Control de peso y examen físico', 'pendiente', NOW(), NOW());

-- =====================================================
-- INSERTAR DATOS: Historial Médico
-- =====================================================
INSERT INTO historial_medico (mascota_id, veterinario_id, cita_id, tipo, fecha, descripcion, resultado, medicamento, dosis, notas, created_at, updated_at) VALUES
(1, 1, 1, 'consulta', '2025-12-17', 'Examen físico general completo', 'Paciente en buen estado de salud', NULL, NULL, 'Sin complicaciones observadas', NOW(), NOW()),
(1, 1, 1, 'vacunacion', '2025-12-17', 'Aplicación de vacuna polivalente', 'Vacuna aplicada correctamente', NULL, NULL, 'Próxima revacunación en 12 meses', NOW(), NOW()),
(2, 2, 2, 'consulta', '2025-12-18', 'Revisión dental y limpieza bucal', 'Ligero sarro en molares', 'Recomendada limpieza dental mensual', 'Profilaxis dental', '1 vez al mes', 'Gato respondió bien al tratamiento', NOW(), NOW()),
(3, 1, NULL, 'consulta', '2025-12-16', 'Examen de rutina trimestral', 'Paciente saludable', NULL, NULL, 'Buena condición física', NOW(), NOW()),
(3, 1, NULL, 'medicamento', '2025-12-16', 'Administración de antiparasitario', 'Medicamento administrado', 'Antiparasitario interno', '1 tableta cada 3 meses', 'Dar con comida', NOW(), NOW()),
(4, 3, NULL, 'analisis', '2025-12-15', 'Análisis de sangre completo', 'Valores normales', 'Hemoglobina: 14.5 g/dL, Leucocitos: 7500/µL', NULL, 'Todos los parámetros dentro de lo normal', NOW(), NOW()),
(5, 2, NULL, 'vacunacion', '2025-12-14', 'Vacuna de refuerzo antirrábica', 'Vacuna aplicada exitosamente', NULL, NULL, 'Próxima dosis en 12 meses', NOW(), NOW());

-- =====================================================
-- MOSTRAR RESUMEN
-- =====================================================
SELECT 'Veterinarios registrados:' AS Info, COUNT(*) AS Total FROM veterinarios;
SELECT 'Servicios registrados:' AS Info, COUNT(*) AS Total FROM servicios;
SELECT 'Configuración clínica:' AS Info, COUNT(*) AS Total FROM configuracion_clinica;
SELECT 'Horarios de veterinarios:' AS Info, COUNT(*) AS Total FROM horarios_veterinarios;
SELECT 'Usuarios registrados:' AS Info, COUNT(*) AS Total FROM users;
SELECT 'Mascotas registradas:' AS Info, COUNT(*) AS Total FROM mascotas;
SELECT 'Citas programadas:' AS Info, COUNT(*) AS Total FROM citas;
SELECT 'Registros en historial médico:' AS Info, COUNT(*) AS Total FROM historial_medico;

-- =====================================================
-- Script completado exitosamente
-- =====================================================
