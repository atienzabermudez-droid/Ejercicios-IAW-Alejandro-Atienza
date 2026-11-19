<?php
$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword');
$pdo->exec("TRUNCATE TABLE mercadona");
$sql = "INSERT INTO mercadona (direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(['Calle Mayor 1', 'Granada', '2020-05-10', 'Paco Gomez', '600123456', 150000.500]);
header('Location: index.php');
exit;
?>