@extends('layouts.admin')

@section('title', 'Nueva presentación')

@section('content')
    <h1>Nueva presentación</h1>

    <form action="{{ route('admin.presentacions.store') }}" method="POST">
        @csrf

        <label for="titol">Título:</label>
        <input id="titol" type="text" name="titol" value="{{ old('titol') }}" required maxlength="255">

        <label for="ponent">Ponente:</label>
        <input id="ponent" type="text" name="ponent" value="{{ old('ponent') }}" required maxlength="100">

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data') }}" required>

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.presentacions.index') }}">Volver al listado</a></p>
@endsection
