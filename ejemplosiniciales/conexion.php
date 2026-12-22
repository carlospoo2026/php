<?php
// Conexión a la base de datos

$conexion=mysqli_connect('localhost','root',);

mysqli_select_db($conexion,'curso_web');

$consulta='select * from alumnos';
$resultado=mysqli_query($conexion,$consulta);
$alumnos=mysqli_fetch_all($resultado,MYSQLI_ASSOC);

?>