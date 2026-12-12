@extends('layouts.admin')

@section('title', 'Detall de l\'administrador')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Detall de l'administrador</h1>
        </div>
    </div>

    <p>ID: {{ $admin->id }}</p>
    <p>Usuari: {{ $admin->user }}</p>

    @if ($admin->created_at)
        <p>Alta: {{ $admin->created_at->format('d/m/Y H:i') }}</p>
    @endif

    @if (! $esPropioAdmin)
        <div class="form-actions">
            <a href="{{ route('admin.administradors.edit', $admin) }}" class="btn btn--secondary">Editar</a>
            <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" onsubmit="return confirm(@js('Segur que vols eliminar aquest administrador?'))">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">Eliminar</button>
            </form>
        </div>
    @endif

    @if ($esPropioAdmin)
        <p><em>No pots editar ni eliminar el teu propi usuari.</em></p>
    @endif

    <p><a href="{{ route('admin.administradors.index') }}" class="btn btn--secondary btn--sm">Tornar al llistat</a></p>
@endsection
