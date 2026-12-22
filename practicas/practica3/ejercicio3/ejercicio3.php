<?php 
$equipo="Aula 3 . Puesto12";
$editor="Visual studio code";
$navegador="Google Chrome";
$versionPHP=phpversion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio3.css">
    <title>ejercicio3</title>
</head>
<body>
<table>
    <caption>Información del sistema</caption>
    <tr>
        <td>Equipo</td>
        <td><?php echo $equipo; ?></td>
    </tr>
    <tr>
        <td>Editor</td>
        <td><?php echo $editor; ?></td>
    </tr>
    <tr>
        <td>Navegador</td>
        <td><?php echo $navegador; ?></td>
    </tr>
    <tr>
        <td>Version de PHP</td>
        <td><?php echo $versionPHP; ?></td>
    </tr>
</table>

</body>
</html>