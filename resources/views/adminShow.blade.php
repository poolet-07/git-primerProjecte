<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del administrador</title>
</head>
<body>
    <h1>Detalle del administrador</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p>ID: {{ $admin->id }}</p>
    <p>Usuario: {{ $admin->user }}</p>

    @if ($admin->created_at)
        <p>Alta: {{ $admin->created_at->format('d/m/Y H:i') }}</p>
    @endif

    @if (! $esPropioAdmin)
        <p><a href="{{ route('admin.administradors.edit', $admin) }}">Editar</a></p>

        <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este administrador?');">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    @endif

    @if ($esPropioAdmin)
        <p><em>No puedes editar ni eliminar tu propio usuario.</em></p>
    @endif

    <p>
        <a href="{{ route('admin.administradors.index') }}">Volver al listado</a> ·
        <a href="{{ route('admin.menu') }}">Menú</a>
    </p>
</body>
</html>
