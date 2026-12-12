@extends('layouts.admin')

@section('title', 'Listado de familias')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Listado de familias</h1>
        </div>
        <a href="{{ route('admin.families.create') }}" class="btn btn--primary">Alta de familias</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Población</th>
                    <th>Activa</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($families as $familia)
                <tr>
                    <td>{{ $familia->usuari->nom }}</td>
                    <td>{{ $familia->usuari->correu }}</td>
                    <td>{{ $familia->poblacio }}</td>
                    <td>
                        @if ($familia->usuari->actiu)
                            <span class="badge badge--actiu">Activa</span>
                        @else
                            <span class="badge badge--inactiu">Inactiva</span>
                        @endif
                    </td>
                    <td class="table__actions">
                        <a href="{{ route('admin.families.edit', $familia) }}" class="btn btn--sm btn--secondary">Editar</a>

                        <form action="{{ route('admin.families.toggle-actiu', $familia) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--sm btn--secondary">{{ $familia->usuari->actiu ? 'Desactivar' : 'Activar' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="table__empty">Todavía no hay ninguna familia.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
