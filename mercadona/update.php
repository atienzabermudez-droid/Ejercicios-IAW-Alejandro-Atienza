<?php
$pdo = new PDO("mysql:host=mysql;dbname=siga;charset=utf8mb4", 'sigauser', 'sigapassword');
$sql = "UPDATE mercadona SET direccion=?, localidad=?, fecha_apertura=?, encargado=?, telefono=?, ingreso_anual=? WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['direccion'], 
    $_POST['localidad'], 
    $_POST['fecha_apertura'], 
    $_POST['encargado'], 
    $_POST['telefono'], 
    $_POST['ingreso_anual'], 
    $_POST['id']
]);
header('Location: index.php');
exit;
?>