<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presentaciones</title>
</head>
<body>
    <h1>Presentaciones</h1>

    @unless ($potVeureDocumentacio)
        <p>
            La documentación de las presentaciones está reservada a los miembros del Comité de Expertos.
            Si quieres formar parte del comité, contacta con la asociación.
        </p>
    @endunless

    @foreach ($presentacions as $presentacio)
        <section>
            <h2>{{ $presentacio->titol }}</h2>
            <p>{{ $presentacio->ponent }} — {{ $presentacio->data->format('d/m/Y') }}</p>

            <h3>Documentos</h3>
            <ul>
                @forelse ($presentacio->documents_pre as $document)
                    <li><a href="{{ route('documents-pre.download', $document) }}">{{ $document->nom_original }}</a></li>
                @empty
                    <li>No hay documentos.</li>
                @endforelse
            </ul>

            <h3>Fotos</h3>
            <ul>
                @forelse ($presentacio->fotos_pre as $foto)
                    <li><a href="{{ route('fotos-pre.download', $foto) }}">Foto #{{ $foto->foto_id }}</a></li>
                @empty
                    <li>No hay fotos.</li>
                @endforelse
            </ul>
        </section>
    @endforeach

    <p><a href="{{ route('metge.menu') }}">Volver</a></p>
</body>
</html>
