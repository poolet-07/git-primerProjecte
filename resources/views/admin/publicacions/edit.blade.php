@extends('layouts.admin')

@section('title', 'Editar publicació')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar publicació</h1>
        </div>
    </div>

    <form action="{{ route('admin.publicacions.update', $publicacio) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="any">Any:</label>
            <input id="any" type="number" name="any" value="{{ old('any', $publicacio->any) }}" required min="1900" max="{{ date('Y') }}">
            @error('any')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="autor">Autor (investigador principal):</label>
            <input id="autor" type="text" name="autor" value="{{ old('autor', $publicacio->autor) }}" required maxlength="100">
            @error('autor')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="titol">Títol:</label>
            <input id="titol" type="text" name="titol" value="{{ old('titol', $publicacio->titol) }}" required maxlength="255">
            @error('titol')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="revista">Revista:</label>
            <input id="revista" type="text" name="revista" value="{{ old('revista', $publicacio->revista) }}" required maxlength="150">
            @error('revista')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="url">URL:</label>
            <input id="url" type="url" name="url" value="{{ old('url', $publicacio->url) }}" required maxlength="2048">
            @error('url')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Desar</button>
            <a href="{{ route('admin.publicacions.index') }}" class="btn btn--secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
