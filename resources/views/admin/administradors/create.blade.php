@extends('layouts.admin')

@section('title', 'Alta de administradores')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alta de administradores</h1>
        </div>
    </div>

    <form action="{{ route('admin.administradors.store') }}" method="POST" class="form">
        @csrf

        <div class="field">
            <label for="user">Usuario:</label>
            <input id="user" type="text" name="user" value="{{ old('user') }}" required maxlength="50">
            @error('user')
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
            <input id="pwd" type="password" name="pwd" required maxlength="255">
            @error('pwd')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.administradors.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
