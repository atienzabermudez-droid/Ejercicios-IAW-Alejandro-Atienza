<?php

$host     = 'mysql';
$db       = 'siga';
$user     = 'sigauser';
$password = 'sigauser';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    $sql = "INSERT INTO modulos
        (nombre, abreviatura, creditos, horassemanales)
        VALUES
        ('Bases de Datos', 'BD', 6.00, 3),
        ('Sistemas Informaticos', 'SI', 7.00, 5),
        ('Lenguaje de Marcas', 'LM', 5.00, 4),
        ('Servicios de Red', 'SRI', 8.00, 5),
        ('Administracion de Sistemas', 'ASO', 8.00, 5);";

    $pdo->exec($sql);

    echo 'Todos los módulos se han insertado correctamente.';

} catch (\Throwable $error) {
    echo 'Se ha producido un error: ';
    echo $error->getMessage();
}
