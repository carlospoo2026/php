<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>ejercicio4</title>
</head>

<body>



    <div class="caja">

        <h3 class="titulo">Comillas simples y dobles</h3>


        <div class="desde-php">
            <?php

            $nombre = "Ramón Abramo";


            $curso = "PHP Y programacion orientacion a objetos";

            //comillas dobles
            echo "Hola, mi nombre es  $nombre y soy el profe <br>";

            //comillas simples se muestra en pantalla tal cual
            echo 'Hola, mi nombre es  $nombre y soy el profe <br>';

            //mezclar comillas
            echo "El profesor dijo: ¡Bienvenidos a ALPE' <br>";
            echo 'El curso se llama "Desarrollo Web"<br>';

            //usar la segunda variables
            echo "Estais en el curso $curso. <br>";
            ?>

        </div>

    </div>

</body>

</html>