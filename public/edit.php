<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$abonado = $id === false ? null : find_abonado($id);

if ($abonado === null) {
    http_response_code(404);
    $title = 'Abonado no encontrado';
    require __DIR__ . '/../templates/header.php';
    echo '<div class="alert alert-danger">No se ha encontrado el abonado.</div>';
    echo '<a class="btn btn-outline-secondary" href="index.php">Volver al listado</a>';
    require __DIR__ . '/../templates/footer.php';
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    [$abonado, $errors] = validate_abonado($_POST);

    if ($errors === []) {
        update_abonado($id, $abonado);
        flash_set('success', 'El abonado ' . $abonado['first_name'] . ' ' . $abonado['last_name'] . ' se ha actualizado correctamente.');
        redirect('index.php');
    }

    http_response_code(422);
}

$title = 'Editar abonado';
$submit_label = 'Guardar cambios';

require __DIR__ . '/../templates/header.php';
?>
<h1 class="h3 mb-4">Editar abonado</h1>
<?php require __DIR__ . '/../templates/abonado_form.php'; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
