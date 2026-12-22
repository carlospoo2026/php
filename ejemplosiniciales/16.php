<?php


//constantes de funcionamiento
const MINIMO = 0;
const MAXIMO = 10;
//declaracion de variables
$nota = 0;
$resultado = "";
//entradas
$nota = random_int(MINIMO, MAXIMO);

if ($nota < 5) {
    $resultado = "Suspenso";
} elseif ($nota < 6) {
    $resultado = "Aprobado";
} elseif ($nota < 7) {
    $resultado = "Bien";
} elseif ($nota < 9) {
    $resultado = "Notable";
} else {
    $resultadO = "Sobresaliente";
}
?>
<ul>

    <li>Nota:<?= $nota ?></li>
    <li>Resultado:<?= $resultado ?></li>
</ul>