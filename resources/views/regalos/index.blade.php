<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Regalos</title>
</head>

<body>
    <h1>Listado de Regalos</h1>

    @if(session('error'))
    <p style="color:red; text-align:center; margin-top:20px;">
        {{ session('error') }}
    </p>
    @endif

    @if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('regalos.create') }}">Añadir nuevo regalo</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del regalo</th>
                <th>Precio (€)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($listado as $regalo)
            <tr>
                <td>{{ $regalo->id }}</td>
                <td>{{ $regalo->nombre_regalo }}</td>
                <td>{{ $regalo->precio_regalo }}</td>
                <td>
                    <a href="{{ route('regalos.edit', $regalo->id) }}">Editar</a> |
                    <form action="{{ route('regalos.destroy', $regalo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este regalo?')">
                            Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>


</html>