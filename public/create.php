<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$abonado = ['dni' => '', 'nombre' => '', 'apellidos' => '', 'direccion' => '', 'email' => '', 'fechaNacimiento' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    [$abonado, $errors] = validate_abonado($_POST);

    if ($errors === []) {
        create_abonado($abonado);
        flash_set('success', 'El abonado ' . $abonado['nombre'] . ' ' . $abonado['apellidos'] . ' se ha creado correctamente.');
        redirect('index.php');
    }

    http_response_code(422);
}

$title = 'Crear abonado';
$submit_label = 'Crear abonado';

require __DIR__ . '/../templates/header.php';
?>
<h1 class="h3 mb-4">Crear abonado</h1>
<?php require __DIR__ . '/../templates/abonado_form.php'; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>