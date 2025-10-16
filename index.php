<?php
require "conexion.php";

$stmt = $pdo->query("SELECT * FROM owner");
$dataVehiculo = $stmt -> fetchAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dueños</title>
</head>
<body>
    <header class="cabeza">
        <h1>Informacion de dueños de autos</h1>
        <a class="nuevo" href="Crear.php">Nuevo</a>
    </header>
    <div class="vacio">
        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quibusdam dignissimos praesentium assumenda at, unde magni repellendus tempore dolor nihil, itaque veritatis nostrum voluptatibus explicabo delectus culpa exercitationem distinctio, repudiandae vitae. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Alias nulla perspiciatis amet debitis, aut eligendi molestiae! Rem suscipit harum perferendis illum quo magni ratione modi vero placeat, iure eaque cupiditate? <br>
        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Dolore nihil, natus numquam facere, molestiae laboriosam quis commodi quo quasi nobis ratione possimus facilis doloremque. Ipsam enim ducimus possimus autem temporibus!
    </div>
    <?php foreach($dataVehiculo as $autos): ?>
        <div class="owner">
            <h2><?= $autos["nombre"] ?> <?= $autos["apellido"] ?></h2>
            <p> Telefono <?= $autos["telefono"] ?></p>
            <p> DNI <?= $autos["dni"] ?></p>
            <p><?= $autos["vehiculo"] ?></p>

            <a href="Editar.php?id=<?= $autos["id"]?>">Editar</a>
            <a href="Eliminar.php?id=<?= $autos["id"]?>">Eliminar</a>
        </div>
    <?php endforeach; ?>
</body>
<style>
    .cabeza{
        top: 0;
        left: 0;
        width:100%;
        background-color: rgb(241, 126, 241);
        display: flex;
        flex-direction: row;
        pad: 10px;
        justify-content: center;
        align-items:center;
        position: fixed;
        
    }

    header a {
        position: absolute;
        right: 20px;
        color: black;
        text-decoration: none;
    }
    .vacio{
        color: white;
    }

    .nuevo{
        height: 16px;
        justify-content: left;
    }
    

    .owner{
        margin: 10px;
        padding: 5px;
        background-color:rgb(117, 201, 117);
        border-radius: 6px;
        width: 200px;
    }
    a{
        margin: 5px;
        padding: 4px;
        background-color: white;
        border-radius: 3px;
        text-decoration: none;
        color: black
    }
</style>
</html>