<?php

$url = "https://developer.mozilla.org/es/";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio6.css">
    <title>ejercicio6</title>
</head>
<body>
    
<div>
    <p>Aprobados: "El 90% de la clase supera  la práctica"</p>
    <p>dijo el profe: 'Quien no se equivoca, no aprende'</p>
    <p>Texto con apostrofe: 'Don't panic'</p>
    <p>Consulta la documentación en<a href="<?php echo $url; ?>"><?php echo $url; ?></a></p>
</div>
</body>
</html>