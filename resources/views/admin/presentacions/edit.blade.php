@extends('layouts.admin')

@section('title', 'Editar presentación')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar presentación</h1>
        </div>
    </div>

    <form action="{{ route('admin.presentacions.update', $presentacio) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="titol">Título:</label>
            <input id="titol" type="text" name="titol" value="{{ old('titol', $presentacio->titol) }}" required maxlength="255">
            @error('titol')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="ponent">Ponente:</label>
            <input id="ponent" type="text" name="ponent" value="{{ old('ponent', $presentacio->ponent) }}" required maxlength="100">
            @error('ponent')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="data">Fecha:</label>
            <input id="data" type="date" name="data" value="{{ old('data', $presentacio->data->format('Y-m-d')) }}" required>
            @error('data')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Guardar</button>
            <a href="{{ route('admin.presentacions.show', $presentacio) }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
