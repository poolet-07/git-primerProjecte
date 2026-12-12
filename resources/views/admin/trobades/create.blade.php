@extends('layouts.admin')

@section('title', 'Nueva trobada')

@section('content')
    <h1>Nueva trobada</h1>

    <form action="{{ route('admin.trobades.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="data">Fecha:</label>
        <input id="data" type="date" name="data" value="{{ old('data') }}" required>

        <label for="hora">Hora:</label>
        <input id="hora" type="time" name="hora" value="{{ old('hora') }}" required>

        <label for="ciutat">Ciudad:</label>
        <input id="ciutat" type="text" name="ciutat" value="{{ old('ciutat') }}" required maxlength="100">

        <label for="descripcio">Descripción:</label>
        <textarea id="descripcio" name="descripcio" required>{{ old('descripcio') }}</textarea>

        <label for="pdf_info">PDF informativo:</label>
        <input id="pdf_info" type="file" name="pdf_info" accept="application/pdf" required>

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.trobades.index') }}">Volver al listado</a></p>
@endsection
