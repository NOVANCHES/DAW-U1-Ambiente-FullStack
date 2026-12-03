SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('ADMIN_SISTEMA', 'ADMIN_SERVICIOS', 'CLIENTE') NOT NULL DEFAULT 'CLIENTE',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS servicios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL UNIQUE,
  descripcion TEXT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  duracion_minutos INT UNSIGNED NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contraseña inicial para las cuentas base: 123456
INSERT IGNORE INTO usuarios (usuario, nombre, email, password_hash, rol, activo) VALUES
('admin', 'Administrador General', 'admin@autemia.local', '$2y$12$crDj71HeRuQBxgwNBPMQgudLc7aTwiP64t8DEb4dQVPXJ0K6CP5L2', 'ADMIN_SISTEMA', 1),
('adminserv', 'Admin de Servicios', 'servicios@autemia.local', '$2y$12$crDj71HeRuQBxgwNBPMQgudLc7aTwiP64t8DEb4dQVPXJ0K6CP5L2', 'ADMIN_SERVICIOS', 1),
('cliente1', 'Juan Pérez', 'cliente@autemia.local', '$2y$12$crDj71HeRuQBxgwNBPMQgudLc7aTwiP64t8DEb4dQVPXJ0K6CP5L2', 'CLIENTE', 1),
('cliente_inactivo', 'Usuario Inactivo', 'inactivo@autemia.local', '$2y$12$crDj71HeRuQBxgwNBPMQgudLc7aTwiP64t8DEb4dQVPXJ0K6CP5L2', 'CLIENTE', 0);

INSERT IGNORE INTO servicios (nombre, descripcion, precio, duracion_minutos, activo) VALUES
('Desarrollo Web', 'Desarrollo de aplicaciones web empresariales', 8500.00, 120, 1),
('Soporte Técnico', 'Servicio de soporte tecnológico y mantenimiento', 3500.00, 60, 1),
('Consultoría', 'Consultoría para proyectos tecnológicos', 5000.00, 90, 1),
('Capacitación', 'Capacitación especializada en desarrollo y seguridad', 2500.00, 120, 0),
('Auditoría de Ciberseguridad', 'Análisis de vulnerabilidades y hardening', 12000.00, 180, 1);
