<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/abonados.php';

set_exception_handler(function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    echo 'Ha ocurrido un error inesperado. Inténtalo de nuevo más tarde.';
});

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

