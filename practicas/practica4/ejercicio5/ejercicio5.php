
<?php

$tipo = "estudiante";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Precio del billete</title>
    <link rel="stylesheet" href="ejercicio5.css">
</head>

<body>

    <div class="contenedor">

        <h1>Precio del billete</h1>

        <p>Tipo de viajero: <?php echo $tipo; ?></p>

        <?php

        switch ($tipo) {

            case "estudiante":
                $precio = 0.50;
                break;

            case "jubilado":
                $precio = 0.25;
                break;

            default:
                $precio = 1.20;

        }

        echo "<p class='ok'>Precio del billete: $precio €</p>";

        ?>

    </div>

</body>
</html>
