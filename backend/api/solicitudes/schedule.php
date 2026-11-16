<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/request.php';
require_once __DIR__ . '/../../helpers/auth.php';
require_once __DIR__ . '/../../helpers/solicitudes.php';

$user = requireRole(['ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
$id = (int)($_GET['id'] ?? 0);
$data = readJson();
$fechaTexto = trim((string)($data['fecha_programada'] ?? ''));
$comentario = trim((string)($data['observaciones'] ?? ''));

if ($id <= 0) {
    jsonResponse(422, ['ok' => false, 'message' => 'Identificador no válido']);
}

if ($fechaTexto === '') {
    jsonResponse(422, ['ok' => false, 'message' => 'Debe ingresar una fecha de programación']);
}

try {
    $fecha = new DateTimeImmutable($fechaTexto);
} catch (Exception $e) {
    jsonResponse(422, ['ok' => false, 'message' => 'Fecha de programación incorrecta']);
}

if ($fecha <= new DateTimeImmutable()) {
    jsonResponse(422, ['ok' => false, 'message' => 'La fecha debe ser posterior a la fecha actual']);
}

try {
    $pdo = getPDO();
    $pdo->beginTransaction();
    $solicitud = obtenerSolicitudBloqueada($pdo, $id);
    if (!$solicitud) {
        rollbackJson($pdo, 404, 'Solicitud no encontrada');
    }
    if ($solicitud['estado'] !== 'AUTORIZADA') {
        rollbackJson($pdo, 409, 'Solo se pueden programar solicitudes en estado AUTORIZADA');
    }

    $stmt = $pdo->prepare(
        'UPDATE solicitudes_servicio
        SET estado = "PROGRAMADA", fecha_programada = :fecha,
            administrador_id = :admin,
            observaciones_admin = COALESCE(:comentario, observaciones_admin)
        WHERE id = :id'
    );
    $stmt->execute([
        ':fecha' => $fecha->format('Y-m-d H:i:s'),
        ':admin' => $user['id'],
        ':comentario' => $comentario !== '' ? $comentario : null,
        ':id' => $id
    ]);
    registrarHistorial(
        $pdo, $id, (int)$user['id'],
        'AUTORIZADA', 'PROGRAMADA',
        'Programada para: ' . $fecha->format('Y-m-d H:i:s') . ($comentario !== '' ? " - $comentario" : '')
    );
    $pdo->commit();

    jsonResponse(200, ['ok' => true, 'message' => 'Servicio programado correctamente']);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(500, ['ok' => false, 'message' => 'Error al programar solicitud']);
}
