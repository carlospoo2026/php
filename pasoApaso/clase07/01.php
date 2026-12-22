<?php 

//declarar inicializar variables

$edad=0;
$edad1=0;

//entradasa
$edad=25;
$edad1=&$edad;

$edad=26;

echo   "Edad: {$edad}, Edad1: {$edad1}"
?>
<div>
    <p>Edad: <?= $edad ?>, Edad1: <?= $edad1 ?></p>
</div>