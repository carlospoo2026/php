<?php 

define("BIBLIOTECA", "Biblioteca Municipal");
const diaPrestamo=15;
const multaPorDia=0.50;
$diaRetraso=4;
$multaTotal=$diaRetraso * multaPorDia;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio12.css">
    <title>ejercicio12</title>
</head>
<body>
    <div class="card">
        <h3>Préstamo De Libros</h3>
        <p>Biblioteca: <strong><?php echo BIBLIOTECA; ?></strong></p>
        <p>Día de préstamo: <strong><?php echo diaPrestamo; ?></strong></p>
        <p>Multa por día: <strong><?php echo multaPorDia; ?></strong></p>
        <p class="multa">Multa por día: <strong><?php echo multaPorDia; ?> €</strong></p>
<p>Día de retraso: <strong><?php echo $diaRetraso; ?></strong></p>
<p class="multa">Multa total: <strong><?php echo $multaTotal; ?> €</strong></p>
    </div>
</body>
</html>