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

$nombre = trim((string)($data['nombre'] ?? ''));
$usuario = trim((string)($data['usuario'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$password = (string)($data['password'] ?? ($data['contrasena'] ?? ''));

$errors = [];

if ($nombre === '') {
    $errors['nombre'] = 'El nombre completo es obligatorio';
}
if ($usuario === '') {
    $errors['usuario'] = 'El nombre de usuario es obligatorio';
} elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $usuario)) {
    $errors['usuario'] = 'El usuario debe tener entre 3 y 30 caracteres alfanuméricos';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'El correo electrónico no es válido';
}

if (strlen($password) < 8) {
    $errors['password'] = 'La contraseña debe tener al menos 8 caracteres';
}

if (!empty($errors)) {
    jsonResponse(422, [
        'ok' => false,
        'message' => 'Existen datos incorrectos en el formulario',
        'errors' => $errors
    ]);
}

try {
    $pdo = getPDO();

    // Verificar si el usuario o email ya existen
    $check = $pdo->prepare('SELECT id, usuario, email FROM usuarios WHERE usuario = :usuario OR email = :email LIMIT 1');
    $check->execute([':usuario' => $usuario, ':email' => $email]);
    $existing = $check->fetch();

    if ($existing) {
        if (strcasecmp((string)$existing['usuario'], $usuario) === 0) {
            jsonResponse(409, [
                'ok' => false,
                'message' => 'El nombre de usuario ya está registrado por otra cuenta'
            ]);
        } else {
            jsonResponse(409, [
                'ok' => false,
                'message' => 'El correo electrónico ya está registrado por otra cuenta'
            ]);
        }
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $rol = 'CLIENTE';
    $activo = 1;

    $stmt = $pdo->prepare('INSERT INTO usuarios (usuario, nombre, email, password_hash, rol, activo) VALUES (:usuario, :nombre, :email, :password_hash, :rol, :activo)');
    $stmt->execute([
        ':usuario' => $usuario,
        ':nombre' => $nombre,
        ':email' => $email,
        ':password_hash' => $hash,
        ':rol' => $rol,
        ':activo' => $activo
    ]);

    $newId = (int)$pdo->lastInsertId();

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $newId,
        'usuario' => $usuario,
        'nombre' => $nombre,
        'email' => $email,
        'rol' => $rol
    ];

    jsonResponse(201, [
        'ok' => true,
        'message' => 'Cuenta registrada exitosamente',
        'user' => $_SESSION['user']
    ]);
} catch (Throwable $e) {
    jsonResponse(500, [
        'ok' => false,
        'message' => 'Error en el servidor al registrar la cuenta'
    ]);
}
