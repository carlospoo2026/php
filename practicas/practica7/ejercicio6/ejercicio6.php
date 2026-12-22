<?php

$tipo = "senior";
$entradas = 3;
$dia = "miercoles";

$precio = match ($tipo) {
    "adulto" => 9.00,
    "infantil" => 6.00,
    "senior" => 5.50,
    default => 9.00,
};

$descuento = ($dia == "miercoles") ? 50 : 0;

$total = ($entradas * $precio * (100 - $descuento)) / 100;

$aviso = ($descuento > 0) ? "ok" : "aviso";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6 - Entradas de cine</title>

    <link rel="stylesheet" href="ejercicio6.css">


</head>

<body>

    <div class="contenedor">

        <h1>Ejercicio 6 · Comprobación</h1>

        <p><strong>Tipo de entrada:</strong> <?= $tipo ?></p>

        <p><strong>Número de entradas:</strong> <?= $entradas ?></p>

        <p><strong>Día:</strong> <?= $dia ?></p>

        <p><strong>Precio por entrada:</strong> <?= number_format($precio, 2, ',', '.') ?> €</p>

        <h2>Total: <?= number_format($total, 2, ',', '.') ?> €</h2>

        <div class="<?= $aviso ?>">
            <?= ($aviso == "ok") ? "Día del espectador" : "Sin descuento" ?>
        </div>

    </div>

</body>

</html>