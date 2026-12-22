<?php
// ==========================================
// Práctica 01 - Ejercicio 3: Depuración
// ==========================================

// Declarar variables de nombre
$alumno = "Marta";

/* Declarar variables
de curso */
$curso = "PHP";

# Declarar variable de horas
$horas = 40;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>ejercicio3</title>
</head>

<body>
    <div class="caja">

        <h3 class="titulo">Mi carnet de alumno</h3>

        <p class="desde-html">Carnet Generado con html y php</p>

        <div class="desde-php">

            Alumno: <?= $alumno ?><br>

            Curso: <?= $curso ?>

            <h4 class="segunda">Mis horas</h4>

            <div class="desde-php">
                Dedicación: <?= $horas ?> horas
            </div>

        </div>

    </div>

</body>

</html>