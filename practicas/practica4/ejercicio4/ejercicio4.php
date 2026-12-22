
<?php

$dia = 4;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Días de la semana</title>
    <link rel="stylesheet" href="ejercicio4.css">
</head>

<body>

    <div class="contenedor">

        <h1>Días de la semana</h1>

        <p>Número del día: <?php echo $dia; ?></p>

        <?php

        $nombreDia = match ($dia) {
            1 => "Lunes",
            2 => "Martes",
            3 => "Miércoles",
            4 => "Jueves",
            5 => "Viernes",
            6 => "Sábado",
            7 => "Domingo",
            default => "Día no válido"
        };

        echo "<p>El día $dia corresponde a: <strong>$nombreDia</strong></p>";

        ?>

    </div>

</body>
</html>
