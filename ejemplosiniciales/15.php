<?php

$numero = 0;
$numero = mt_rand(-10, 10);
if ($numero % 2 == 0) {
    $mensaje = "es par";
} else {
    $mensaje = "es impar";
}
echo $numero . "<br>";
echo $mensaje;
