@extends('layouts.admin')

@section('title', 'Nueva presentación')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Nueva presentación</h1>
        </div>
    </div>

    <form action="{{ route('admin.presentacions.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="titol">Título:</label>
            <input id="titol" type="text" name="titol" value="{{ old('titol') }}" required maxlength="255">
            @error('titol')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="ponent">Ponente:</label>
            <input id="ponent" type="text" name="ponent" value="{{ old('ponent') }}" required maxlength="100">
            @error('ponent')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="data">Fecha:</label>
            <input id="data" type="date" name="data" value="{{ old('data') }}" required>
            @error('data')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.presentacions.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
