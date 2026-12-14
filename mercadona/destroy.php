<?php
if (!isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword');
$stmt = $pdo->prepare("DELETE FROM mercadona WHERE id = ?");
$stmt->execute([$_POST['id']]);
header('Location: index.php');
exit;
?>
<!DOCTYPE html>
<html lang="es">
<body>
    <form action="destroy.php" method="post">
        <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
        <h1>Confirmar borrado</h1>
        <button type="submit">Borrar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>