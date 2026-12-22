<?php
$nombre = "Laura Garcia";
$edad = 28;
$estatura = 1.72;
$matriculado = true;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio1.css">
    <title>ejercicio1</title>
</head>

<body>
    <table>

        <caption>Ficha Del Alumno</caption>
        <tr>

            <th>Nombre</th>
            <th>Edad</th>
            <th>Estatura</th>
            <th>Estado De Matricula</th>
        </tr>
        <tr>

            <td><?= $nombre ?></td>
            <td><?= $edad ?></td>
            <td><?= $estatura ?></td>
            <td><?= $matriculado ?></td>
        </tr>

    </table>
</body>

</html>