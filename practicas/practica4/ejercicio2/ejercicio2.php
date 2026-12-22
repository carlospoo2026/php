
<?php 

$antiguoAlumno = false;
$edad = 23;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Descuento en la matrícula</title>
    <link rel="stylesheet" href="ejercicio2.css">
</head>

<body>

    <div class="contenedor">

        <h1>Descuento en la matrícula</h1>

        <p>Antiguo alumno: <?php echo $antiguoAlumno ? "Sí" : "No"; ?></p>

        <p>Edad: <?php echo $edad; ?> años</p>

        <?php

        if ($antiguoAlumno == true && $edad < 25) {
            echo "<p class='ok'>Descuento del 30% en la matrícula</p>";
        } elseif ($antiguoAlumno == true || $edad < 25) {
            echo "<p class='aviso'>Descuento del 15% en la matrícula</p>";
        } else {
            echo "<p class='ko'>Matrícula a precio normal</p>";
        }

        ?>

    </div>

</body>
</html>
