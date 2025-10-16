<?php
require "conexion.php";

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$telefono = $_POST["telefono"];
$dni = $_POST["dni"];
$vehiculo = $_POST["vehiculo"];
$stmt = $pdo->prepare("INSERT INTO owner (nombre, apellido, telefono, dni, vehiculo) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$nombre, $apellido, $telefono, $dni, $vehiculo]);
header("Location: index.php");
exit;
?>
