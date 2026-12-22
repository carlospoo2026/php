<?php 

define("NOMBRE_TIENDA", "TecnoPlaza");
define("CIUDAD", "Santander");
const IVA=21;
$precioBase=100;
$total=$precioBase*(1+IVA/100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio11.css">
    <title>ejercicio11</title>
</head>
<body>
    <div class="card">
        <h3>Mi Tienda (Guiado)</h3>
        <p>Tienda: <?php echo NOMBRE_TIENDA; ?></p>
        <p>Ciudad: <?php echo CIUDAD; ?></p>
        <p>Precio Base: <?php echo $precioBase; ?></p>
        <p>IVA Aplicado: <?php echo IVA; ?>%</p>
        <p>Total: <?php echo $total; ?></p>
    </div>
    
</body>
</html>