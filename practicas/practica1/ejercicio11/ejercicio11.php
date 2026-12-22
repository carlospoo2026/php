
<?php

define("NOMBRE_TIENDA", "TecnoPlaza");
define("CIUDAD", "Santander");

const IVA = 21;

$precioBase = 100;

$total = $precioBase * (1 + IVA / 100);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11 - Datos de una tienda</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="ficha">

    <h3>Mi Tienda (Guiado)</h3>

    <p>Tienda:
        <strong class="dato"><?= NOMBRE_TIENDA ?></strong>
    </p>

    <p>Ciudad:
        <strong class="dato"><?= CIUDAD ?></strong>
    </p>

    <p>IVA:
        <strong class="dato"><?= IVA ?> %</strong>
    </p>

    <p>Precio base:
        <strong class="dato"><?= number_format($precioBase, 2, ',', '.') ?> €</strong>
    </p>

    <p>Precio con IVA:
        <strong class="dato"><?= number_format($total, 2, ',', '.') ?> €</strong>
    </p>

</div>

</body>
</html>
