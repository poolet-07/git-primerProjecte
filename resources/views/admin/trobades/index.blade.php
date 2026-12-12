@extends('layouts.admin')

@section('title', 'Llistat de trobades')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de trobades</h1>
        </div>
        <a href="{{ route('admin.trobades.create') }}" class="btn btn--primary">Nova trobada</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Ciutat</th>
                    <th>Fotos</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($trobades as $trobada)
                <tr>
                    <td>{{ $trobada->data->format('d/m/Y') }}</td>
                    <td>{{ $trobada->hora }}</td>
                    <td>{{ $trobada->ciutat }}</td>
                    <td>{{ $trobada->fotos_count }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.trobades.show', $trobada) }}" class="btn btn--sm btn--secondary">Veure</a>
                        <a href="{{ route('admin.trobades.edit', $trobada) }}" class="btn btn--sm btn--secondary">Editar</a>
                        <form action="{{ route('admin.trobades.destroy', $trobada) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar aquesta trobada i tots els seus fitxers?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="table__empty">Encara no hi ha cap trobada.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
