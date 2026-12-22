
<?php

$tipo = "aviso";
$ancho = 420;
$titulo = "Aviso importante";
$texto = "La práctica 02 se entrega el viernes.";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio8.css">
    <title>Ejercicio 8</title>
</head>

<body>

    <div class="card <?= $tipo ?>" style="width: <?= $ancho ?>px;">

        <h3><?= $titulo ?></h3>

        <p><?= $texto ?></p>

        <small>Ancho asignado: <?= $ancho ?> píxeles</small>

    </div>

</body>

</html>
