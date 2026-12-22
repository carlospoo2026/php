<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio7.css">
    <title>ejercicio7</title>
</head>
<body>
    
<?php 
$ancho=340;
$colorFondo="#E8F5EE";
$colorBorde="#167D57";
$texto="Esta tarjeta esta estilizada  con variables de php";

?>
<div class="card" style="width: <?= $ancho ?>px; background-color: <?= $colorFondo ?>; border: 2px solid <?= $colorBorde ?>;">

    <h3 style="color: <?= $colorBorde ?>;">Tarjeta Dinámica</h3>

    <p><?= $texto ?></p>

    <small>Ancho asignado: <?= $ancho ?> píxeles</small>

</div>
</body>
</html>