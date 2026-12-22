<?php 

$nota1=6;
$nota2=5;
$nota3=8;
$asistencias=90;
$media= ($nota1 + $nota2 + $nota3) / 3;

$calificacion = match (true) {
    $media >= 9  => "Sobresaliente",
     $media >= 7  => "Notable",
     $media >= 5  => "Aprobado",
    default => "Suspenso"
};

if ($media >= 5 && $asistencias  >=80){
    $promociona="Promociona";
} else {
    $promociona="No promociona";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boletín de evaluación</title>
    <link rel="stylesheet" href="ejercicio7.css">
</head>
<body>

    <main class="boletin">

        <h1>Boletín de evaluación</h1>

        <table>
            <thead>
                <tr>
                    <th>Dato</th>
                    <th>Valor</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Nota 1</td>
                    <td><?= number_format($nota1, 1, ',', '.') ?></td>
                </tr>

                <tr>
                    <td>Nota 2</td>
                    <td><?= number_format($nota2, 1, ',', '.') ?></td>
                </tr>

                <tr>
                    <td>Nota 3</td>
                    <td><?= number_format($nota3, 1, ',', '.') ?></td>
                </tr>

                <tr>
                    <td>Nota media</td>
                    <td><?= number_format($media, 2, ',', '.') ?></td>
                </tr>

                <tr>
                    <td>Calificación</td>
                    <td><?= $calificacion ?></td>
                </tr>

                <tr>
                    <td>Asistencia</td>
                    <td><?= $asistencias ?> %</td>
                </tr>
            </tbody>
        </table>

        <div class="resultado <?= $promociona === 'Promociona' ? 'positivo' : 'negativo' ?>">
            <?= $promociona ?>
        </div>

    </main>

</body>
</html>
