
<?php

define("BIBLIOTECA", "Biblioteca Municipal");

const DIAS_PRESTAMO = 15;
const MULTA_DIA = 0.50;

$diasRetraso = 4;

$multaTotal = $diasRetraso * MULTA_DIA;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12 - Préstamo de libros</title>

    <link rel="stylesheet" href="style.css">

    
</head>
<body>

<div class="ficha">

    <h3>Préstamo de libros</h3>

    <p>Biblioteca:
        <strong class="dato"><?= BIBLIOTECA ?></strong>
    </p>

    <p>Días de préstamo:
        <strong class="dato"><?= DIAS_PRESTAMO ?></strong>
    </p>

    <p>Multa por día:
        <strong class="dato">
            <?= number_format(MULTA_DIA, 2, ',', '.') ?> €
        </strong>
    </p>

    <p>Días de retraso:
        <strong class="dato"><?= $diasRetraso ?></strong>
    </p>

    <p>Multa total:
        <strong class="dato multa">
            <?= number_format($multaTotal, 2, ',', '.') ?> €
        </strong>
    </p>

</div>

</body>
</html>
