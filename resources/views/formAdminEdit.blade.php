@extends('layouts.admin')

@section('title', 'Editar administrador')

@section('content')
    <h1>Editar administrador</h1>

    <p>Usuario: {{ $admin->user }}</p>

    <form action="{{ route('admin.administradors.update', $admin->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="pwd">Nueva password:</label>
        <input id="pwd" type="password" name="pwd" required maxlength="255">

        <button type="submit">Enviar</button>
    </form>

    <p>
        <a href="{{ route('admin.administradors.show', $admin) }}">Volver al detalle</a> ·
        <a href="{{ route('admin.administradors.index') }}">Listado</a>
    </p>
@endsection
