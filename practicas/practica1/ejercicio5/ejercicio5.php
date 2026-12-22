<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Comillas simples y dobles</h3>
        <div class="resultado">
            <?php 
            $mascota = "gato";
            $sonido = "miau";
            $color = "#e74c3c";
            
            echo "mi mascota es un " . $mascota . " y hace " . $sonido . "<br>";
            echo 'mi mascota es un ' . '$mascota' . ' y hace ' . $sonido . '<br>';
            echo "el $mascota dijo: '$sonido'<br>";
            echo 'Mi libro es "Platero"';
            echo "<span style='color: $color'>Hola</span>";
            ?>
        </div>
    </div>
</body>
</html>