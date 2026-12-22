
<?php
$ancho = 340;
$colorFondo = "#E8F5EE";
$colorBorde = "#167D57";
$colorTitulo = "#167D57";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7 - Tarjeta dinámica</title>

    
</head>
<body>

<div class="tarjeta"
     style="width: <?= $ancho ?>px;
            background-color: <?= $colorFondo ?>;
            border: 2px solid <?= $colorBorde ?>;
            color: <?= $colorTitulo ?>;">

    <h3>Tarjeta con estilo dinámico</h3>

    <p>Esta tarjeta utiliza PHP para cambiar sus colores y su ancho.</p>

    <small>Los estilos variables vienen de PHP.</small>

</div>

<p>Ancho asignado: <?= $ancho ?> píxeles</p>

</body>
</html>
