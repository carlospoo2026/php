<?php

$servidor = "Apache 2.4 (Laragon)";
$versionPHP = phpversion();
$docente = "Ramon Abramo";
$centro = "ALPE Formacion";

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
        <caption>Tabla De Datos Tecnicos</caption>

        <tr>

            <th>Servidor</th>
            <th>Version</th>
            <th>Docente</th>
            <th>Centro</th>

        </tr>
        <tr>

            <td><?= $servidor ?></td>
            <td><?= $versionPHP ?></td>
            <td><?= $docente ?></td>
            <td><?= $centro ?></td>

        </tr>




    </table>
</body>

</html>