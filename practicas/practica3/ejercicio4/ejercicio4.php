<?php

$url = "https://alpeformacion.es";

echo ''
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio4.css">
    <title>ejercicio4</title>
</head>

<body>

    <div class="contenedor">

        <h3>Titular de prensa</h3>
        <p class="mensaje">
            <?php echo 'El periódico publica: "Gran éxito de la convocatoria"'; ?>
        </p>

        <h3>Cita célebre</h3>
        <p class="mensaje">
            <?php echo "Sócrates decía:'Solo sé que no sé nada'"; ?>
        </p>

        <h3>Enlace</h3>
        <p class="mensaje">
            Visita nuestra página:
            <a href="<?= $url ?>" target="_blank">ALPE Formación</a>
        </p>

    </div>

</body>

</html>