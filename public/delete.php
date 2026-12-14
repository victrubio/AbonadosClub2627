<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

require_csrf();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || find_abonado($id) === null) {
    http_response_code(404);
    exit('No se ha encontrado el abonado.');
}

delete_abonado($id);
flash_set('success', 'El abonado se ha borrado correctamente.');
redirect('index.php');