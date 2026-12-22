
<?php

// Constantes
const PESO_EXAMEN = 0.5;
const PESO_PRACTICAS = 0.3;
const PESO_TRABAJO = 0.2;

// Variables
$alumno = "Carlos Pérez";
$modulo = "Bases de datos";

$examen = 4.5;
$practicas = 6.0;
$trabajo = 7.0;

// Media ponderada
$media = ($examen * PESO_EXAMEN)
       + ($practicas * PESO_PRACTICAS)
       + ($trabajo * PESO_TRABAJO);

// Determinar resultado
if ($media >= 5 && $examen >= 4) {
    $clase = "ok";
    $mensaje = "Aprobado";
} elseif ($media >= 5) {
    $clase = "aviso";
    $mensaje = "Repetir el examen";
} else {
    $clase = "ko";
    $mensaje = "Suspenso";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación del módulo</title>
    <link rel="stylesheet" href="ejercicio8.css">
</head>
<body>

    <main class="evaluacion">

        <h1>Evaluación del módulo</h1>

        <div class="datos">
            <p><strong>Alumno:</strong> <?= $alumno ?></p>
            <p><strong>Módulo:</strong> <?= $modulo ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Nota</th>
                    <th>Peso</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Examen</td>
                    <td><?= number_format($examen, 2, ',', '.') ?></td>
                    <td><?= PESO_EXAMEN * 100 ?> %</td>
                </tr>

                <tr>
                    <td>Prácticas</td>
                    <td><?= number_format($practicas, 2, ',', '.') ?></td>
                    <td><?= PESO_PRACTICAS * 100 ?> %</td>
                </tr>

                <tr>
                    <td>Trabajo</td>
                    <td><?= number_format($trabajo, 2, ',', '.') ?></td>
                    <td><?= PESO_TRABAJO * 100 ?> %</td>
                </tr>

                <tr class="media">
                    <td colspan="2">Nota media</td>
                    <td><?= number_format($media, 2, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="resultado <?= $clase ?>">
            <?= $mensaje ?>
        </div>

    </main>

</body>
</html>
