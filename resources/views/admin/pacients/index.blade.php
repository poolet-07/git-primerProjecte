@extends('layouts.admin')

@section('title', 'Listado de pacientes')

@section('content')
    <h1>Listado de pacientes</h1>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Fecha de nacimiento</th>
                <th>Familia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($pacients as $pacient)
            <tr>
                <td>{{ $pacient->nom }}</td>
                <td>{{ $pacient->data_naix->format('d/m/Y') }}</td>
                <td>{{ $pacient->familia->usuari->nom }}</td>
                <td>
                    <a href="{{ route('admin.pacients.edit', $pacient) }}">Editar</a>
                    <form action="{{ route('admin.pacients.destroy', $pacient) }}" method="POST" style="display: inline;" onsubmit="return confirm(@js('¿Seguro que quieres eliminar a ' . $pacient->nom . '?'))">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><a href="{{ route('admin.pacients.create') }}">Alta de pacientes</a></p>
@endsection
