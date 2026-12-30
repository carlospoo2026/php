<?php
$alumno = $_POST['alumno'];
$nota1 = $_POST['nota1'];
$nota2 = $_POST['nota2'];
$nota3 = $_POST['nota3'];
$media = ($nota1 + $nota2 + $nota3) / 3;
$media = number_format($media, 2, ',', '.');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletín de notas</title>
    <link rel="stylesheet" href="ejercicio6.css">
</head>

<body>
    <main class="contenedor">

        <h2>Boletin</h2>

        <p>Alumno: <strong><?= $alumno ?></strong></p>

        <p>Notas: <?= $nota1 ?>, <?= $nota2 ?>, <?= $nota3 ?> - Media: <strong><?= $media ?> </strong></p>


    </main>
</body>

</html>