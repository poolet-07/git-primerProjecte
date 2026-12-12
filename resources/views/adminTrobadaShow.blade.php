@extends('layouts.admin')

@section('title', $trobada->ciutat)

@section('content')
    <h1>Trobada a {{ $trobada->ciutat }}</h1>

    <p>Fecha: {{ $trobada->data->format('d/m/Y') }} — {{ $trobada->hora }}</p>
    <p>{{ $trobada->descripcio }}</p>
    <p><a href="{{ route('trobades.pdf.download', $trobada) }}" target="_blank">PDF informativo</a></p>

    <h2>Fotos</h2>
    <ul>
        @foreach ($trobada->fotos as $foto)
            <li>
                <img src="{{ route('fotos.download', $foto) }}" alt="Foto de la trobada" width="150">
                <form action="{{ route('admin.fotos.destroy', $foto) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar esta foto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>

    <form action="{{ route('admin.trobades.fotos.store', $trobada) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="fitxer">Foto:</label>
        <input id="fitxer" type="file" name="fitxer" accept="image/*" required>

        <button type="submit">Subir foto</button>
    </form>

    <p>
        <a href="{{ route('admin.trobades.edit', $trobada) }}">Editar trobada</a> ·
        <a href="{{ route('admin.trobades.index') }}">Volver al listado</a>
    </p>
@endsection
