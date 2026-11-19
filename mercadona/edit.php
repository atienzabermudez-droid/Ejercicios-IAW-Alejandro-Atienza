<?php
$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$stmt = $pdo->prepare("SELECT * FROM mercadona WHERE id = ?");
$stmt->execute([$_GET['id']]);
$row = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="text" name="direccion" value="<?= $row['direccion'] ?>" required>
        <input type="text" name="localidad" value="<?= $row['localidad'] ?>" required>
        <input type="date" name="fecha_apertura" value="<?= $row['fecha_apertura'] ?>" required>
        <input type="text" name="encargado" value="<?= $row['encargado'] ?>" required>
        <input type="text" name="telefono" value="<?= $row['telefono'] ?>">
        <input type="number" step="0.001" name="ingreso_anual" value="<?= $row['ingreso_anual'] ?>">
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>