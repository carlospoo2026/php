<?php

$radio = 7;
$perimetro = 2 * pi() * $radio;
$area = pi() * $radio ** 2;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio4.css">
    <title>ejercicio4</title>
</head>

<body>
    <div class="card">

        <p>Radio:<?= $radio ?>cm</p>

        <p>Perimetro: <?= number_format($perimetro, 2) ?>cm</p>

        <p>Area: <?= number_format($area, 2) ?>cm²</p>
    </div>

</body>

</html>