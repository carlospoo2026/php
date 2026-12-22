<?php

$dividendo = 50;
$divisor = 7;

$error = null;
$cociente = null;
$resto = null;

if ($divisor === 0) {
    $error = "Error: El divisor no puede ser 0.";
} else {
    $cociente = intdiv($dividendo, $divisor);
    $resto = $dividendo % $divisor;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>División segura</title>
    <link rel="stylesheet" href="ejercicio4.css">
</head>

<body>

    <div class="tarjeta">

        <h1>División segura</h1>

        <?php if ($error !== null): ?>

            <p class="aviso-error"><?= $error ?></p>

        <?php else: ?>

            <p>División: <?= $dividendo ?> / <?= $divisor ?></p>

            <p>
                Cociente entero: <?= $cociente ?> |
                Resto: <?= $resto ?>
            </p>

            <div class="resultado">
                Resultado decimal: <?= number_format($dividendo / $divisor, 2, ',', '.') ?>
            </div>

        <?php endif; ?>

    </div>

</body>

</html>