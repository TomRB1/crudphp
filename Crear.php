<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar</title>
</head>
<body>
    <h1>Nuevo dueño</h1>

    <form action="Guardar.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="text" name="apellido" placeholder="Apellido" required><br>
        <input type="text" name="telefono" placeholder="Teléfono" required><br>
        <input type="text" name="dni" placeholder="DNI" required><br>
        <input type="text" name="vehiculo" placeholder="Vehículo" required><br>
        <button type="submit">Guardar</button>
    </form>

    <a href="index.php">Volver</a>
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
