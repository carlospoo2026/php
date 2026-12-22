<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio6.css">
    <title>ejercicio6</title>
    <?php 

define("PI", 3.14159265);
const VUELTAS = 3;
$radio=15;

$diametro = $radio * 2;
$perimetro = 2 * PI * $radio;
$area = PI * $radio ** 2;
?>
</head>
<body>

<div class="card">
    <h3>Pista Circular (RADIO = 25m)</h3>
    <p>Diametro: <?= $diametro ?>m</p>
    <p>Perimetro: <?= $perimetro ?>m</p>
    <p>Area: <?= $area ?>m²</p>
</div>
    
</body>
</html>