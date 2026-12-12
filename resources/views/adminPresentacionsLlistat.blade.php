<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de presentaciones</title>
</head>
<body>
    <h1>Listado de presentaciones</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Ponente</th>
                <th>Fecha</th>
                <th>Documentos</th>
                <th>Fotos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($presentacions as $presentacio)
            <tr>
                <td>{{ $presentacio->titol }}</td>
                <td>{{ $presentacio->ponent }}</td>
                <td>{{ $presentacio->data->format('d/m/Y') }}</td>
                <td>{{ $presentacio->documents_pre_count }}</td>
                <td>{{ $presentacio->fotos_pre_count }}</td>
                <td>
                    <a href="{{ route('admin.presentacions.show', $presentacio) }}">Ver</a>
                    <a href="{{ route('admin.presentacions.edit', $presentacio) }}">Editar</a>
                    <form action="{{ route('admin.presentacions.destroy', $presentacio) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Seguro que deseas eliminar esta presentación y todos sus archivos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p>
        <a href="{{ route('admin.presentacions.create') }}">Nueva presentación</a> ·
        <a href="{{ route('admin.menu') }}">Menú</a>
    </p>
</body>
</html>
