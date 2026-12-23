<?php

$nombre = htmlspecialchars($_POST['nombre']);
$curso = htmlspecialchars($_POST['curso']);
$edad = htmlspecialchars($_POST['edad']);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos</title>
    <link rel="stylesheet" href="ejercicio4.css">
</head>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos recibidos</title>
    <link rel="stylesheet" href="ejercicio4.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Datos recibidos por POST</h1>

        <p class="mensaje">
            <strong><?= $nombre ?></strong> (<?= $edad ?> años) se apunta a <?= $curso ?>
        </p>

        <p class="aviso">
            Los datos viajan en la petición, no en la URL.
        </p>

    </div>

</body>

</html>