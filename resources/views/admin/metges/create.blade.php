@extends('layouts.admin')

@section('title', 'Alta de médicos')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta de médicos</h1>
        </div>
    </div>

    <form action="{{ route('admin.metges.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="nom">Nombre:</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">
            @error('nom')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="correu">Correo:</label>
            <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">
            @error('correu')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="pwd">Password:</label>
            <input id="pwd" type="password" name="pwd" required minlength="8" maxlength="255">
            @error('pwd')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="telefon">Teléfono:</label>
            <input id="telefon" type="text" name="telefon" value="{{ old('telefon') }}" required maxlength="20">
            @error('telefon')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="hospital">Hospital:</label>
            <input id="hospital" type="text" name="hospital" value="{{ old('hospital') }}" required maxlength="255">
            @error('hospital')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field--check">
            <input id="comite_experts" type="checkbox" name="comite_experts" value="1" {{ old('comite_experts') ? 'checked' : '' }}>
            <label for="comite_experts">Miembro del Comité de Expertos</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.metges.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
