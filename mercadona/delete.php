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