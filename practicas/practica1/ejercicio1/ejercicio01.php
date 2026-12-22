<?php
// ==========================================
// Curso de PHP - Ramón Abramo | ALPE Formación
// Práctica 01 - Ejercicio 1: Transcribir y observar
// ==========================================
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Práctica 1 - Ejercicio 1 (Copia y Prueba)</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="caja">

        <h3 class="titulo">Mi primera pagina con PHP</h3>
        <p class="desde-html">es texto escrito directamente en html</p>
        <div class="desde-php">
            <?php
            //comentarios de una sola linea con doble barra
            echo "texto escrito en php <br>";
            /*comentarios de varias lineas
            *ideal para documentar bloques largos
            */
            print("Texto escrito desde php");
            ?>


        </div>
        <h4 class="segunda">Segunda parte</h4>
        <div class="desde-php">
            <?php

            #comentarios tipo UNIX de una linea
            $a = 10; //variable tipo entero
            echo "Escribir en php para colocar el valor de la variable $a";
            ?>
        </div>
    </div>
</body>

</html>