<?php


$web = "https://www.php.net";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio5.css">
    <title>ejercicio5</title>
</head>
<body>
    
    <div class="contenedor">
        <p>El cartel decía: "Prohibido el paso"</p>
        <p>Mi frase favorita: 'Aprender haciendo'</p>
        <p>La frase en francés: C'est la vie</p>
        <p>Manual oficial: <a href="<?= $web ?>" target="_blank">php.net</a></a></p>
    </div>
</body>
</html>