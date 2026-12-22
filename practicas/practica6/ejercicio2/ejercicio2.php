<?php

$ancho = 6;
$alto = 8;
$radio = 5;

// Calcular el rectángulo
$areaRect = $ancho * $alto;
$perimetro = 2 * ($ancho + $alto);
$diagonal = sqrt($ancho ** 2 + $alto ** 2);

// Calcular el círculo
$areaCirculo = round(M_PI * $radio ** 2, 2);
$longitud = round(2 * M_PI * $radio, 2);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculos Geométricos</title>
    <link rel="stylesheet" href="ejercicio2.css">
</head>

<body>

    <div class="tarjeta">
        <h1>Figuras: rectángulo y círculo</h1>

        <table>
            <thead>
                <tr>
                    <th>Figura</th>
                    <th>Concepto</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <!-- Datos iniciales -->
                <tr>
                    <td rowspan="4" class="figura">Rectángulo</td>
                    <td>Ancho</td>
                    <td class="valor"><?= $ancho ?></td>
                </tr>
                <tr>
                    <td>Alto</td>
                    <td class="valor"><?= $alto ?></td>
                </tr>
                <tr>
                    <td>Área</td>
                    <td class="valor"><?= $areaRect ?></td>
                </tr>
                <tr>
                    <td>Perímetro</td>
                    <td class="valor"><?= $perimetro ?></td>
                </tr>
                <tr>
                    <td class="figura">Rectángulo</td>
                    <td>Diagonal</td>
                    <td class="valor"><?= $diagonal ?></td>
                </tr>

                <!-- Círculo -->
                <tr class="separador">
                    <td rowspan="3" class="figura">Círculo</td>
                    <td>Radio</td>
                    <td class="valor"><?= $radio ?></td>
                </tr>
                <tr>
                    <td>Área</td>
                    <td class="valor"><?= number_format($areaCirculo, 2, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Longitud</td>
                    <td class="valor"><?= number_format($longitud, 2, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>