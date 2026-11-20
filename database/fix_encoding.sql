-- Script de corrección de codificación UTF-8 para Práctica 4 y 5
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- 1. Corrección de servicios
UPDATE servicios SET 
    nombre = 'Desarrollo Web', 
    descripcion = 'Desarrollo de aplicaciones web empresariales' 
WHERE id = 1;

UPDATE servicios SET 
    nombre = 'Soporte Técnico', 
    descripcion = 'Servicio de soporte tecnológico y mantenimiento' 
WHERE id = 2;

UPDATE servicios SET 
    nombre = 'Consultoría', 
    descripcion = 'Consultoría para proyectos tecnológicos' 
WHERE id = 3;

UPDATE servicios SET 
    nombre = 'Capacitación', 
    descripcion = 'Capacitación especializada en desarrollo y seguridad' 
WHERE id = 4;

UPDATE servicios SET 
    nombre = 'Auditoría de Ciberseguridad', 
    descripcion = 'Análisis de vulnerabilidades y hardening' 
WHERE id = 5;

-- 2. Corrección de usuarios
UPDATE usuarios SET nombre = 'Administrador Demo' WHERE id = 1;
UPDATE usuarios SET nombre = 'Admin de Servicios' WHERE id = 2;
UPDATE usuarios SET nombre = 'Juan Pérez' WHERE id = 3;
UPDATE usuarios SET nombre = 'Inactivo Demo' WHERE id = 4;
UPDATE usuarios SET nombre = 'Usuario de Prueba' WHERE id = 5;

-- 3. Corrección de solicitudes de servicio
UPDATE solicitudes_servicio SET 
    observaciones_cliente = 'Requiero desarrollo e integración de pasarela de pagos para el portal web institucional.',
    observaciones_admin = 'Desarrollo concluido satisfactoriamente, pruebas de integración y sandbox 100% aprobadas.'
WHERE id = 1;

UPDATE solicitudes_servicio SET 
    observaciones_cliente = 'Se cancela la solicitud debido a reprogramación de presupuesto interno.'
WHERE id = 2;

UPDATE solicitudes_servicio SET 
    observaciones_cliente = 'Primera solicitud de consultoría técnica.'
WHERE id = 3;

-- 4. Corrección de historial de solicitud
UPDATE historial_solicitud SET comentario = 'Solicitud registrada por el cliente' WHERE id = 1;
UPDATE historial_solicitud SET comentario = 'Solicitud autorizada' WHERE id = 2;
UPDATE historial_solicitud SET comentario = 'Programada para: 2026-12-05 10:00:00 - Se asigna Ingeniero especialista en desarrollo e integraciones para atención remota.' WHERE id = 3;
UPDATE historial_solicitud SET comentario = 'Inicio de atención del servicio' WHERE id = 4;
UPDATE historial_solicitud SET comentario = 'Servicio completado: Desarrollo concluido satisfactoriamente, pruebas de integración y sandbox 100% aprobadas.' WHERE id = 5;
UPDATE historial_solicitud SET comentario = 'Solicitud registrada por el cliente' WHERE id = 6;
UPDATE historial_solicitud SET comentario = 'Cancelada por el cliente: Se cancela la solicitud debido a reprogramación de presupuesto interno.' WHERE id = 7;
UPDATE historial_solicitud SET comentario = 'Solicitud registrada por el cliente' WHERE id = 8;
