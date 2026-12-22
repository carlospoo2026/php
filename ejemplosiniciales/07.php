<?php

// var_dump($_REQUEST);
// var_dump($_GET);
// var_dump($_POST);
$nombre = $_GET['nombre'];
$apellidos = $_GET['apellidos'];

?>

<ul>
    <li>Nombre: <?= $nombre  ?></li>
    <li>Apellidos: <?= $apellidos  ?></li>
</ul>