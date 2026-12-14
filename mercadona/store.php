<?php
$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword');
$sql = "INSERT INTO mercadona (direccion, localidad, fecha_apertura, encargado, telefono, ingreso_anual) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['direccion'], 
    $_POST['localidad'], 
    $_POST['fecha_apertura'], 
    $_POST['encargado'], 
    $_POST['telefono'], 
    $_POST['ingreso_anual']
]);
header('Location: index.php');
exit;
?>