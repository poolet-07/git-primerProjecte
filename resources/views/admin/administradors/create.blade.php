@extends('layouts.admin')

@section('title', 'Alta d\'administradors')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta d'administradors</h1>
        </div>
    </div>

    <form action="{{ route('admin.administradors.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="user">Usuari:</label>
            <input id="user" type="text" name="user" value="{{ old('user') }}" required maxlength="50">
            @error('user')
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
            <input id="pwd" type="password" name="pwd" required maxlength="255">
            @error('pwd')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.administradors.index') }}" class="btn btn--secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
