
<?php

define("DOCENTE", "Ramón Abramo");
define("CENTRO", "ALPE Formación");
const ANIO_CURSO = 2026;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10 - Datos del curso</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="ficha">

    <h3>Datos del curso</h3>

    <p>Docente:
        <strong class="dato"><?= DOCENTE ?></strong>
    </p>

    <p>Centro:
        <strong class="dato"><?= CENTRO ?></strong>
    </p>

    <p>Año del curso:
        <strong class="dato"><?= ANIO_CURSO ?></strong>
    </p>

</div>

</body>
</html>
