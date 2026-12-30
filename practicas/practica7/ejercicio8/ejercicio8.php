<?php

$cambio = 1.08; //un valor de ejemplo

if (isset($_POST['euros'])) {
    $euros = $_POST['euros'];
    $dolares = $euros * $cambio;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moneda</title>
    <link rel="stylesheet" href="ejercicio8.css">
</head>

<body>
    <main class="contenedor">
        <h2>Conversor de Moneda</h2>
        <form action="ejercicio8.php" method="post">
            <label for="euros">Euros:</label>
            <input type="number" name="euros" id="euros">
            <button type="submit">Convertir</button>
        </form>
    </main>

    <?php if (isset($euros)) {
        echo '<p class="resultado">' . $euros . ' € son ' . number_format($dolares, 2, ',', '.') . ' $</p>';
    } ?>

</body>

</html>