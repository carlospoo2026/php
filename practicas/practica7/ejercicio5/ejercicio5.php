<?php

$cliente = htmlspecialchars($_POST['cliente']);
$producto = htmlspecialchars($_POST['producto']);
$cantidad = htmlspecialchars($_POST['cantidad']);
$horas = $_POST['horas'];
$tarifa = $_POST['tarifa'];

$base = $horas * $tarifa;
$base = number_format($base, 2, '.', ',');

$iva = 21;
$total = $base * (1 + $iva / 100);
$total = number_format($total, 2, '.', ',');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto calculado</title>
    <link rel="stylesheet" href="ejercicio5.css">
</head>

<body>

    <main class="contenedor">

        <h2>Presupuesto calculado</h2>

        <p>Presupuesto para <strong><?= $cliente ?></strong></p>

        <p>Base: <?= $base ?> €</p>

        <p>Con el 21 % de IVA: <?= $total ?> €</p>

    </main>

</body>

</html>