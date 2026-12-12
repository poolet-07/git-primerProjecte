@extends('layouts.admin')

@section('title', 'Editar trobada')

@section('content')
    <h1>Editar trobada</h1>

    <form action="{{ route('admin.trobades.update', $trobada) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data', $trobada->data->format('Y-m-d')) }}" required>

        <label for="hora">Hora:</label>
        <input id="hora" type="time" name="hora" value="{{ old('hora', $trobada->hora) }}" required>

        <label for="ciutat">Ciudad:</label>
        <input id="ciutat" type="text" name="ciutat" value="{{ old('ciutat', $trobada->ciutat) }}" required maxlength="100">

        <label for="descripcio">Descripción:</label>
        <textarea id="descripcio" name="descripcio" required>{{ old('descripcio', $trobada->descripcio) }}</textarea>

        <label for="pdf_info">PDF informativo (déjalo vacío para no cambiarlo):</label>
        <input id="pdf_info" type="file" name="pdf_info" accept="application/pdf">

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.trobades.show', $trobada) }}">Volver al detalle</a></p>
@endsection
