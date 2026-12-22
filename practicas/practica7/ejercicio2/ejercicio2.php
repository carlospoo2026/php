<?php

$producto = htmlspecialchars($_GET['producto']);
$unidades = $_GET['unidades'];
$precio = $_GET['precio'];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen del pedido</title>
    <link rel="stylesheet" href="ejercicio2.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Resumen del pedido</h1>

        <p class="mensaje">
            <?php
            echo "Has pedido " . $unidades . " unidades de <strong>" . $producto . "</strong>";
            ?>
        </p>

        <div class="resultado">
            <?php
            $total = $unidades * $precio;
            echo "Total: " . number_format($total, 2, ',', '.') . " €";
            ?>
        </div>

    </div>

</body>

</html>