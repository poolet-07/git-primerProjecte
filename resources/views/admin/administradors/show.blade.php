@extends('layouts.admin')

@section('title', 'Detalle del administrador')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Detalle del administrador</h1>
        </div>
    </div>

    <p>ID: {{ $admin->id }}</p>
    <p>Usuario: {{ $admin->user }}</p>

    @if ($admin->created_at)
        <p>Alta: {{ $admin->created_at->format('d/m/Y H:i') }}</p>
    @endif

    @if (! $esPropioAdmin)
        <div class="form-actions">
            <a href="{{ route('admin.administradors.edit', $admin) }}" class="btn btn--secondary">Editar</a>
            <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" onsubmit="return confirm(@js('¿Seguro que deseas eliminar este administrador?'))">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">Eliminar</button>
            </form>
        </div>
    @endif

    @if ($esPropioAdmin)
        <p><em>No puedes editar ni eliminar tu propio usuario.</em></p>
    @endif

    <p><a href="{{ route('admin.administradors.index') }}" class="btn btn--secondary btn--sm">Volver al listado</a></p>
@endsection
