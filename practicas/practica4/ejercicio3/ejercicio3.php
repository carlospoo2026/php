
<?php

$nota = 7.2;
$asistencias = 90;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Calificación final</title>
    <link rel="stylesheet" href="ejercicio3.css">
</head>

<body>

    <div class="contenedor">

        <h1>Calificación final</h1>

        <p>Nota: <?php echo $nota; ?></p>

        <p>Asistencia: <?php echo $asistencias; ?> %</p>

        <?php

        if ($asistencias < 80) {

            echo "<p class='ko'>Sin derecho a evaluación</p>";

        } elseif ($nota >= 9) {

            echo "<p class='ok'>Sobresaliente</p>";

        } elseif ($nota >= 7) {

            echo "<p class='ok'>Notable</p>";

        } elseif ($nota >= 5) {

            echo "<p class='aviso'>Aprobado</p>";

        } else {

            echo "<p class='ko'>Suspenso</p>";

        }

        ?>

    </div>

</body>
</html>
