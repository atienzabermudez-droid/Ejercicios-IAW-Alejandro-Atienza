<?php
require_once 'mercadona.php';

$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$stmt = $pdo->query("SELECT * FROM mercadona");
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <a href="create.php">Crear</a>
    <table border="1">
        <?php while($row = $stmt->fetch()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['direccion'] ?></td>
            <td><?= $row['encargado'] ?></td>
            <td>
                <a href="show.php?id=<?= $row['id'] ?>">Ver</a>
                <a href="edit.php?id=<?= $row['id'] ?>">Editar</a>
                <a href="delete.php?id=<?= $row['id'] ?>">Borrar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>