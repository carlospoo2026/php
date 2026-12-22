
<?php

$socio = "Carlos Pérez";
$plan = "premium";
$esAntiguo = false;
$edad = 67;

switch ($plan) {
    case "basico":
        $cuota = 25;
        break;

    case "premium":
        $cuota = 45;
        break;

    default:
        $cuota = 60;
}

$descuento = ($esAntiguo || $edad >= 65) ? 10 : 0;

$importeDescuento = $cuota * $descuento / 100;
$total = $cuota - $importeDescuento;

if ($descuento > 0) {
    $clase = "ok";
    $mensaje = "Descuento del $descuento % aplicado";
} else {
    $clase = "aviso";
    $mensaje = "Sin descuento";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio5.css">
    <title>Cuota del gimnasio</title>
</head>

<body>

    <div class="contenedor">

        <h1>Cuota del gimnasio</h1>

        <table>

            <tr>
                <th>Concepto</th>
                <th>Información</th>
            </tr>

            <tr>
                <td>Socio</td>
                <td><?= $socio ?></td>
            </tr>

            <tr>
                <td>Plan</td>
                <td><?= $plan ?></td>
            </tr>
            <tr>
                <td>Cuota base</td>
                <td><?= number_format($cuota, 2, ',', '.') ?> €</td>
            </tr>

            <tr>
                <td>Descuento</td>
                <td><?= $descuento ?> %</td>
            </tr>

            <tr>
                <td><strong>Total a Pagar</strong></td>
                <td><strong><?= number_format($total, 2, ',', '.') ?> €</strong></td>
            </tr>

        </table>

        <p class="<?= $clase ?>">
            <?= $mensaje ?>
        </p>

    </div>

</body>
</html>
