<?php

$datos = [
    [
        'nombre' => 'Lucia',
        'curso' => 'PHP',
        'nota' => 8,
        'aprobado' => true,
        'comentario' => 'Excelente trabajo'

    ],
    [
        'nombre' => 'Juan',
        'curso' => 'PHP',
        'nota' => 7,
        'aprobado' => false,
        'comentario' => 'Necesita mejorar'
    ],
    [
        'nombre' => 'Maria',
        'curso' => 'PHP',
        'nota' => 9,
        'aprobado' => true,
        'comentario' => 'Sobresaliente'
    ]
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 30px;
}

table {
    border-collapse: collapse;
    width: 90%;
    margin: 30px auto;
    background-color: white;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background-color: #2874a6;
    color: white;
    padding: 15px;
    text-transform: capitalize;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    color: #333;
}

tbody tr:nth-child(even) {
    background-color: #edf4f8;
}

tbody tr:hover {
    background-color: #d6eaf8;
}

/* Ultima fila */
tbody tr:last-child td {
    border-bottom: none;
}

    </style>
</head>

<body>
    <table>
        <thead>
            <?php
            foreach ($datos[0] as $campo => $valor) {
                echo "<th>$campo</th>";
            }
            ?>
           
        </thead>
        <tbody>
            <?php
            foreach ($datos as $registro) {
                echo "<tr>";
               foreach ($registro as $valor) {
    if (is_bool($valor)) {
        if ($valor == true) {
             echo "<td style='color: #27ae60; font-size: 20px;'>✔</td>";
        } else {
            echo "<td style='color: #e74c3c; font-size: 20px;'>✘</td>";
        }
    } else {
        echo "<td>$valor</td>";
    }
}
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>