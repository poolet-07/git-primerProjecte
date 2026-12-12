@extends('layouts.admin')

@section('title', $trobada->ciutat)

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Trobada a {{ $trobada->ciutat }}</h1>
            <p class="page-subtitle">{{ $trobada->data->format('d/m/Y') }} — {{ $trobada->hora }}</p>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.trobades.edit', $trobada) }}" class="btn btn--secondary">Editar trobada</a>
            <a href="{{ route('admin.trobades.index') }}" class="btn btn--secondary">Tornar al llistat</a>
        </div>
    </div>

    <p>{{ $trobada->descripcio }}</p>
    <p><a href="{{ route('trobades.pdf.download', $trobada) }}" target="_blank" class="btn btn--secondary btn--sm">PDF informatiu</a></p>

    <h2 class="section-title">Fotos</h2>
    <div class="gallery">
        @foreach ($trobada->fotos as $foto)
            <div>
                <img src="{{ route('fotos.download', $foto) }}" alt="Foto de la trobada">
                <form action="{{ route('admin.fotos.destroy', $foto) }}" method="POST" onsubmit="return confirm(@js('Eliminar aquesta foto?'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                </form>
            </div>
        @endforeach
    </div>

    <form action="{{ route('admin.trobades.fotos.store', $trobada) }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf

        <div class="field">
            <label for="fitxer">Foto:</label>
            <input id="fitxer" type="file" name="fitxer" accept="image/*" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Pujar foto</button>
        </div>
    </form>
@endsection
