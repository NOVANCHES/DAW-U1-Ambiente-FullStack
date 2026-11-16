<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/request.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        'ok' => false,
        'message' => 'Método no permitido'
    ]);
}

$data = readJson();
$usuario = trim((string)($data['usuario'] ?? ''));
$contrasena = (string)($data['contrasena'] ?? ($data['password'] ?? ''));

if ($usuario === '' || $contrasena === '') {
    jsonResponse(400, [
        'ok' => false,
        'message' => 'Usuario y contraseña son requeridos'
    ]);
}

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, usuario, nombre, email, password_hash, rol, activo FROM usuarios WHERE usuario = :usuario OR email = :email LIMIT 1');
    $stmt->execute([':usuario' => $usuario, ':email' => $usuario]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($contrasena, $user['password_hash'])) {
        jsonResponse(401, [
            'ok' => false,
            'message' => 'Usuario o contraseña incorrectos'
        ]);
    }

    if ((int)$user['activo'] === 0) {
        jsonResponse(403, [
            'ok' => false,
            'message' => 'El usuario se encuentra inactivo'
        ]);
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'usuario' => $user['usuario'],
        'nombre' => $user['nombre'],
        'email' => $user['email'],
        'rol' => $user['rol']
    ];

    jsonResponse(200, [
        'ok' => true,
        'user' => $_SESSION['user']
    ]);
} catch (Throwable $e) {
    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error interno de autenticación'
    ]);
}
