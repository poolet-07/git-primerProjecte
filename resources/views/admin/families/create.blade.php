@extends('layouts.admin')

@section('title', 'Alta de famílies')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta de famílies</h1>
        </div>
    </div>

    <form action="{{ route('admin.families.store') }}" method="POST" class="form">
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
            <label for="poblacio">Població:</label>
            <input id="poblacio" type="text" name="poblacio" value="{{ old('poblacio') }}" required maxlength="255">
            @error('poblacio')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.families.index') }}" class="btn btn--secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
