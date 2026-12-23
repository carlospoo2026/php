<?php



$base = $_GET['base'];
$altura = $_GET['altura'];
$area = $base * $altura;
$perimetro = 2 * ($base + $altura);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="ejercicio3.css">
</head>

<body>

    <div class="tarjeta">

        <h1>Resultado del cálculo</h1>

        <div class="resultados">

            <div class="datos">
                <h2>Datos introducidos</h2>

                <p>Base: <?php echo $base; ?></p>
                <p>Altura: <?php echo $altura; ?></p>
            </div>

            <div class="calculos">
                <h2>Resultados</h2>

                <p>Área: <?php echo $area; ?></p>
                <p>Perímetro: <?php echo $perimetro; ?></p>
            </div>

        </div>

        <a href="formulario.html">Volver al formulario</a>

    </div>

</body>

</html>