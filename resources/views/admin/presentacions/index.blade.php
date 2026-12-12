@extends('layouts.admin')

@section('title', 'Llistat de presentacions')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de presentacions</h1>
        </div>
        <a href="{{ route('admin.presentacions.create') }}" class="btn btn--primary">Nova presentació</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Títol</th>
                    <th>Ponent</th>
                    <th>Data</th>
                    <th>Documents</th>
                    <th>Fotos</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($presentacions as $presentacio)
                <tr>
                    <td>{{ $presentacio->titol }}</td>
                    <td>{{ $presentacio->ponent }}</td>
                    <td>{{ $presentacio->data->format('d/m/Y') }}</td>
                    <td>{{ $presentacio->documents_pre_count }}</td>
                    <td>{{ $presentacio->fotos_pre_count }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.presentacions.show', $presentacio) }}" class="btn btn--sm btn--secondary">Veure</a>
                        <a href="{{ route('admin.presentacions.edit', $presentacio) }}" class="btn btn--sm btn--secondary">Editar</a>
                        <form action="{{ route('admin.presentacions.destroy', $presentacio) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar aquesta presentació i tots els seus fitxers?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table__empty">Encara no hi ha cap presentació.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
