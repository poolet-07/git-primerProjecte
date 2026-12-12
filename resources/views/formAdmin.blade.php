@extends('layouts.admin')

@section('title', 'Alta de administradores')

@section('content')
    <h1>Alta de administradores</h1>

    <form action="{{ route('admin.administradors.store') }}" method="POST">
        @csrf

        <label for="user">Usuario:</label>
        <input id="user" type="text" name="user" value="{{ old('user') }}" required maxlength="50">

        <label for="correu">Correo:</label>
        <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">

        <label for="pwd">Password:</label>
        <input id="pwd" type="password" name="pwd" required maxlength="255">

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.administradors.index') }}">Volver al listado</a></p>
@endsection
