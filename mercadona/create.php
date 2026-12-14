<!DOCTYPE html>
<html lang="es">
<body>
    <form action="store.php" method="post">
        <input type="text" name="direccion" required placeholder="Direccion">
        <input type="text" name="localidad" required placeholder="Localidad">
        <input type="date" name="fecha_apertura" required>
        <input type="text" name="encargado" required placeholder="Encargado">
        <input type="text" name="telefono" placeholder="Telefono">
        <input type="number" step="0.001" name="ingreso_anual" placeholder="Ingreso Anual">
        <button type="submit">Guardar</button>
    </form>
</body>
</html>