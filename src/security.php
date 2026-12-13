<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_is_valid(mixed $token): bool
{
    $expected = $_SESSION['csrf'] ?? '';

    return is_string($token) && is_string($expected) && $expected !== '' && hash_equals($expected, $token);
}

function require_csrf(): void
{
    if (!csrf_is_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('La sesión ha caducado o el formulario no es válido. Vuelve atrás y envíalo de nuevo.');
    }
}

