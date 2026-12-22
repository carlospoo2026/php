<?php 

$alumno = "Laura Garcia";
$modulo = "PHP";
$nota = 8.5;
$colorNota = '';
$resultado = true;

$resultado = $nota >= 5 ? "Aprobado" : "Suspendido";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio9.css">
    <title>Boletín de notas</title>
</head>
<body>

    <div class="tarjeta">

        <h1>Boletín de notas</h1>

        <div class="contenido">
            <div>Alumno: <?php echo $alumno; ?></div>

            <div>Módulo: <?php echo $modulo; ?></div>

            <div>
                Nota:
                <span class="nota"><?php echo $nota; ?></span>
            </div>
        </div>

        <div class="resultado">
            Resultado: <?php echo $resultado; ?>
        </div>

    </div>

</body>
</html>