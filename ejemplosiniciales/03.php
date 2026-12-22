<?php

$nombre = "Carlos";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Mi primera pagina en PHP</h1>
    <!--impresion larga -->

    <p>
        hoy es
        <?php

        echo date("d / m / Y H:i:s");
        ?>
    </p>
    <!--impresion corta -->

    <p>
        hoy es
        <?=

        date("d / m / Y H:i:s")
        ?>
    </p>
    <div>
        <?= $nombre ?>
    </div>

</body>

</html>