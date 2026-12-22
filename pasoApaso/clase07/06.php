<?php

$datos = [
    [
        'nombre' => 'Lucia',
        'curso' => 'PHP',
        'nota' => 8
    ],
    [
        'nombre' => 'Juan',
        'curso' => 'PHP',
        'nota' => 7
    ]
];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px auto;
        }

      
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 40px;
}

table {
    border-collapse: collapse;
    width: 80%;
    margin: 30px auto;
    background-color: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background-color: #2874a6;
    color: white;
    padding: 15px;
    text-align: center;
    font-size: 16px;
}

td {
    padding: 13px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    color: #333;
}

tbody tr:nth-child(even) {
    background-color: #edf4f8;
}

tbody tr:hover {
    background-color: #d6eaf8;
    transition: 0.3s;
}

    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Curso</th>
                <th>Nota</th>
            </tr>
        </thead>

        
        <tbody>
            <tr>
    
                <td><?php echo $datos[0]['nombre']; ?></td>
                <td><?php echo $datos[0]['curso']; ?></td>
                <td><?php echo $datos[0]['nota']; ?></td>
            </tr>
    
              <tr>
    
                <td><?php echo $datos[1]['nombre']; ?></td>
                <td><?php echo $datos[1]['curso']; ?></td>
                <td><?php echo $datos[1]['nota']; ?></td>
            </tr>

        </tbody>
    </table>
</body>

</html>