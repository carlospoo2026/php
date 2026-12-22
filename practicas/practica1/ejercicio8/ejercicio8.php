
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
    <title>Ejercicio 8 - Tarjeta de aviso</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="tarjeta <?= $tipo ?>"
     style="width: <?= $ancho ?>px;">

    <h3><?= $titulo ?></h3>

    <p><?= $texto ?></p>

</div>

<p>Ancho asignado: <?= $ancho ?> píxeles</p>

</body>
</html>
