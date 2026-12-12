@extends('layouts.admin')

@section('title', 'Editar presentación')

@section('content')
    <h1>Editar presentación</h1>

    <form action="{{ route('admin.presentacions.update', $presentacio) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="titol">Título:</label>
        <input id="titol" type="text" name="titol" value="{{ old('titol', $presentacio->titol) }}" required maxlength="255">

        <label for="ponent">Ponente:</label>
        <input id="ponent" type="text" name="ponent" value="{{ old('ponent', $presentacio->ponent) }}" required maxlength="100">

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data', $presentacio->data->format('Y-m-d')) }}" required>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.presentacions.show', $presentacio) }}">Volver al detalle</a></p>
@endsection
