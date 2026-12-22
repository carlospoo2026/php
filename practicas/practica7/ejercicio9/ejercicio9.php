
<?php

// Constante
const SEG_SOCIAL = 6.35;

// Datos
$bruto = 1800.00;

// Tipo de IRPF
$tipoIRPF = match (true) {
    $bruto >= 2500 => 24,
    $bruto >= 1500 => 15,
    $bruto >= 1000 => 10,
    default => 2
};

// Retenciones
$seguridadSocial = $bruto * SEG_SOCIAL / 100;
$irpf = $bruto * $tipoIRPF / 100;

// Salario neto
$neto = $bruto - $seguridadSocial - $irpf;

// Ternario para el color
$color = $neto >= 1400 ? "green" : "red";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9 - Nómina simplificada</title>

    <link rel="stylesheet" href="ejercicio9.css">

    
</head>
<body>

    <main class="contenedor">

        <h1>Ejercicio 9 · La nómina simplificada</h1>

        <h2>Datos de la nómina</h2>

        <table>
            <tr>
                <th>Concepto</th>
                <th>Importe</th>
            </tr>

            <tr>
                <td>Salario bruto</td>
                <td>
                    <?php echo number_format($bruto, 2, ',', '.'), " €"; ?>
                </td>
            </tr>

            <tr>
                <td>Seguridad Social (6,35 %)</td>
                <td>
                    <?php echo "-", number_format($seguridadSocial, 2, ',', '.'), " €"; ?>
                </td>
            </tr>

            <tr>
                <td>IRPF (<?= $tipoIRPF ?> %)</td>
                <td>
                    <?php echo "-", number_format($irpf, 2, ',', '.'), " €"; ?>
                </td>
            </tr>
        </table>

        <div class="neto" style="color: <?= $color ?>;">
            <strong>Salario neto:</strong>

            <?php echo number_format($neto, 2, ',', '.'), " €"; ?>
        </div>

    </main>

</body>
</html>
