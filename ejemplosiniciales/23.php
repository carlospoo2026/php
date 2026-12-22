<?php


$dias = [


    'lunes',
    'martes',
    'miercoles',
    'jueves',
    'viernes',
    'sabado',
    'domingo'
];

$meses = array(
    'enero',
    'febrero',
);

$notas = [

    1 => 'Aprobado',
    2 => 'Suspenso',
];

var_dump($dias);
var_dump($meses);
var_dump($notas);
var_dump($dias, $meses, $notas);

?>
<ul>
    <li>Primera posicion en dias><? echo $dias[0] ?></li>
    <li>El elemento en la segunda posicion en meses es<?= $meses[1] ?></li>
    <li></li>
</ul>