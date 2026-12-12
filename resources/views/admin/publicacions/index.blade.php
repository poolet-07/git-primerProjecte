@extends('layouts.admin')

@section('title', 'Listado de publicaciones')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de publicaciones</h1>
        </div>
        <a href="{{ route('admin.publicacions.create') }}" class="btn btn--primary">Nueva publicación</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Autor</th>
                    <th>Título</th>
                    <th>Revista</th>
                    <th>URL</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($publicacions as $publicacio)
                    <tr>
                        <td>{{ $publicacio->any }}</td>
                        <td>{{ $publicacio->autor }}</td>
                        <td>{{ $publicacio->titol }}</td>
                        <td>{{ $publicacio->revista }}</td>
                        <td><a href="{{ $publicacio->url }}" target="_blank">{{ $publicacio->url }}</a></td>
                        <td class="table__actions">
                            <a href="{{ route('admin.publicacions.edit', $publicacio) }}" class="btn btn--sm btn--secondary">Editar</a>
                            <form action="{{ route('admin.publicacions.destroy', $publicacio) }}" method="POST" onsubmit="return confirm(@js('¿Seguro que quieres eliminar la publicación «' . $publicacio->titol . '»?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table__empty">Todavía no hay ninguna publicación.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($publicacions->isNotEmpty() && $metges->isNotEmpty())
        <div class="card">
            <div class="page-head">
                <div>
                    <h2 class="page-title">Enviar publicaciones por correo</h2>
                </div>
            </div>

            <form action="{{ route('admin.publicacions.enviar') }}" method="POST" class="form">
                @csrf

                <div class="field">
                    <label>Publicaciones:</label>
                    @foreach ($publicacions as $publicacio)
                        <div class="field field--check">
                            <input id="publicacio_{{ $publicacio->pub_id }}" type="checkbox" name="publicacions[]" value="{{ $publicacio->pub_id }}">
                            <label for="publicacio_{{ $publicacio->pub_id }}">{{ $publicacio->titol }} ({{ $publicacio->any }})</label>
                        </div>
                    @endforeach
                    @error('publicacions')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label>Médicos:</label>
                    @foreach ($metges as $metge)
                        <div class="field field--check">
                            <input id="metge_{{ $metge->user_id }}" type="checkbox" name="metges[]" value="{{ $metge->user_id }}">
                            <label for="metge_{{ $metge->user_id }}">{{ $metge->usuari->nom }}</label>
                        </div>
                    @endforeach
                    @error('metges')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">Enviar</button>
                </div>
            </form>
        </div>
    @endif
@endsection
