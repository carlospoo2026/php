<?php

$nombre = htmlspecialchars($_GET['nombre']);
$edad = htmlspecialchars($_GET['edad']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos</title>
    <link rel="stylesheet" href="ejercicio1.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Datos recibidos por GET</h1>

        <p class="mensaje">
            Hola, <strong><?= $nombre ?></strong>
        </p>

        <p class="mensaje">
            Tienes <?= $edad ?> años
        </p>

        <p class="aviso">
            Los datos han viajado por la dirección (la URL).
        </p>

    </div>

</body>

</html>