<?php
$a = 16;
$b = 4;

$suma = $a + $b;
$resta = $a - $b;
$multiplicacion = $a * $b;
$division = $a / $b;
$resto = $a % $b;
$valorAbsoluto = $a;
$raizCuadrada = sqrt($a);
$potencia = $a ** $b;
?>

<?php
$a = 16;
$b = 4;

$suma = $a + $b;
$resta = $a - $b;
$multiplicacion = $a * $b;
$division = $a / $b;
$resto = $a % $b;
$valorAbsoluto = abs($a);
$raizCuadrada = sqrt($a);
$potencia = $a ** $b;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operaciones matemáticas PHP</title>
    <link rel="stylesheet" href="ejercicio1.css">
</head>

<body>

    <main class="contenedor">
        <h1>Operaciones matemáticas</h1>

        <p class="datos">
            Valor de A: <strong><?= $a ?></strong>
            <span>|</span>
            Valor de B: <strong><?= $b ?></strong>
        </p>

        <table>
            <tr>
                <th>Operación</th>
                <th>Resultado</th>
            </tr>
            <tr>
                <td>Suma</td>
                <td><?= $suma ?></td>
            </tr>
            <tr>
                <td>Resta</td>
                <td><?= $resta ?></td>
            </tr>
            <tr>
                <td>Multiplicación</td>
                <td><?= $multiplicacion ?></td>
            </tr>
            <tr>
                <td>División</td>
                <td><?= $division ?></td>
            </tr>
            <tr>
                <td>Resto</td>
                <td><?= $resto ?></td>
            </tr>
            <tr>
                <td>Valor absoluto</td>
                <td><?= $valorAbsoluto ?></td>
            </tr>
            <tr>
                <td>Raíz cuadrada</td>
                <td><?= $raizCuadrada ?></td>
            </tr>
            <tr>
                <td>Potencia</td>
                <td><?= $potencia ?></td>
            </tr>
        </table>
    </main>

</body>

</html>