<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Regalo</title>
</head>

<body>
    <h1>Editar regalo</h1>

    <form action="{{ route('regalos.update', $editRegalo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre del regalo:</label><br>
        <input type="text" name="nombre_regalo" value="{{ $editRegalo->nombre_regalo }}" required><br><br>

        <label>Precio (€):</label><br>
        <input type="number" name="precio_regalo" value="{{ $editRegalo->precio_regalo }}" step="0.01" required><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <p><a href="{{ route('regalos.index') }}">Volver</a></p>
</body>

</html>