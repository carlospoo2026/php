
<?php

const IVA = 21;

$unidades = 3;
$precio = 160;

$base = $unidades * $precio;
$importeIva = $base * IVA / 100;
$total = $base + $importeIva;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura de un curso</title>
    <link rel="stylesheet" href="ejercicio1.css">
</head>

<body>

    <div class="contenedor">

        <h1>Factura n.º 2026-045</h1>

        <table>

            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>

            <tr>
                <td>Unidades</td>
                <td><?= $unidades ?></td>
            </tr>

            <tr>
                <td>Precio por unidad</td>
                <td><?= number_format($precio, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Base imponible</td>
                <td><?= number_format($base, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>IVA (<?= IVA ?> %)</td>
                <td><?= number_format($importeIva, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td><strong>Total</strong></td>
                <td><strong><?= number_format($total, 2, ',', '.') ?> €</strong></td>
            </tr>

        </table>

    </div>

</body>
</html>
