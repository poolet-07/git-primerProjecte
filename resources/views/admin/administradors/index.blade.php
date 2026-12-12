@extends('layouts.admin')

@section('title', 'Llistat d\'administradors')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat d'administradors</h1>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Correu</th>
                    <th>Usuari</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($admins as $admin)
                @php($esPropio = (int) auth('admin')->id() === (int) $admin->id)
                <tr>
                    <td>{{ $admin->correu }}</td>
                    <td>{{ $admin->user }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.administradors.show', $admin) }}" class="btn btn--sm btn--secondary">Veure</a>
                        @if (! $esPropio)
                            <a href="{{ route('admin.administradors.edit', $admin) }}" class="btn btn--sm btn--secondary">Editar</a>
                            <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar aquest administrador?'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="table__empty">Encara no hi ha cap administrador.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
