<form method="post" novalidate>
    <?= csrf_field() ?>
    <?php
    $fields = [
        'dni' => ['DNI', 'text'],
        'nombre' => ['Nombre', 'text'],
        'apellidos' => ['Apellidos', 'text'],
        'direccion' => ['Dirección', 'text'],
        'email' => ['eMail', 'email'],
        'fechaNacimiento' => ['Fecha de Nacimiento', 'date'],
    ];
    ?>
    <?php foreach ($fields as $name => [$label, $type]): ?>
        <div class="mb-3">
            <label for="<?= $name ?>" class="form-label"><?= $label ?></label>
            <input type="<?= $type ?>" name="<?= $name ?>" id="<?= $name ?>"
                   value="<?= e($abonado[$name]) ?>"
                   class="form-control<?= isset($errors[$name]) ? ' is-invalid' : '' ?>">
            <?php if (isset($errors[$name])): ?>
                <div class="invalid-feedback"><?= e($errors[$name]) ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary"><?= e($submit_label) ?></button>
    <a class="btn btn-outline-secondary" href="index.php">Volver al listado</a>
</form>
