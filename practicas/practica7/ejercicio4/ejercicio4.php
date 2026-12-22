<?php

$rol = "alumno";
$matriculaActiva = true;
$pagoAlDia = false;
$alumno="Laura Garcia";
$permisos = match ($rol) {
    "alumno" => "Ver temario y entregar prácticas",
    "admin" => "Acceso total",
    default => "Sin permisos"
};

if ($matriculaActiva && $pagoAlDia) {
    $clase = "ok";
    $mensaje = "Acceso concedido";
} elseif ($matriculaActiva) {
    $clase = "aviso";
    $mensaje = "Pago pendiente";
} else {
    $clase = "ko";
    $mensaje = "Acceso denegado: matrícula inactiva";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ejercicio4.css">
    <title>Acceso a la plataforma</title>
</head>

<body>

    <div class="contenedor">

        <h1>Acceso a la plataforma</h1>

        <table>
    <tr>
        <th>Concepto</th>
        <th>Información</th>
    </tr>

    <tr>
        <td>Alumno</td>
        <td><?= $alumno ?></td>
    </tr>

    <tr>
        <td>Rol</td>
        <td><?= $rol ?></td>
    </tr>

    <tr>
        <td>Permisos</td>
        <td><?= $permisos ?></td>
    </tr>

    <tr>
        <td>Matrícula</td>
        <td><?= $matriculaActiva ? "Activa" : "Inactiva" ?></td>
    </tr>

    <tr>
        <td>Pago</td>
        <td><?= $pagoAlDia ? "Al día" : "Pendiente" ?></td>
    </tr>

    <tr>
        <td>Estado del acceso</td>
        <td class="<?= $clase ?>">
            <?= $mensaje ?>
        </td>
    </tr>
</table>

    </div>

</body>
</html>
