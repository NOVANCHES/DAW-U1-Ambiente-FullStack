<?php
declare(strict_types=1);

function readJson(): array {
    try {
        $raw = file_get_contents('php://input');
        if ($raw === '' || $raw === false) {
            return [];
        }
        return json_decode(
            $raw,
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $e) {
        jsonResponse(400, ['ok' => false, 'message' => 'JSON no válido']);
    }
}
