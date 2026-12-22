<?php
//declaracion con define
define("nombre", "Ramón Abramo");
define("centro", "ALPE FORMACIÓN");
//declaracion con const
const curso = 2026;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio10.css">
    <title>ejercicio10</title>
</head>

<body>

    <h3>Datos Del Curso</h3>

    <ul>

        <li>Nombre:<?= nombre ?></li>
        <li>Centro:<?= centro ?></li>
        <li>Curso:<?= curso ?></li>

    </ul>
</body>

</html>