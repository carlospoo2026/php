<?php

// leo un precio y me debe indicar el descuento a aplicar

// los descuentos son:
// - si el precio es menor de 100, no hay descuento
// - si el precio es mayor o igual de 100 y menor de 200, 10%
// - si el precio es mayor o igual de 200 y menor de 300, 20%
// - si el precio es mayor o igual de 300, 30%

// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado

$precio = 150;
$descuento = calcularDescuento($precio);
echo "El descuento para un precio de $precio es $descuento";
echo "\n";

function calcularDescuento(float $precio) {

$salida = 0;

if($precio < 100){
    return $salida;
} elseif($precio >= 100 && $precio < 200){
    return $salida = $precio * 0.1;
} elseif($precio >= 200 && $precio < 300){
    return $salida = $precio * 0.2;
} else{
    return $salida = $precio * 0.3;
}
}



