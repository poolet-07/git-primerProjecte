@extends('layouts.admin')

@section('title', 'Editar trobada')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar trobada</h1>
        </div>
    </div>

    <form action="{{ route('admin.trobades.update', $trobada) }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="data">Fecha:</label>
            <input id="data" type="date" name="data" value="{{ old('data', $trobada->data->format('Y-m-d')) }}" required>
            @error('data')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="hora">Hora:</label>
            <input id="hora" type="time" name="hora" value="{{ old('hora', $trobada->hora) }}" required>
            @error('hora')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="ciutat">Ciudad:</label>
            <input id="ciutat" type="text" name="ciutat" value="{{ old('ciutat', $trobada->ciutat) }}" required maxlength="100">
            @error('ciutat')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="descripcio">Descripción:</label>
            <textarea id="descripcio" name="descripcio" required>{{ old('descripcio', $trobada->descripcio) }}</textarea>
            @error('descripcio')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="pdf_info">PDF informativo (déjalo vacío para no cambiarlo):</label>
            <input id="pdf_info" type="file" name="pdf_info" accept="application/pdf">
            @error('pdf_info')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Guardar</button>
            <a href="{{ route('admin.trobades.show', $trobada) }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
