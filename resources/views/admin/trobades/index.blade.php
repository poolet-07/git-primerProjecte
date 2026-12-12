@extends('layouts.admin')

@section('title', 'Listado de trobades')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de trobades</h1>
        </div>
        <a href="{{ route('admin.trobades.create') }}" class="btn btn--primary">Nueva trobada</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Ciudad</th>
                    <th>Fotos</th>
                    <th>Acciones</th>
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
                        <a href="{{ route('admin.trobades.show', $trobada) }}" class="btn btn--sm btn--secondary">Ver</a>
                        <a href="{{ route('admin.trobades.edit', $trobada) }}" class="btn btn--sm btn--secondary">Editar</a>
                        <form action="{{ route('admin.trobades.destroy', $trobada) }}" method="POST" onsubmit="return confirm(@js('¿Seguro que deseas eliminar esta trobada y todos sus archivos?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="table__empty">Todavía no hay ninguna trobada.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
