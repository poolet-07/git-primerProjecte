@extends('layouts.admin')

@section('title', 'Editar paciente')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar paciente</h1>
        </div>
    </div>

    <form action="{{ route('admin.pacients.update', $pacient) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="fam_id">Familia:</label>
            <select id="fam_id" name="fam_id" required>
                @foreach ($families as $familia)
                    <option value="{{ $familia->user_id }}" {{ (string) old('fam_id', $pacient->fam_id) === (string) $familia->user_id ? 'selected' : '' }}>
                        {{ $familia->usuari->nom }}
                    </option>
                @endforeach
            </select>
            @error('fam_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="nom">Nombre:</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom', $pacient->nom) }}" required maxlength="100">
            @error('nom')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="data_naix">Fecha de nacimiento:</label>
            <input id="data_naix" type="date" name="data_naix" value="{{ old('data_naix', $pacient->data_naix->format('Y-m-d')) }}" required>
            @error('data_naix')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Guardar</button>
            <a href="{{ route('admin.pacients.index') }}" class="btn btn--secondary">Cancelar</a>
        </div>
    </form>
@endsection
