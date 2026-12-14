<?php

declare(strict_types=1);

function find_abonados(string $last_name = ''): array
{
    $sql = 'SELECT numSocio, dni, nombre, apellidos, direccion, fechaNacimiento, email FROM abonados';
    $params = [];

    if ($last_name !== '') {
        $sql .= ' WHERE apellidos LIKE :apellidos';
        $params['apellidos'] = '%' . addcslashes($last_name, '%_\\') . '%';
    }

    $statement = db()->prepare($sql . ' ORDER BY numSocio');
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_abonado(int $id): ?array
{
    $statement = db()->prepare('SELECT numSocio, dni, nombre, apellidos, direccion, fechaNacimiento, email FROM abonados WHERE numSocio = :id');
    $statement->execute(['id' => $id]);

    return $statement->fetch() ?: null;
}

function create_abonado(array $data): void
{
    $statement = db()->prepare(
        'INSERT INTO abonados (dni, nombre, apellidos, direccion, fechaNacimiento, email) VALUES (:dni, :nombre, :apellidos, :direccion, :fechaNacimiento, :email)'
    );
    $statement->execute($data);
}

function update_abonado(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE abonados SET dni = :dni, nombre = :nombre, apellidos = :apellidos, direccion = :direccion, fechaNacimiento = :fechaNacimiento, email = :email WHERE numSocio = :id'
    );
    $statement->execute($data + ['id' => $id]);
}

function delete_abonado(int $id): void
{
    $statement = db()->prepare('DELETE FROM abonados WHERE numSocio = :id');
    $statement->execute(['id' => $id]);
}

