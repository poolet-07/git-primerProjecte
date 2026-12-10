<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de administradores</title>
</head>
<body>
    <h1>Listado de administradores</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p><a href="{{ route('admin.create') }}">Alta de administradores</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($admins as $admin)
            @php($esPropio = (int) session('admin_id') === (int) $admin->id)
            <tr>
                <td>{{ $admin->id }}</td>
                <td>{{ $admin->user }}</td>
                <td>
                    <a href="{{ route('admin.show', $admin) }}">Ver</a>
                    @if (! $esPropio)
                        <a href="{{ route('admin.edit', $admin) }}">Editar</a>
                        <form action="{{ route('admin.destroy', $admin) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este administrador?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('menu') }}">Menú</a></p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
