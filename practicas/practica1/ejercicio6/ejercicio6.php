<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>Comillas simples y dobles</h3>
        <div class="resultado">
            <?php 
            $tema = "comillas";
            $color = "#3cd7e7";
            
            echo "Hoy toca aprender sobre las " . $tema . "<br>";
            echo 'Hoy toca aprender sobre las ' . '$tema' .  '<br>';
            echo "Mi frase: 'Programar es resolver problemas'<br>";
            echo 'Mi libro: "codigo limpio"';
            echo "<span style='color: $color'>Hola</span>";
            ?>
        </div>
    </div>
</body>
</html>