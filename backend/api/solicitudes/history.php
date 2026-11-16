<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/auth.php';

$user = requireRole(['CLIENTE', 'ADMIN_SISTEMA', 'ADMIN_SERVICIOS']);
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(422, ['ok' => false, 'message' => 'Identificador no válido']);
}

try {
    $pdo = getPDO();

    // Si es cliente, verificar que la solicitud le pertenezca
    if ($user['rol'] === 'CLIENTE') {
        $check = $pdo->prepare('SELECT id FROM solicitudes_servicio WHERE id = :id AND usuario_id = :usuario LIMIT 1');
        $check->execute([':id' => $id, ':usuario' => $user['id']]);
        if (!$check->fetch()) {
            jsonResponse(403, ['ok' => false, 'message' => 'No tiene permiso para consultar este historial']);
        }
    } else {
        $check = $pdo->prepare('SELECT id FROM solicitudes_servicio WHERE id = :id LIMIT 1');
        $check->execute([':id' => $id]);
        if (!$check->fetch()) {
            jsonResponse(404, ['ok' => false, 'message' => 'Solicitud no encontrada']);
        }
    }

    $stmt = $pdo->prepare(
        'SELECT h.id, h.estado_anterior, h.estado_nuevo,
        h.comentario, h.fecha, u.nombre AS usuario
        FROM historial_solicitud h
        INNER JOIN usuarios u ON u.id = h.usuario_id
        WHERE h.solicitud_id = :id
        ORDER BY h.id ASC'
    );
    $stmt->execute([':id' => $id]);
    $historial = $stmt->fetchAll();

    jsonResponse(200, ['ok' => true, 'data' => $historial]);
} catch (Throwable $e) {
    jsonResponse(500, ['ok' => false, 'message' => 'Error al consultar historial']);
}
