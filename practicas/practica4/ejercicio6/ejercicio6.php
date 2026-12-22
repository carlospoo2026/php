
<?php

$mes = 11;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>La estación del año</title>
    <link rel="stylesheet" href="ejercicio6.css">
</head>

<body>

    <div class="contenedor">

        <h1>La estación del año</h1>

        <p>Mes seleccionado: <?php echo $mes; ?></p>

        <?php

        $estacion = match ($mes) {
            12, 1, 2 => "Invierno",
            3, 4, 5 => "Primavera",
            6, 7, 8 => "Verano",
            9, 10, 11 => "Otoño",
            default => "Mes no válido"
        };

        $color = match ($mes) {
            12, 1, 2 => "#1F5FAE",
            3, 4, 5 => "#167D57",
            6, 7, 8 => "#C4620A",
            9, 10, 11 => "#8A4B1F",
            default => "#B3261E"
        };

        echo "<p>El mes $mes pertenece a: <strong style='color: $color;'>$estacion</strong></p>";

        ?>

    </div>

</body>
</html>
