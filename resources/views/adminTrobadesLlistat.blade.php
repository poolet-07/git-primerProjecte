@extends('layouts.admin')

@section('title', 'Listado de trobades')

@section('content')
    <h1>Listado de trobades</h1>

    <table>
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
        @foreach ($trobades as $trobada)
            <tr>
                <td>{{ $trobada->data->format('d/m/Y') }}</td>
                <td>{{ $trobada->hora }}</td>
                <td>{{ $trobada->ciutat }}</td>
                <td>{{ $trobada->fotos_count }}</td>
                <td>
                    <a href="{{ route('admin.trobades.show', $trobada) }}">Ver</a>
                    <a href="{{ route('admin.trobades.edit', $trobada) }}">Editar</a>
                    <form action="{{ route('admin.trobades.destroy', $trobada) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Seguro que deseas eliminar esta trobada y todos sus archivos?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('admin.trobades.create') }}">Nueva trobada</a></p>
@endsection
