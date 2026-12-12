@extends('layouts.admin')

@section('title', 'Listado de médicos')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de médicos</h1>
        </div>
        <a href="{{ route('admin.metges.create') }}" class="btn btn--primary">Alta de médicos</a>
    </div>

    <div class="table-wrap">
        <table class="table">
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
            @forelse ($metges as $metge)
                <tr>
                    <td>{{ $metge->usuari->nom }}</td>
                    <td>{{ $metge->usuari->correu }}</td>
                    <td>{{ $metge->hospital }}</td>
                    <td>
                        @if ($metge->comite_experts)
                            <span class="badge badge--comite">Sí</span>
                        @else
                            No
                        @endif
                    </td>
                    <td>
                        @if ($metge->usuari->actiu)
                            <span class="badge badge--actiu">Activo</span>
                        @else
                            <span class="badge badge--inactiu">Inactivo</span>
                        @endif
                    </td>
                    <td class="table__actions">
                        <a href="{{ route('admin.metges.edit', $metge) }}" class="btn btn--sm btn--secondary">Editar</a>

                        <form action="{{ route('admin.metges.toggle-actiu', $metge) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--sm btn--secondary">{{ $metge->usuari->actiu ? 'Desactivar' : 'Activar' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table__empty">Todavía no hay ningún médico.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
