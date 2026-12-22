<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio5.css">
    <title>ejercicio5</title>
</head>
<body>
    
<?php 

define("PI", 3.14159265);
$radio=15;

$diametro = $radio * 2;
$perimetro = 2 * PI * $radio;
$area = PI * $radio ** 2;
?>

<div class="card">
<h3>Mi Pizza Redonda (Radio=15cm)</h3>

<p>El diametro de la pizza es: <strong><?= number_format($diametro, 2) ?>cm</strong></p>
<p>El perimetro de la pizza es: <strong><?= number_format($perimetro, 2) ?>cm</strong></p>
<p>El area de la pizza es: <strong><?= number_format($area, 2) ?>cm²</strong></p>
</div>
</body>
</html>