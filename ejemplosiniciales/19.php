<?php
/*
ENUNCIADO
Pido al usuario que introduzca el dia de la semana en numero (1-7)

Si el dia introducido es 1, mostrar "Lunes"
Si el dia introducido es 2, mostrar "Martes"
Si el dia introducido es 3, mostrar "Miercoles"
Si el dia introducido es 4, mostrar "Jueves"
Si el dia introducido es 5, mostrar "Viernes"
Si el dia introducido es 6, mostrar "Sabado"
Si el dia introducido es 7, mostrar "Domingo"
Si el dia introducido no es ninguno de los anteriores  mostrar "No es un dia de la semana"

ALGORITMO
1) Crear una variable dia e inicializarla en 0.
2) Crear una variable para almacenar la salida
3) Pedir un numero por teclado. (SIMULARLO, utilizando la funcion ramdom_int(1, 9))
4) Comprobar si el dia introducido es 1, 2, 3, 4, 5, 6 o 7
5) Mostrar el dia introducido y el dia en texto
*/

$dia = 0;
$salida = "";

$dia = random_int(1, 9);

switch ($dia) {
    case 1:
        $salida = "lunes";
        break;
    case 2:
        $salida = "martes";
        break;
    case 3:
        $salida = "miercoles";
        break;
    case 4:
        $salida = "jueves";
        break;
    case 5:
        $salida = "viernes";
        break;
    case 6:
        $salida = "sabado";
        break;
    case 7:
        $salida = "domingo";
        break;
    default:
        $salida = "no es un dia de la semana";
}
?>
<ul>
    <li>Dia:<?= $dia ?></li>
    <li>Dia en texto:<?= $salida ?></li>
</ul>