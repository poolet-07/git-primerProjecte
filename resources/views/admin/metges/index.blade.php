@extends('layouts.admin')

@section('title', 'Llistat de metges')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de metges</h1>
        </div>
        <a href="{{ route('admin.metges.create') }}" class="btn btn--primary">Alta de metges</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Correu</th>
                    <th>Hospital</th>
                    <th>Comitè d'Experts</th>
                    <th>Actiu</th>
                    <th>Accions</th>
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
                            <span class="badge badge--actiu">Actiu</span>
                        @else
                            <span class="badge badge--inactiu">Inactiu</span>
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
                    <td colspan="6" class="table__empty">Encara no hi ha cap metge.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
