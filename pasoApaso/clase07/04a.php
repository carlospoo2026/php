<?php 
//inicializo

$alumnos=[];

//entradas

$alumnos['ana']='rojo';
$alumnos['juan']='verde';

var_dump($alumnos);

//introduzco 2 alumnos mas

array_push($alumnos, [
    'maria' => 'azul',
    'pedro' => 'amarillo'
]);
var_dump($alumnos);
?>