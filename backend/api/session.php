<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers/response.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['user'])) {
    jsonResponse(200, [
        'authenticated' => true,
        'user' => $_SESSION['user']
    ]);
}

jsonResponse(200, [
    'authenticated' => false,
    'user' => null
]);
