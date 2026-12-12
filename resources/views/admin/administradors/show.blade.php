@extends('layouts.admin')

@section('title', 'Detalle del administrador')

@section('content')
    <h1>Detalle del administrador</h1>

    <p>ID: {{ $admin->id }}</p>
    <p>Usuario: {{ $admin->user }}</p>

    @if ($admin->created_at)
        <p>Alta: {{ $admin->created_at->format('d/m/Y H:i') }}</p>
    @endif

    @if (! $esPropioAdmin)
        <p><a href="{{ route('admin.administradors.edit', $admin) }}">Editar</a></p>

        <form action="{{ route('admin.administradors.destroy', $admin) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este administrador?');">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    @endif

    @if ($esPropioAdmin)
        <p><em>No puedes editar ni eliminar tu propio usuario.</em></p>
    @endif

    <p><a href="{{ route('admin.administradors.index') }}">Volver al listado</a></p>
@endsection
