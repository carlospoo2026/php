<?php

$capitalInicial = 1000.00;
$interesAnual = 3.5;
$anios = 5;

$capitalFinal = $capitalInicial * pow(1 + $interesAnual / 100, $anios);
$interesesGanados = $capitalFinal - $capitalInicial;
$rentabilidad = round($interesesGanados / $capitalInicial * 100, 2);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Interés Compuesto</title>
    <link rel="stylesheet" href="ejercicio3.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Calculadora de interés compuesto</h1>

        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Valor</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Capital inicial</td>
                    <td class="valor"><?= number_format($capitalInicial, 2, ',', '.') ?> €</td>
                </tr>

                <tr>
                    <td>Interés anual</td>
                    <td class="valor"><?= $interesAnual ?> %</td>
                </tr>

                <tr>
                    <td>Años</td>
                    <td class="valor"><?= $anios ?></td>
                </tr>

                <tr>
                    <td>Capital final</td>
                    <td class="valor"><?= number_format($capitalFinal, 2, ',', '.') ?> €</td>
                </tr>

                <tr>
                    <td>Intereses ganados</td>
                    <td class="valor"><?= number_format($interesesGanados, 2, ',', '.') ?> €</td>
                </tr>

                <tr>
                    <td>Rentabilidad</td>
                    <td class="valor"><?= number_format($rentabilidad, 2, ',', '.') ?> %</td>
                </tr>
            </tbody>
        </table>

    </div>

</body>

</html>