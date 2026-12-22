<?php 

//declarar e inicializar
$alumnos=[];

var_dump($alumnos);
//entrada

$alumnos=[
    'Juan',
    'María',
    'Pedro'
];

var_dump($alumnos);

$numeroElementos=count($alumnos);
echo "Numero de elementos:($numeroElementos)<br>";

//añadir dos nuevos alumnos
//realizo un push(añado al final)
$alumnos[]='Ana';
$alumnos[]='Luis';

var_dump($alumnos);


//añadir 2 alumnos mas
$numeroElementos = array_push($alumnos, 'Carlos', 'Sofia');
var_dump($alumnos);
echo "Numero de elementos:($numeroElementos)<br>";
?>