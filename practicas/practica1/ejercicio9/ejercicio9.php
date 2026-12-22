
<?php

$tipo = "error";
$ancho = 300;
$titulo = "Error de conexión";
$texto = "No hemos podido conectar con el servidor. Inténtalo de nuevo.";
$codigo = 503;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9 - Tarjeta de error</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="tarjeta <?= $tipo ?>"
     style="width: <?= $ancho ?>px;">

    <h3><?= $titulo ?></h3>

    <p><?= $texto ?></p>

    <p>Código de error: <strong><?= $codigo ?></strong></p>

</div>

</body>
</html>
