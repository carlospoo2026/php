 <?php
  
  $tipo="error";
  $ancho=300;
  $titulo="Error de conexion";
  $codigo=503;
  $texto="No hemos podido conectar con el servidor.Intentalo de nuevo";
  ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio9.css">
    <title>ejercicio9</title>
</head>
<body>
<div class=<?= $tipo ?> style="width: <?= $ancho ?>px;">    
    
   
    <h4><?= $titulo ?></h4>
    
    <p><?= $texto ?></p>
    <small>Código de error <?= $codigo ?></small>
    
</div>
</body>
</html>