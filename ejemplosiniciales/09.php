<?php
if (!isset($_GET['enviar'])) {
    header('Location: 08.php');
}
// var_dump($_GET);
$nombre = $_GET['nombre'];
$poblacion = $_GET['poblacion'];
$edad = $_GET['edad'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="09.css">
</head>

<body>

    <div class="card">
        <h1>Datos Recibidos</h1>
        <p class="subtitle">informacion procesada</p>
        <ul class="data-list">

            <li><span class="label">Nombre Completo: </span>
                <span class="value"> <?= $nombre ?></span>
            </li>
            <li><span class="label">Poblacion: </span>
                <span class="value"> <?= $poblacion ?></span>
            </li>
            <li><span class="label">Edad:</span>
                <span class="value"> <?= $edad ?> <?= is_numeric($edad) ? 'años' : '' ?></span>
            </li>
        </ul>
        <a href="08.php" class="btn-back">&larr; Volver al formulario</a>
    </div>
</body>

</html>