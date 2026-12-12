@extends('layouts.admin')

@section('title', 'Alta de metges')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta de metges</h1>
        </div>
    </div>

    <form action="{{ route('admin.metges.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="nom">Nom:</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">
            @error('nom')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="correu">Correu:</label>
            <input id="correu" type="email" name="correu" value="{{ old('correu') }}" required maxlength="255">
            @error('correu')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="pwd">Contrasenya:</label>
            <input id="pwd" type="password" name="pwd" required minlength="8" maxlength="255">
            @error('pwd')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="telefon">Telèfon:</label>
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
            <label for="comite_experts">Membre del Comitè d'Experts</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.metges.index') }}" class="btn btn--secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
