<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$search = trim((string) ($_GET['last_name'] ?? ''));
$abonados = find_abonados($search);
$title = $search === '' ? 'Lista de abonados' : 'Lista de abonados (' . $search . ')';

require __DIR__ . '/../templates/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><?= e($title) ?></h1>
    <a href="create.php" class="btn btn-primary">Crear abonado</a>
</div>

<form method="get" class="row g-2 mb-4">
    <div class="col-auto">
        <input type="text" name="last_name" value="<?= e($search) ?>" placeholder="Buscar por apellido" class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Ver resultados</button>
    </div>
</form>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($abonados as $abonado): ?>
        <tr>
            <td><?= e($abonado['numSocio']) ?></td>
            <td><?= e($abonado['nombre']) ?></td>
            <td><?= e($abonado['apellidos']) ?></td>
            <td><?= e($abonado['email']) ?></td>
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= e($abonado['numSocio']) ?>">Editar</a>
                <form method="post" action="delete.php" onsubmit="return confirm('¿Seguro que quieres borrar a este abonado?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($abonado['numSocio']) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if ($abonados === []): ?>
        <tr>
            <td colspan="6" class="text-center text-muted">No hay abonados que mostrar.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../templates/footer.php'; ?>