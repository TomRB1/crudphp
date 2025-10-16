<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require "conexion.php";

if ($_POST) {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $telefono = $_POST["telefono"];
    $dni = $_POST["dni"];
    $vehiculo = $_POST["vehiculo"];

    $stmt = $pdo->prepare("UPDATE owner SET nombre = ?, apellido = ?, telefono = ?, dni = ?, vehiculo = ? WHERE id = ?");
    $ok = $stmt->execute([$nombre, $apellido, $telefono, $dni, $vehiculo, $id]);


    if ($ok) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error al actualizar los datos.";
    }
} else {
    echo "No se recibieron datos por POST.";
}
?>
