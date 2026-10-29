<?php

// Esta pagina recibe los datos de un modulo nuevo
// Los lee y los utiliza para insertarlos
// en la tabla de base de datos

// A esta pagina se llega con POST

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

    // Comprobar que llegan todos los datos obligatorios

    if (!isset($_POST['nombre']) ||
        !isset($_POST['abreviatura']) ||
        !isset($_POST['creditos']) ||
        !isset($_POST['horassemanales'])) {

        header('Location: error.php');
        exit;
    }

    // Recoger los datos del formulario

    $nombre = $_POST['nombre'];
    $abreviatura = $_POST['abreviatura'];
    $creditos = $_POST['creditos'];
    $horassemanales = $_POST['horassemanales'];

    if ($horassemanales == '') {
        $horassemanales = null;
    }

    // Sentencia preparada para evitar inyecciones SQL

    $sql = "INSERT INTO modulos
                (nombre, abreviatura, creditos, horassemanales)
                VALUES
                (:nombre, :abreviatura, :creditos, :horassemanales);";

    $sentencia_preparada = $pdo->prepare($sql);

    $datos = [
        'nombre' => $nombre,
        'abreviatura' => $abreviatura,
        'creditos' => $creditos,
        'horassemanales' => $horassemanales
    ];

    $sentencia_preparada->execute($datos);

    // Redireccion a exito

    header('Location: exito.php');

} catch (\Throwable $error) {

    // Redireccion a error

    header('Location: error.php');

}
