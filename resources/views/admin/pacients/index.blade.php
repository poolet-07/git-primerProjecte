@extends('layouts.admin')

@section('title', 'Llistat de pacients')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Llistat de pacients</h1>
        </div>
        <a href="{{ route('admin.pacients.create') }}" class="btn btn--primary">Alta de pacients</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Data de naixement</th>
                    <th>Família</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pacients as $pacient)
                <tr>
                    <td>{{ $pacient->nom }}</td>
                    <td>{{ $pacient->data_naix->format('d/m/Y') }}</td>
                    <td>{{ $pacient->familia->usuari->nom }}</td>
                    <td class="table__actions">
                        <a href="{{ route('admin.pacients.edit', $pacient) }}" class="btn btn--sm btn--secondary">Editar</a>
                        <form action="{{ route('admin.pacients.destroy', $pacient) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar ' . $pacient->nom . '?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--sm btn--danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="table__empty">Encara no hi ha cap pacient.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
