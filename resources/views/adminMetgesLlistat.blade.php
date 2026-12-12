@extends('layouts.admin')

@section('title', 'Listado de médicos')

@section('content')
    <h1>Listado de médicos</h1>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Hospital</th>
                <th>Comité de Expertos</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($metges as $metge)
            <tr>
                <td>{{ $metge->usuari->nom }}</td>
                <td>{{ $metge->usuari->correu }}</td>
                <td>{{ $metge->hospital }}</td>
                <td>{{ $metge->comite_experts ? 'Sí' : 'No' }}</td>
                <td>{{ $metge->usuari->actiu ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.metges.edit', $metge) }}">Editar</a>

                    <form action="{{ route('admin.metges.toggle-actiu', $metge) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit">{{ $metge->usuari->actiu ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('admin.metges.create') }}">Alta de médicos</a></p>
@endsection
