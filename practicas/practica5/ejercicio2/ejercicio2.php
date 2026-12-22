
<?php

define('IVA_HOSTELERIA', 10);

$cafes = 4;
$precioCafe = 1.40;

$tostadas = 2;
$precioTostada = 2.20;

$subtotal = ($cafes * $precioCafe) + ($tostadas * $precioTostada);
$iva = $subtotal * IVA_HOSTELERIA / 100;
$total = $subtotal + $iva;

$regalo = $total >= 10
    ? "Un chupito de la casa"
    : "Sin regalo esta vez";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de la cafetería</title>
    <link rel="stylesheet" href="ejercicio2.css">
</head>

<body>

    <div class="contenedor">

        <h1>Ticket de la cafetería</h1>

        <table>

            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>

            <tr>
                <td>Cafés (<?= $cafes ?>)</td>
                <td><?= number_format($cafes * $precioCafe, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Tostadas (<?= $tostadas ?>)</td>
                <td><?= number_format($tostadas * $precioTostada, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Subtotal</td>
                <td><?= number_format($subtotal, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>IVA (<?= IVA_HOSTELERIA ?> %)</td>
                <td><?= number_format($iva, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td><strong>Total</strong></td>
                <td><strong><?= number_format($total, 2, ',', '.') ?> €</strong></td>
            </tr>

        </table>

        <p class="regalo">
            Regalo: <?= $regalo ?>
        </p>

    </div>

</body>
</html>
