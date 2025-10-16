<?php
require "conexion.php";

$id = $_GET["id"];
$stmt = $pdo->prepare("DELETE FROM owner WHERE id = ?");
$stmt->execute([$id]);
header("Location: index.php");
exit;

?>