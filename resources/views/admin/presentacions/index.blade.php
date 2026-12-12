@extends('layouts.admin')

@section('title', 'Listado de presentaciones')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de presentaciones</h1>
        </div>
        <a href="{{ route('admin.presentacions.create') }}" class="btn btn--primary">Nueva presentación</a>
    </div>

    <div class="table-wrap">
        <table class="table">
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
            @forelse ($presentacions as $presentacio)
                <tr>
                    <td>{{ $presentacio->titol }}</td>
                    <td>{{ $presentacio->ponent }}</td>
                    <td>{{ $presentacio->data->format('d/m/Y') }}</td>
                    <td>{{ $presentacio->documents_pre_count }}</td>
                    <td>{{ $presentacio->fotos_pre_count }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.presentacions.show', $presentacio) }}" class="btn btn--sm btn--secondary">Ver</a>
                        <a href="{{ route('admin.presentacions.edit', $presentacio) }}" class="btn btn--sm btn--secondary">Editar</a>
                        <form action="{{ route('admin.presentacions.destroy', $presentacio) }}" method="POST" onsubmit="return confirm(@js('¿Seguro que deseas eliminar esta presentación y todos sus archivos?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table__empty">Todavía no hay ninguna presentación.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
