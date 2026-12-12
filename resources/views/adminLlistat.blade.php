@extends('layouts.admin')

@section('title', 'Listado de administradores')

@section('content')
    <h1>Listado de administradores</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($admins as $admin)
            @php($esPropio = (int) auth('admin')->id() === (int) $admin->id)
            <tr>
                <td>{{ $admin->id }}</td>
                <td>{{ $admin->user }}</td>
                <td>
                    <a href="{{ route('admin.administradors.show', $admin) }}">Ver</a>
                    @if (! $esPropio)
                        <a href="{{ route('admin.administradors.edit', $admin) }}">Editar</a>
                        <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este administrador?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
