@extends('layouts.admin')

@section('title', 'Editar administrador')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar administrador</h1>
            <p class="page-subtitle">Usuario: {{ $admin->user }}</p>
        </div>
    </div>

    <form action="{{ route('admin.administradors.update', $admin->id) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="pwd">Nueva password:</label>
            <input id="pwd" type="password" name="pwd" required maxlength="255">
            @error('pwd')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Enviar</button>
            <a href="{{ route('admin.administradors.show', $admin) }}" class="btn btn--secondary">Volver al detalle</a>
            <a href="{{ route('admin.administradors.index') }}" class="btn btn--secondary">Listado</a>
        </div>
    </form>
@endsection
