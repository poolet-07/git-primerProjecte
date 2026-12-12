@extends('layouts.admin')

@section('title', 'Alta de pacientes')

@section('content')
    <h1>Alta de pacientes</h1>

    <form action="{{ route('admin.pacients.store') }}" method="POST">
        @csrf

        <label for="fam_id">Familia:</label>
        <select id="fam_id" name="fam_id" required>
            <option value="">Selecciona una familia</option>
            @foreach ($families as $familia)
                <option value="{{ $familia->user_id }}" {{ (string) old('fam_id') === (string) $familia->user_id ? 'selected' : '' }}>
                    {{ $familia->usuari->nom }}
                </option>
            @endforeach
        </select>

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required maxlength="100">

        <label for="data_naix">Fecha de nacimiento:</label>
        <input id="data_naix" type="date" name="data_naix" value="{{ old('data_naix') }}" required>

        <button type="submit">Enviar</button>
    </form>

    <p><a href="{{ route('admin.pacients.index') }}">Volver al listado</a></p>
@endsection
