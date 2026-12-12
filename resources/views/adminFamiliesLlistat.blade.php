<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de familias</title>
</head>
<body>
    <h1>Listado de familias</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Población</th>
                <th>Activa</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($families as $familia)
            <tr>
                <td>{{ $familia->usuari->nom }}</td>
                <td>{{ $familia->usuari->correu }}</td>
                <td>{{ $familia->poblacio }}</td>
                <td>{{ $familia->usuari->actiu ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.families.edit', $familia) }}">Editar</a>

                    <form action="{{ route('admin.families.toggle-actiu', $familia) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit">{{ $familia->usuari->actiu ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p>
        <a href="{{ route('admin.families.create') }}">Alta de familias</a> ·
        <a href="{{ route('admin.menu') }}">Menú</a>
    </p>
</body>
</html>
