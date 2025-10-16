<?php
    $host= "localhost";
    $db = "Vehiculos";
    $user = "root";
    $pass = "";

    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=UTF8",$user,$pass);
    $pdo -> SetAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>