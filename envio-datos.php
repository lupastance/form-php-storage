<?php
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $mensaje = $_POST["mensaje"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        Método 🔷 PHP
    </h1>
    <p>
       <b>Nombre</b>: <?php echo $nombre ?>
    </p>
    <hr>
    <p>
        <b>Apellidos</b>: <?php echo $apellidos ?>
    </p>
    <hr>
    <p>
        <b>Mensaje</b>: <?php echo $mensaje ?>
    </p>
    <hr>

    <h1>
        Método 🔰 LocalStorage
    </h1>
    <p id="nombre">
        <b>Nombre</b>: 
    </p>
    <p id="apellidos">
        <b>Apellidos</b>: 
    </p>
    <p id="mensaje">
        <b>Mensaje</b>: 
    </p>
    <script src="script/recibir-datos.js"></script>
</body>
</html>