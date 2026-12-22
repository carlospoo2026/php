<?php
$dia = 3;
$mes = "Diciembre";
$anio = 2026;
$ciudad = "Santander";
$aula = "Aula 3";
$evento = "Examen de PHP";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio8.css">
    <title>Ejercicio 8</title>
</head>
<body>

    <div class="evento">

       <p>
    <?php echo "Evento: ", $evento; ?>
</p>

<p>
    <?php echo "Fecha: ", $dia, " de ", $mes, " de ", $anio; ?>
</p>

<p>
    <?php echo "Lugar: ", $aula, " (", $ciudad, ")"; ?>
</p>

    </div>

</body>
</html>