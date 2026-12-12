@extends('layouts.admin')

@section('title', 'Editar paciente')

@section('content')
    <h1>Editar paciente</h1>

    <form action="{{ route('admin.pacients.update', $pacient) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="fam_id">Familia:</label>
        <select id="fam_id" name="fam_id" required>
            @foreach ($families as $familia)
                <option value="{{ $familia->user_id }}" {{ (string) old('fam_id', $pacient->fam_id) === (string) $familia->user_id ? 'selected' : '' }}>
                    {{ $familia->usuari->nom }}
                </option>
            @endforeach
        </select>

        <label for="nom">Nombre:</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $pacient->nom) }}" required maxlength="100">

        <label for="data_naix">Fecha de nacimiento:</label>
        <input id="data_naix" type="date" name="data_naix" value="{{ old('data_naix', $pacient->data_naix->format('Y-m-d')) }}" required>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('admin.pacients.index') }}">Volver al listado</a></p>
@endsection
