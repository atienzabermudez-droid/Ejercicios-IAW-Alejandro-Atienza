<?php
$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$stmt = $pdo->prepare("SELECT * FROM mercadona WHERE id = ?");
$stmt->execute([$_GET['id']]);
$row = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <table border="1">
        <tr><td>ID</td><td><?= $row['id'] ?></td></tr>
        <tr><td>Direccion</td><td><?= $row['direccion'] ?></td></tr>
        <tr><td>Localidad</td><td><?= $row['localidad'] ?></td></tr>
        <tr><td>Fecha Apertura</td><td><?= $row['fecha_apertura'] ?></td></tr>
        <tr><td>Encargado</td><td><?= $row['encargado'] ?></td></tr>
        <tr><td>Telefono</td><td><?= $row['telefono'] ?></td></tr>
        <tr><td>Ingreso</td><td><?= $row['ingreso_anual'] ?></td></tr>
    </table>
    <a href="index.php">Volver</a>
</body>
</html>