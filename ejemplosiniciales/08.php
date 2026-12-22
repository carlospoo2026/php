<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">

    <title>ej8</title>



</head>

<body>
    <div class="card">
        <h1>Registro de Usuario</h1>
        <p class="subtitle">Completa el formulario</p>

        <form action="09.php" method="Get">
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez García" required>
            </div>

            <div class="form-group">
                <label for="poblacion">Población</label>
                <input type="text" id="poblacion" name="poblacion" placeholder="Ej. Madrid" required>
            </div>

            <div class="form-group">
                <label for="edad">Edad</label>
                <input type="number" id="edad" name="edad" min="1" max="120" placeholder="Ej. 28" required>
            </div>

            <button type="submit" class="btn-submit" name="enviar">Enviar datos</button>
        </form>
    </div>
</body>

</html>