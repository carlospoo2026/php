
<?php

const IVA = 21;

$portatiles = 2;
$precioPortatil = 549;

$ratones = 5;
$precioRaton = 12.50;

$monitores = 2;
$precioMonitor = 139;

$subtotal = ($portatiles * $precioPortatil)
          + ($ratones * $precioRaton)
          + ($monitores * $precioMonitor);

$descuento = $subtotal > 1000
    ? $subtotal * 0.10
    : 0;

$base = $subtotal - $descuento;
$importeIva = $base * IVA / 100;
$total = $base + $importeIva;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto de material informático</title>
    <link rel="stylesheet" href="ejercicio3.css">
</head>

<body>

    <div class="contenedor">

        <h1>Presupuesto de material informático</h1>

        <table>

            <tr>
                <th>Concepto</th>
                <th>Unidades</th>
                <th>Precio</th>
                <th>Importe</th>
            </tr>

            <tr>
                <td>Portátiles</td>
                <td><?= $portatiles ?></td>
                <td><?= number_format($precioPortatil, 2, ',', '.') ?> €</td>
                <td><?= number_format($portatiles * $precioPortatil, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Ratones</td>
                <td><?= $ratones ?></td>
                <td><?= number_format($precioRaton, 2, ',', '.') ?> €</td>
                <td><?= number_format($ratones * $precioRaton, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Monitores</td>
                <td><?= $monitores ?></td>
                <td><?= number_format($precioMonitor, 2, ',', '.') ?> €</td>
                <td><?= number_format($monitores * $precioMonitor, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td colspan="3">Subtotal</td>
                <td><?= number_format($subtotal, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td colspan="3">Descuento (10 %)</td>
                <td><?= number_format($descuento, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td colspan="3">Base imponible</td>
                <td><?= number_format($base, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td colspan="3">IVA (<?= IVA ?> %)</td>
                <td><?= number_format($importeIva, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?= number_format($total, 2, ',', '.') ?> €</strong></td>
            </tr>

        </table>

    </div>

</body>
</html>
