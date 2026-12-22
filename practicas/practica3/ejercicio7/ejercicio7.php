
<?php 
$dia = 15;
$mes = "Noviembre";
$anio = 2026;
$ciudad = "Santander";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio7.css">
    <title>ejercicio7</title>
</head>
<body>

<div>
    <p><?= "Con puntos: " . $dia . "." . $mes . "." . $anio . " - " . $ciudad; ?></p>

    <p><?= "Con comas: " . $dia . ", " . $mes . ", " . $anio . " - " . $ciudad; ?></p>
</div>

</body>
</html>
