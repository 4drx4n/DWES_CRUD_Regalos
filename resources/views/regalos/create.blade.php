<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo Regalo</title>
</head>

<body>
    <h1>Crear nuevo regalo</h1>

    <form action="{{ route('regalos.store') }}" method="POST">
        @csrf

        <label>Nombre del regalo:</label><br>
        <input type="text" name="nombre_regalo" required><br><br>

        <label>Precio (€):</label><br>
        <input type="number" name="precio_regalo" step="0.01" required><br><br>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('regalos.index') }}">Volver</a></p>
</body>

</html>