<?php 

$curso='';
$horas=120;
$aula="Aula 3";
$version=phpversion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio2.css">
    <title>ejercicio2</title>
</head>
<body>
    
<table>
    <caption>Ficha del Curso</caption>
    <tr>
        <td>Curso</td>
        <td><?php echo $curso; ?></td>
    </tr>
    <tr>
        <td>Horas</td>
        <td><?php echo $horas; ?></td>
    </tr>
    <tr>
        <td>Aula</td>
        <td><?php echo $aula; ?></td>
    </tr>
    <tr>
        <td>Version</td>
        <td><?php echo $version; ?></td>
    </tr>
</table>

</body>
</html>