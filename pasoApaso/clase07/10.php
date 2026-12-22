<?php
session_start();

if (!isset($_SESSION['datos'])) {
    $_SESSION['datos'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['anadir'])) {
        $_SESSION['datos'][] = [
            'nombre' => $_POST['nombre'] ?? '',
            'edad'   => $_POST['edad'] ?? '',
            'correo' => $_POST['correo'] ?? ''
        ];
    }

    if (isset($_POST['borrar'])) {
        $_SESSION['datos'] = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ejercicio10</title>
</head>
<body>
    <style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: #f4f6f9;
        color: #333;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px 20px;
        margin: 0;
    }

    /* Estilos del formulario */
    form {
        background: #ffffff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        width: 100%;
        max-width: 450px;
        margin-bottom: 30px;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #444;
    }

    input {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.2s;
    }

    input:focus {
        outline: none;
        border-color: #2563eb;
    }

    /* Botones (usando el atributo name de tu HTML) */
    button {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
        margin-right: 8px;
    }

    button[name="anadir"] {
        background-color: #2563eb;
        color: white;
    }

    button[name="anadir"]:hover {
        background-color: #1d4ed8;
    }

    button[name="borrar"] {
        background-color: #ef4444;
        color: white;
    }

    button[name="borrar"]:hover {
        background-color: #dc2626;
    }

    /* Estilos de la tabla */
    table {
        width: 100%;
        max-width: 650px;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    th, td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    th {
        background-color: #1e293b;
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    tr:hover td {
        background-color: #f8fafc;
    }

    tr:last-child td {
        border-bottom: none;
    }
</style>

<!--nombre,edad,correo,boton añadir,boton borrar datos de session,tabla con todos los datos introducidos,formulario,boton añadir,boton borrar datos -->
<form action="" method="post">
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre">
    <label for="edad">Edad</label>
    <input type="number" name="edad" id="edad">
    <label for="correo">Correo</label>
    <input type="email" name="correo" id="correo">
    <button type="submit" name="anadir">Añadir</button>
    <button type="submit" name="borrar">Borrar</button>
</form>
<table>
    <tr>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Correo</th>
    </tr>
    <?php
    foreach ($_SESSION['datos'] as $dato) {
        echo "<tr>";
        echo "<td>" . $dato['nombre'] . "</td>";
        echo "<td>" . $dato['edad'] . "</td>";
        echo "<td>" . $dato['correo'] . "</td>";
        echo "</tr>";
    }
    ?>

</table>
</body>
</html>