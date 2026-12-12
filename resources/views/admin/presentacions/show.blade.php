@extends('layouts.admin')

@section('title', $presentacio->titol)

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">{{ $presentacio->titol }}</h1>
            <p class="page-subtitle">{{ $presentacio->ponent }} · {{ $presentacio->data->format('d/m/Y') }}</p>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.presentacions.edit', $presentacio) }}" class="btn btn--secondary">Editar presentación</a>
            <a href="{{ route('admin.presentacions.index') }}" class="btn btn--secondary">Volver al listado</a>
        </div>
    </div>

    <h2>Documentos</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($presentacio->documents_pre as $document)
                    <tr>
                        <td><a href="{{ route('documents-pre.download', $document) }}">{{ $document->nom_original }}</a></td>
                        <td>{{ $document->tipus }}</td>
                        <td class="table__actions">
                            <form action="{{ route('admin.documents-pre.destroy', $document) }}" method="POST" onsubmit="return confirm(@js('¿Eliminar este documento?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="table__empty">Todavía no hay ningún documento.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form action="{{ route('admin.presentacions.documents.store', $presentacio) }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf

        <div class="field">
            <label for="tipus">Tipo:</label>
            <select id="tipus" name="tipus" required>
                <option value="presentacio">Presentación</option>
                <option value="acta">Acta</option>
                <option value="ordre_del_dia">Orden del día</option>
            </select>
        </div>

        <div class="field">
            <label for="fitxer">Archivo:</label>
            <input id="fitxer" type="file" name="fitxer" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Subir documento</button>
        </div>
    </form>

    <h2>Fotos</h2>
    <div class="gallery">
        @foreach ($presentacio->fotos_pre as $foto)
            <div>
                <img src="{{ route('fotos-pre.download', $foto) }}" alt="Foto de la presentación">
                <form action="{{ route('admin.fotos-pre.destroy', $foto) }}" method="POST" onsubmit="return confirm(@js('¿Eliminar esta foto?'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                </form>
            </div>
        @endforeach
    </div>

    <form action="{{ route('admin.presentacions.fotos.store', $presentacio) }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf

        <div class="field">
            <label for="fitxer_foto">Foto:</label>
            <input id="fitxer_foto" type="file" name="fitxer" accept="image/*" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Subir foto</button>
        </div>
    </form>
@endsection
