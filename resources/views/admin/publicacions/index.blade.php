@extends('layouts.admin')

@section('title', 'Llistat de publicacions')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de publicacions</h1>
        </div>
        <a href="{{ route('admin.publicacions.create') }}" class="btn btn--primary">Nova publicació</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Any</th>
                    <th>Autor</th>
                    <th>Títol</th>
                    <th>Revista</th>
                    <th>URL</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($publicacions as $publicacio)
                    <tr>
                        <td>{{ $publicacio->any }}</td>
                        <td>{{ $publicacio->autor }}</td>
                        <td>{{ $publicacio->titol }}</td>
                        <td>{{ $publicacio->revista }}</td>
                        <td><a href="{{ $publicacio->url }}" target="_blank" rel="noopener noreferrer">Veure publicació</a></td>
                        <td class="table__actions">
                            <a href="{{ route('admin.publicacions.edit', $publicacio) }}" class="btn btn--sm btn--secondary">Editar</a>
                            <form action="{{ route('admin.publicacions.destroy', $publicacio) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar la publicació «' . $publicacio->titol . '»?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table__empty">Encara no hi ha cap publicació.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($publicacions->isNotEmpty() && $metges->isNotEmpty())
        <div class="card">
            <div class="page-head">
                <div>
                    <h2 class="page-title">Enviar publicacions per correu</h2>
                </div>
            </div>

            <form action="{{ route('admin.publicacions.enviar') }}" method="POST" class="form">
                @csrf

                <div class="field">
                    <label>Publicacions:</label>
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
                    <label>Metges:</label>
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
