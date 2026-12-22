<?php $segundos = 3725;
$horas = null;
$minutos = null;
$segundosSueltos = null;
if ($segundos < 0) {
    echo "Error";
} else {
    $horas = intdiv($segundos, 3600);
    $minutos = intdiv($segundos % 3600, 60);
    $segundosSueltos = $segundos % 60;
}  ?>


<!DOCTYPE html>

<html lang="es">



<head>
    &#x20;
    <meta charset="UTF-8">
    &#x20;
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    &#x20; <title>Conversor de segundos\</title>
    &#x20;
    <link rel="stylesheet" href="ejercicio6.css">
</head>


<body>

    <div class="tarjeta">

        <h1>Conversor de segundos</h1>

        <?php if ($segundos < 0): ?>

            <p class="aviso-error">Error: No se pueden introducir segundos negativos.</p>

        <?php else: ?>

            <p>Segundos iniciales: <?= $segundos ?></p>

            <p>Horas: <?= $horas ?></p>

            <p>Minutos: <?= $minutos ?></p>

            <p>Segundos restantes: <?= $segundosSueltos ?></p>

            <div class="resultado">
                Tiempo total: <?= $horas ?> h <?= $minutos ?> min <?= $segundosSueltos ?> s
            </div>

        <?php endif; ?>

    </div>
</body>


</html>