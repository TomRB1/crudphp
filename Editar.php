<?php
require "conexion.php";

$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT id, nombre, apellido, telefono, dni, vehiculo FROM owner WHERE id = ?");
$stmt-> execute([$id]);
$datos = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    <form action="Actualizar.php" method="POST">
        <input type="text" hidden name="id" value=<?= $datos["id"]?>>
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" value=<?= $datos["nombre"] ?>> <br>
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" value=<?= $datos["apellido"] ?>> <br>
        <label for="telefono">Telefono</label>
        <input type="text" name="telefono" value=<?= $datos["telefono"] ?>> <br>
        <label for="dni">DNI</label>
        <input type="text" name="dni" value=<?= $datos["dni"] ?>> <br>
        <label for="vehiculo">Vehiculo</label>
        <input type="text" name="vehiculo" value=<?= $datos["vehiculo"] ?>> <br>
        <input type="submit">
    </form>
</body>
<style>
    form{
        background-color: rgb(117,201,117);
        margin:10px;
        padding: 10px;
        border-radius:7px;
    }
</style>
</html>