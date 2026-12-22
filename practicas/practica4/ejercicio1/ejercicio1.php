<?php

$asistencias = 75;
$notaExamen = 8.0;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Resultado del curso</title>
</head>
<body>

    <div class="tarjeta">

        <h1>Evaluación del curso</h1>

        <div class="datos">
            <div>Asistencias: <?php echo $asistencias; ?>%</div>

            <div>Nota del examen: <?php echo $notaExamen; ?></div>
        </div>

        <div class="resultado">
            <?php
            if ($asistencias >= 80 && $notaExamen >= 5) {
                echo "<div class='ok'>¡Promociona el curso!</div>";
            } else {
                echo "<div class='ko'>No promociona (requisito no superado).</div>";
            }
            ?>
        </div>

    </div>

</body>
</html>