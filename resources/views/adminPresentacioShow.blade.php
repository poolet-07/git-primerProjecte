<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $presentacio->titol }}</title>
</head>
<body>
    <h1>{{ $presentacio->titol }}</h1>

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

    <p>Ponente: {{ $presentacio->ponent }}</p>
    <p>Fecha: {{ $presentacio->data->format('d/m/Y') }}</p>

    <h2>Documentos</h2>
    <ul>
        @foreach ($presentacio->documents_pre as $document)
            <li>
                <a href="{{ route('documents-pre.download', $document) }}">{{ $document->nom_original }}</a>
                ({{ $document->tipus }})
                <form action="{{ route('admin.documents-pre.destroy', $document) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este documento?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>

    <form action="{{ route('admin.presentacions.documents.store', $presentacio) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="tipus">Tipo:</label>
        <select id="tipus" name="tipus" required>
            <option value="presentacio">Presentación</option>
            <option value="acta">Acta</option>
            <option value="ordre_del_dia">Orden del día</option>
        </select>

        <label for="fitxer">Archivo:</label>
        <input id="fitxer" type="file" name="fitxer" required>

        <button type="submit">Subir documento</button>
    </form>

    <h2>Fotos</h2>
    <ul>
        @foreach ($presentacio->fotos_pre as $foto)
            <li>
                <a href="{{ route('fotos-pre.download', $foto) }}">Foto #{{ $foto->foto_id }}</a>
                <form action="{{ route('admin.fotos-pre.destroy', $foto) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar esta foto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>

    <form action="{{ route('admin.presentacions.fotos.store', $presentacio) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="fitxer_foto">Foto:</label>
        <input id="fitxer_foto" type="file" name="fitxer" accept="image/*" required>

        <button type="submit">Subir foto</button>
    </form>

    <p>
        <a href="{{ route('admin.presentacions.edit', $presentacio) }}">Editar presentación</a> ·
        <a href="{{ route('admin.presentacions.index') }}">Volver al listado</a>
    </p>
</body>
</html>
