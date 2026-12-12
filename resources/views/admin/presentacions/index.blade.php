@extends('layouts.admin')

@section('title', 'Listado de presentaciones')

@section('content')
    <h1>Listado de presentaciones</h1>

    <table>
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
        @foreach ($presentacions as $presentacio)
            <tr>
                <td>{{ $presentacio->titol }}</td>
                <td>{{ $presentacio->ponent }}</td>
                <td>{{ $presentacio->data->format('d/m/Y') }}</td>
                <td>{{ $presentacio->documents_pre_count }}</td>
                <td>{{ $presentacio->fotos_pre_count }}</td>
                <td>
                    <a href="{{ route('admin.presentacions.show', $presentacio) }}">Ver</a>
                    <a href="{{ route('admin.presentacions.edit', $presentacio) }}">Editar</a>
                    <form action="{{ route('admin.presentacions.destroy', $presentacio) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Seguro que deseas eliminar esta presentación y todos sus archivos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('admin.presentacions.create') }}">Nueva presentación</a></p>
@endsection
