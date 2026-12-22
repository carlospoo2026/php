<?php
// crear una salida como la siguiente pero en plan triangulo
// *
// **
// ***
// ****
// *****

// como dato tendremos el numero de filas
$filas = 5;

for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo '*';
    }
    echo '<br>';
}
echo 'fin del programa';
