
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ejercicio3</title>
    <link rel="stylesheet" href="ejercicio3.css">
</head>

<body>

   <?php
   
   $titulo = "El Señor De Los Anillos";
   $anio = 2001;
   $nota = 8.8;
   $vista = false;
   ?>

   <div class="card">

       <h2>Ficha de Película</h2>

       <p>Título: <strong><?= $titulo ?></strong></p>

       <p>Año: <strong><?= $anio ?></strong></p>

       <p>Nota: <strong><?= $nota ?> / 10</strong></p>

       <p>Estado: <strong><?= $vista ? 'Vista' : 'Pendiente de ver' ?></strong></p>

   </div>

</body>

</html>
