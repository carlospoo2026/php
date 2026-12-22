<?php

$euros = 100;
$personas = 7;

$cadaUno = null;
$sobran = null;
$exacto = null;

if ($personas <= 0) {
    echo "Error tiene que haber al menosuna persona";
} else {
    $cadaUno = intdiv($euros, $personas);
    $sobran = $euros % $personas;
    $exacto = $euros / $personas;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reparto de dinero</title>
    <link rel="stylesheet" href="ejercicio5.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Reparto de dinero</h1>

        <?php if ($personas <= 0): ?>

            <p class="aviso-error">Error: Tiene que haber al menos una persona.</p>

        <?php else: ?>

            <p>Dinero total: <?= $euros ?> €</p>

            <p>Número de personas: <?= $personas ?></p>

            <p>Reparto entero por persona: <?= $cadaUno ?> €</p>

            <p>Dinero sobrante: <?= $sobran ?> €</p>

            <div class="resultado">
                Reparto exacto: <?= number_format($exacto, 2, ',', '.') ?> € por persona
            </div>

        <?php endif; ?>

    </div>

</body>

</html>